<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Inspection;
use Illuminate\Http\Request;
use App\Http\Requests\InspectionRequest;
use App\Http\Requests\InspectionSearchRequest;
use App\Models\CheckItem;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use App\Services\GeminiService;
use Illuminate\Support\Collection;

class InspectionController extends Controller
{
    public function index(InspectionSearchRequest $request)
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'equipment_id' => ['nullable', 'integer', 'exists:equipment,id'],
            'result' => ['nullable', 'in:ok,ng'],
        ]);

        $inspections = Inspection::query()
            ->with(['equipment', 'user'])
            ->filter($request->validated())
            ->orderByDesc('inspected_on')
            ->orderBy('equipment_id')
            ->paginate(20)
            ->withQueryString();

        return view('inspections.index', [
            'inspections' => $inspections,
            'equipmentOptions' => Equipment::orderBy('modality')->orderBy('name')->get(),
        ]);
    }

    public function today()
    {
        $equipmentList = Equipment::active()
            ->withTodayInspection()
            ->orderBy('modality')
            ->orderBy('name')
            ->get();

        return view('inspections.today', ['equipmentList' => $equipmentList]);
    }

    public function show(Inspection $inspection)
    {
        $inspection->load([
            'equipment', 'user', 'results.checkItem', 'followUps' => fn ($query) => $query->latest()->with('user'),
            'severityChanger',
            'followUps' => fn ($query) => $query->latest()->with('user'),
        ]);

        return view('inspections.show', ['inspection' => $inspection]);
    }


    public function create(Equipment $equipment)
    {
        abort_unless($equipment->is_active, 404);

        $alreadyInspected = $equipment->inspections()
            ->whereDate('inspected_on', today())
            ->exists();

        if ($alreadyInspected) {
            return redirect()
                ->route('inspections.today')
                ->with('status', "{$equipment->name}の本日の点検は記録済みです");
        }

        return view('inspections.create', [
            'equipment' => $equipment,
            'checkItems' => $equipment->checkItems()->where('is_active', true)->get(),
        ]);
    }

    public function store(InspectionRequest $request, Equipment $equipment, GeminiService $gemini)
    {
        abort_unless($equipment->is_active, 404);

        $checkItems = $request->checkItems();

        // 項目ごとの結果を組み立てる
        $results = $checkItems->map(function (CheckItem $item) use ($request) {
            $value = $request->input("results.{$item->id}");

            return [
                'check_item_id' => $item->id,
                'value' => $value,
                'is_ok' => $item->isOk($value),
            ];
        });

        try {
            $inspection = DB::transaction(function () use ($request, $equipment, $results) {
                $inspection = $equipment->inspections()->create([
                    'user_id' => $request->user()->id,
                    'inspected_on' => today(),
                    'is_ok' => $results->every(fn ($result) => $result['is_ok']),
                    'note' => $request->validated('note'),
                ]);

                $inspection->results()->createMany($results->all());

                return $inspection; // ← トランザクション外で使うために返す
            });
        } catch (UniqueConstraintViolationException $e) {
            return redirect()
                ->route('inspections.today')
                ->with('status', "{$equipment->name}の本日の点検は、既に記録されています");
        }

        // AI判定はトランザクション外で実行（保存優先、AI待ち時間でDBをロックしない）
        $inspection->update($this->judgeByAi($inspection, $checkItems, $results, $gemini));

        return redirect()
            ->route('inspections.today')
            ->with('status', "{$equipment->name}の点検結果を保存しました");
    }

    private function judgeByAi(Inspection $inspection, Collection $checkItems, Collection $results, GeminiService $gemini): array
    {
        // 全項目でOK・備考なし⇒AI呼ばずに「正常」（API節約）
        if ($inspection->is_ok && blank($inspection->note)) {
            return ['ai_severity' => '正常', 'ai_summary' => '全項目異常なし'];
        }

        // AIに渡す文章組み立て
        $names = $checkItems->pluck('label', 'id');

        $lines = $results->map(fn ($result) => sprintf(
            '・%s：%s（%s）',
            $names[$result['check_item_id']],
            $result['value'] ?? '未入力',
            $result['is_ok'] ? 'OK' : 'NG'
        ))->implode("\n");

        $text = "【点検項目】\n{$lines}\n\n【備考】\n" . ($inspection->note ?: 'なし');

        $ai = $gemini->analyzeInspection($text);

        return ['ai_severity' => $ai['severity'], 'ai_summary' => $ai['summary']];
    }


    public function export(InspectionSearchRequest $request)
    {
        $query = Inspection::query()
            ->with(['equipment', 'user', 'results.checkItem'])
            ->filter($request->validated())
            ->orderByDesc('inspected_on')
            ->orderBy('equipment_id');

        $fileName = 'inspections_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // Excelで文字化け防止（BOM）
            fwrite($handle, "\xEF\xBB\xBF");

            // 見出し行
            fputcsv($handle, ['点検日', '装置', 'モダリティ', '担当者', '結果', 'NG項目', '備考'], escape: '');

            // 200件ずつ取り出して書き出す
            $query->chunk(200, function ($inspections) use ($handle) {
                foreach ($inspections as $inspection) {
                    fputcsv($handle, [
                        $inspection->inspected_on->format('Y-m-d'),
                        $inspection->equipment->name,
                        $inspection->equipment->modality->label(),
                        $inspection->user->name,
                        $inspection->is_ok ? '異常なし' : '異常あり',
                        $inspection->results->where('is_ok', false)->map(fn ($r) => $r->checkItem->label)->implode('、'),
                        $inspection->note,
                    ], escape: '');
                }
            });

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }


    public function monthlyPdf(Request $request)
    {
        $validated = $request->validate([
            'equipment_id' => ['required', 'Integer', 'exists:equipment,id'],
            'month' => ['required', 'date_format:Y-m'],
        ]);

        $equipment = Equipment::findOrFail($validated['equipment_id']);
        $start = CarbonImmutable::parse($validated['month'] . '-01');
        $end = $start->endOfMonth();

        // その月の点検を「日にち => 点検」の形で取り出す
        $inspections = $equipment->inspections()
            ->with(['user', 'results'])
            ->whereBetween('inspected_on', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn ($inspection) => $inspection->inspected_on->day);

        // 使用中の項目 + 今は使用停止でも、その月に記録がある項目
        $usedItemIds = $inspections->flatMap->results->pluck('check_item_id')->unique();

        $checkItems = $equipment->checkItems()
            ->where(fn ($q) => $q->where('is_active', true)->orWhereIn('id', $usedItemIds))
            ->get();

        $pdf = Pdf::loadView('pdf.monthly-inspection', [
            'equipment' => $equipment,
            'start' => $start,
            'checkItems' => $checkItems,
            'inspections' => $inspections,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream("inspection_{$equipment->id}_{$validated['month']}.pdf");
    }
}

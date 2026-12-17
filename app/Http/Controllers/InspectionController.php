<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Inspection;
use Illuminate\Http\Request;
use App\Http\Requests\InspectionRequest;
use App\Models\CheckItem;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class InspectionController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'equipment_id' => ['nullable', 'integer', 'exists:equipment,id'],
            'result' => ['nullable', 'in:ok,ng'],
        ]);

        $inspections = Inspection::query()
            ->with(['equipment', 'user'])
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->whereDate('inspected_on', '>=', $from))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->whereDate('inspected_on', '<=', $to))
            ->when($filters['equipment_id'] ?? null, fn ($q, $id) => $q->where('equipment_id', $id))
            ->when($filters['result'] ?? null, fn ($q, $result) => $q->where('is_ok', $result === 'ok'))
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
        $inspection->load(['equipment', 'user', 'results.checkItem']);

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

    public function store(InspectionRequest $request, Equipment $equipment)
    {
        abort_unless($equipment->is_active, 404);

        // 項目ごとの結果を組み立てる
        $results = $request->checkItems()->map(function (CheckItem $item) use ($request) {
            $value = $request->input("results.{$item->id}");

            return [
                'check_item_id' => $item->id,
                'value' => $value,
                'is_ok' => $item->isOk($value),
            ];
        });

        try {
            DB::transaction(function () use ($request, $equipment, $results) {
                $inspection = $equipment->inspections()->create([
                    'user_id' => $request->user()->id,
                    'inspected_on' => today(),
                    'is_ok' => $results->every(fn ($result) => $result['is_ok']),
                    'note' => $request->validated('note'),
                ]);

                $inspection->results()->createMany($results->all());
            });
        } catch (UniqueConstraintViolationException $e) {
            return redirect()
                ->route('inspections.today')
                ->with('status', "{$equipment->name}の本日の点検は、既に記録されています");
        }

        return redirect()
            ->route('inspections.today')
            ->with('status', "{$equipment->name}の点検結果を保存しました");
    }
}

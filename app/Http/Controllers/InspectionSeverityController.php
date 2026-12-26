<?php

namespace App\Http\Controllers;

use App\Models\Inspection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InspectionSeverityController extends Controller
{
    public function update(Request $request, Inspection $inspection)
    {
        $validated = $request->validate(
            [
                'severity' => ['required', Rule::in(Inspection::SEVERITIES)],
                'reason' => ['required', 'string', 'max:500'],
            ],
            [],
            ['severity' => '判定', 'reason' => '変更の理由']
        );

        $before = $inspection->severity ?? 'なし';

        if ($validated['severity'] === $inspection->severity) {
            return back()
                ->withErrors(['severity' => '現在と同じ判定です'])
                ->withInput();
        }

        // 判定の変更と対応記録の追記は、両方成功するか両方失敗するかのどちらか
        DB::transaction(function () use ($request, $inspection, $validated, $before) {
            $inspection->update([
                'final_severity' => $validated['severity'],
                'severity_changed_by' => $request->user()->id,
                'severity_changed_at' => now(),
            ]);

            $inspection->followUps()->create([
                'user_id' => $request->user()->id,
                'body' => "判定を「{$before}」→「{$validated['severity']}」に変更。\n理由：{$validated['reason']}",
            ]);
        });

        return redirect()
            ->route('inspections.show', $inspection)
            ->with('status', '判定を変更しました');
    }
}

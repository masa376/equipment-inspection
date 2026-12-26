<?php

namespace App\Http\Controllers;

use App\Models\Inspection;
use Illuminate\Http\Request;

class InspectionFollowUpController extends Controller
{
    public function store(Request $request, Inspection $inspection)
    {
        $validated = $request->validate(
            ['body' => ['required', 'string', 'max:1000']],
            [],
            ['body' => '対応内容']
        );

        $inspection->followUps()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('inspections.show', $inspection)
            ->with('status', '対応記録を追加しました');
    }
}

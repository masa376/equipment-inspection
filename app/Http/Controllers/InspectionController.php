<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class InspectionController extends Controller
{
    public function today()
    {
        $equipmentList = Equipment::where('is_active', true)
            ->with(['inspections' => fn ($query) => $query->whereDate('inspected_on', today())])
            ->orderBy('modality')
            ->orderBy('name')
            ->get();

        return view('inspections.today', ['equipmentList' => $equipmentList]);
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

    public function store(Request $request, Equipment $equipment)
    {
        dd($request->all()); // 保存処理（今後作成）
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Modality;
use App\Http\Controllers\Controller;
use App\Http\Requests\EquipmentRequest;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $equipmentList = Equipment::query()
            ->when($request->filled('modality'), fn ($query) => $query->where('modality', $request->modality))
            ->orderByDesc('is_active')
            ->orderBy('modality')
            ->orderBy('name')
            ->get();

        return view('admin.equipment.index', [
            'equipmentList' => $equipmentList,
            'modalities' => Modality::cases(),
        ]);
    }

    public function create()
    {
        return view('admin.equipment.create', [
            'equipment' => new Equipment(['is_active' => true]),
            'modalities' => Modality::cases(),
        ]);
    }

    public function store(EquipmentRequest $request)
    {
        Equipment::create($request->validated());

        return redirect()->route('admin.equipment.index')->with('status', '装置を登録しました');
    }

    public function edit(Equipment $equipment)
    {
        return view('admin.equipment.edit', [
            'equipment' => $equipment,
            'modalities' => Modality::cases(),
        ]);
    }

    public function update(EquipmentRequest $request, Equipment $equipment)
    {
        $equipment->update($request->validated());

        return redirect()->route('admin.equipment.index')->with('status', '装置を更新しました');
    }
}

<?php

namespace App\Http\Controllers;

use App\Enums\MaintenanceKind;
use App\Http\Requests\MaintenanceRecordRequest;
use App\Models\Equipment;
use App\Models\MaintenanceRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class MaintenanceRecordController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'equipment_id' => ['nullable', 'integer', 'exists:equipment,id'],
            'kind' => ['nullable', Rule::enum(MaintenanceKind::class)],
        ]);

        $records = MaintenanceRecord::query()
            ->with(['equipment', 'user'])
            ->when($filters['equipment_id'] ?? null, fn ($q, $id) => $q->where('equipment_id', $id))
            ->when($filters['kind'] ?? null, fn ($q, $kind) => $q->where('kind', $kind))
            ->orderByDesc('performed_on')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('maintenance-records.index', [
            'records' => $records,
            'equipmentOptions' => Equipment::orderBy('modality')->orderBy('name')->get(),
            'kinds' => MaintenanceKind::cases(),
        ]);
    }


    public function create(Request $request)
    {
        $record = new MaintenanceRecord([
            'equipment_id' => $request->integer('equipment_id') ?: null,
            'kind' => MaintenanceKind::tryFrom((string) $request->query('kind')) ?? MaintenanceKind::Periodic,
            'performed_on' => today(),
        ]);

        return view('maintenance-records.create', [
            'record' => $record,
            'equipmentOptions' => Equipment::active()->orderBy('modality')->orderBy('name')->get(),
            'kinds' => MaintenanceKind::cases(),
        ]);
    }

    public function store(MaintenanceRecordRequest $request)
    {
        $request->user()->maintenanceRecords()->create($request->validated());

        return redirect()->route('maintenance-records.index')->with('status', '保守記録を登録しました');
    }


    public function edit(MaintenanceRecord $maintenanceRecord)
    {
        Gate::authorize('update', $maintenanceRecord);

        return view('maintenance-records.edit', [
            'record' => $maintenanceRecord,
            'equipmentOptions' => Equipment::orderBy('modality')->orderBy('name')->get(),
            'kinds' => MaintenanceKind::cases(),
        ]);
    }

    public function update(MaintenanceRecordRequest $request, MaintenanceRecord $maintenanceRecord)
    {
        Gate::authorize('update', $maintenanceRecord);

        $maintenanceRecord->update($request->validated());

        return redirect()->route('maintenance-records.index')->with('status', '保守記録を更新しました');
    }
}

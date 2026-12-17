<?php

namespace App\Http\Controllers;

use App\Models\Equipment;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $equipmentList = Equipment::active()
            ->withTodayInspection()
            ->orderBy('modality')
            ->orderBy('name')
            ->get();

        return view('dashboard', [
            'activeCount' => $equipmentList->count(),
            'doneCount' => $equipmentList->filter(fn ($e) => $e->inspections->isNotEmpty())->count(),
            'notInspected' => $equipmentList->filter(fn ($e) => $e->inspections->isEmpty()),
            'ngEquipment' => $equipmentList->filter(
                fn ($e) => $e->inspections->isNotEmpty() && ! $e->inspections->first()->is_ok
            ),
        ]);
    }
}

<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\EquipmentController;
use App\Http\Controllers\Admin\CheckItemController;
use App\Http\Controllers\InspectionController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function() {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'can:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('equipment', EquipmentController::class)
            ->except(['show', 'destroy']);

        Route::resource('equipment.check-items', CheckItemController::class)
            ->shallow()
            ->only(['index', 'store', 'edit', 'update']);
    });


Route::middleware('auth')->group(function () {
    Route::get('/inspections/today', [InspectionController::class, 'today'])
        ->name('inspections.today');
    Route::get('/equipment/{equipment}/inspections/create', [InspectionController::class, 'create'])
        ->name('inspections.create');
    Route::post('/equipment/{equipment}/inspections', [InspectionController::class, 'store'])
        ->name('inspections.store');
});




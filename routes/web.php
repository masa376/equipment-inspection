<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\EquipmentController;
use App\Http\Controllers\Admin\CheckItemController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaintenanceRecordController;
use App\Http\Controllers\InspectionFollowUpController;
use App\Http\Controllers\InspectionSeverityController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');

Route::middleware(['auth', 'can:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('equipment', EquipmentController::class)
            ->except(['show', 'destroy']);

        Route::resource('equipment.check-items', CheckItemController::class)
            ->shallow()
            ->only(['index', 'store', 'edit', 'update']);

        Route::resource('users', UserController::class)
            ->except(['show', 'destroy']);
    });


Route::middleware('auth')->group(function () {
    Route::get('/inspections', [InspectionController::class, 'index'])
        ->name('inspections.index');

    Route::get('/inspections/export', [InspectionController::class, 'export'])
        ->name('inspections.export');

    Route::get('/inspections/today', [InspectionController::class, 'today'])
        ->name('inspections.today');

    Route::get('/inspections/{inspection}', [InspectionController::class, 'show'])
        ->whereNumber('inspection')
        ->name('inspections.show');


    Route::post('/inspections/{inspection}/follow-ups', [InspectionFollowUpController::class, 'store'])
        ->name('inspections.follow-ups.store');

    Route::patch('/inspections/{inspection}/severity', [InspectionSeverityController::class, 'update'])
        ->name('inspections.severity.update');

    Route::get('/inspections/monthly_pdf', [InspectionController::class, 'monthlyPdf'])
        ->name('inspections.monthly-pdf');

    Route::get('/equipment/{equipment}/inspections/create', [InspectionController::class, 'create'])
        ->name('inspections.create');
    Route::post('/equipment/{equipment}/inspections', [InspectionController::class, 'store'])
        ->name('inspections.store');


    Route::resource('maintenance-records', MaintenanceRecordController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);
});




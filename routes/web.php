<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\EquipmentController;
use App\Http\Controllers\Admin\CheckItemController;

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

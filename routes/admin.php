<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FasilitasKesehatanController;

Route::middleware(['auth', 'verified', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('faskes', FasilitasKesehatanController::class);
        Route::get('/faskes/import', [FasilitasKesehatanController::class, 'importForm'])->name('faskes.import.form');
        Route::post('/faskes/import', [FasilitasKesehatanController::class, 'import'])->name('faskes.import');
        Route::get('/faskes/template', [FasilitasKesehatanController::class, 'downloadTemplate'])->name('faskes.template');
    });
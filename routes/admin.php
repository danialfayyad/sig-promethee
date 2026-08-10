<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FasilitasKesehatanController;
use App\Http\Controllers\Admin\KecamatanController as AdminKecamatanController;
use App\Http\Controllers\Admin\KriteriaController as AdminKriteriaController;

Route::middleware(['auth', 'verified', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('faskes', FasilitasKesehatanController::class)
            ->except(['create'])
            ->parameters(['faskes' => 'faskes']);

        Route::get('/faskes/import', [FasilitasKesehatanController::class, 'importForm'])->name('faskes.import.form');
        Route::post('/faskes/import', [FasilitasKesehatanController::class, 'import'])->name('faskes.import');
        Route::get('/faskes/template', [FasilitasKesehatanController::class, 'downloadTemplate'])->name('faskes.template');
        
       Route::get('/kecamatan', [AdminKecamatanController::class, 'index'])->name('kecamatan.index');
        Route::get('/kecamatan/create', [AdminKecamatanController::class, 'create'])->name('kecamatan.create');
        Route::post('/kecamatan', [AdminKecamatanController::class, 'store'])->name('kecamatan.store');
        Route::put('/kecamatan/{kecamatan}', [AdminKecamatanController::class, 'update'])->name('kecamatan.update');
        Route::post('/kecamatan/import', [AdminKecamatanController::class, 'import'])->name('kecamatan.import');
        Route::delete('/kecamatan/{kecamatan}', [AdminKecamatanController::class, 'destroy'])->name('kecamatan.destroy');
        Route::get('/kecamatan/{kecamatan}/detail', [AdminKecamatanController::class, 'detail'])->name('kecamatan.detail');

        Route::get('/kriteria', [AdminKriteriaController::class, 'index'])->name('kriteria.index');
        Route::get('/kriteria/{kecamatan}/edit', [AdminKriteriaController::class, 'edit'])->name('kriteria.edit');
        Route::put('/kriteria/{kecamatan}', [AdminKriteriaController::class, 'update'])->name('kriteria.update');
    });
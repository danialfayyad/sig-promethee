<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FasilitasKesehatanController;
use App\Http\Controllers\Admin\KecamatanController as AdminKecamatanController;
use App\Http\Controllers\Admin\KriteriaController as AdminKriteriaController;
use App\Http\Controllers\Admin\PrometheeController;
use App\Http\Controllers\FasilitasKesehatanOSMController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/faskes/fetch-osm', [FasilitasKesehatanOSMController::class, 'fetchFromOpenStreetMap'])
            ->name('faskes.fetch-osm');

        // Route statis HARUS di atas Route::resource('faskes', ...) agar tidak konflik dengan {faskes}
        Route::delete('/faskes/hapus-semua', [FasilitasKesehatanController::class, 'destroyAll'])
            ->name('faskes.destroyAll');
        Route::get('/faskes/template', [FasilitasKesehatanController::class, 'downloadTemplate'])
            ->name('faskes.template');
        Route::get('/faskes/export', [FasilitasKesehatanController::class, 'export'])
            ->name('faskes.export');
        Route::post('/faskes/import', [FasilitasKesehatanController::class, 'import'])
            ->name('faskes.import');

        Route::resource('faskes', FasilitasKesehatanController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['faskes' => 'faskes']);

        Route::get('/kecamatan', [AdminKecamatanController::class, 'index'])->name('kecamatan.index');
        Route::get('/kecamatan/locate', [AdminKecamatanController::class, 'locate'])->name('kecamatan.locate');
        Route::get('/kecamatan/template', [AdminKecamatanController::class, 'downloadTemplate'])->name('kecamatan.template');
        Route::post('/kecamatan', [AdminKecamatanController::class, 'store'])->name('kecamatan.store');
        Route::put('/kecamatan/{kecamatan}', [AdminKecamatanController::class, 'update'])->name('kecamatan.update');
        Route::post('/kecamatan/import', [AdminKecamatanController::class, 'import'])->name('kecamatan.import');
        Route::delete('/kecamatan/{kecamatan}', [AdminKecamatanController::class, 'destroy'])->name('kecamatan.destroy');
        Route::get('/kecamatan/{kecamatan}/detail', [AdminKecamatanController::class, 'detail'])->name('kecamatan.detail');

        Route::get('/kriteria', [AdminKriteriaController::class, 'index'])->name('kriteria.index');
        Route::get('/kriteria/{kecamatan}/edit', [AdminKriteriaController::class, 'edit'])->name('kriteria.edit');
        Route::put('/kriteria/{kecamatan}', [AdminKriteriaController::class, 'update'])->name('kriteria.update');

        Route::get('/promethee', [PrometheeController::class, 'index'])->name('promethee.index');
        Route::get('/promethee/export', [PrometheeController::class, 'export'])->name('promethee.export');
        Route::post('/promethee/hitung', [PrometheeController::class, 'calculate'])->name('promethee.calculate');
    });

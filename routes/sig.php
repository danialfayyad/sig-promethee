<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Kecamatan;
use App\Models\FasilitasKesehatan;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\FasilitasKesehatanController;
use App\Http\Controllers\KecamatanController;

/*
|--------------------------------------------------------------------------
| API Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/api/dashboard', [DashboardController::class, 'index']);
Route::get('/api/kecamatan/{id}', [DashboardController::class, 'detail']);

/*
|--------------------------------------------------------------------------
| GeoJSON Kecamatan
|--------------------------------------------------------------------------
*/

Route::get('/api/geojson-probolinggo', function () {
    $data = Kecamatan::select(
        'id',
        'WADMKC',
        DB::raw('ST_AsGeoJSON(geom) as geojson')
    )->get();

    $features = [];

    foreach ($data as $item) {
        if ($item->geojson) {
            $features[] = [
                'type' => 'Feature',
                'properties' => [
                    'id' => $item->id,
                    'nama' => $item->WADMKC,
                ],
                'geometry' => json_decode($item->geojson)
            ];
        }
    }

    return response()->json([
        'type' => 'FeatureCollection',
        'features' => $features
    ]);
});

/*
|--------------------------------------------------------------------------
| Faskes
|--------------------------------------------------------------------------
*/

Route::get('/api/faskes-data', function () {
    $faskes = FasilitasKesehatan::all();
    $features = [];
    foreach ($faskes as $item) {

        $features[] = [
            'type' => 'Feature',
            'properties' => [
                'id'    => $item->id,
                'nama' => $item->nama_faskes,
                'jenis' => $item->jenis,
            ],

            'geometry' => [
                'type' => 'Point',
                'coordinates' => [
                    (float) $item->longitude,
                    (float) $item->latitude
                ]
            ]
        ];
    }

    return response()->json([
        'type' => 'FeatureCollection',
        'features' => $features
    ]);
});

/*
|--------------------------------------------------------------------------
| CRUD Faskes
|--------------------------------------------------------------------------
*/

Route::get('/faskes/tambah', [FasilitasKesehatanController::class, 'create']);
Route::post('/faskes/simpan', [FasilitasKesehatanController::class, 'store']);

Route::get('/api/faskes/{id}', [DashboardController::class, 'detailFaskes']);


Route::get('/kecamatan/{id}', [KecamatanController::class, 'show'])->name('kecamatan.show');
Route::get('/peringkat', [KecamatanController::class, 'ranking'])->name('kecamatan.ranking');
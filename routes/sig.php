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
| GeoJSON Kecamatan — sudah termasuk net_flow untuk choropleth
|--------------------------------------------------------------------------
*/

Route::get('/api/geojson-probolinggo', function () {
    $rows = DB::table('kecamatan')
        ->leftJoin('hasil_promethee', 'kecamatan.id', '=', 'hasil_promethee.kecamatan_id')
        ->select(
            'kecamatan.id',
            'kecamatan.WADMKC',
            DB::raw('ST_AsGeoJSON(geom) as geojson'),
            'hasil_promethee.net_flow',
            'hasil_promethee.leaving_flow',
            'hasil_promethee.entering_flow',
            'hasil_promethee.peringkat'
        )
        ->get();

    $features = [];

    foreach ($rows as $item) {
        if ($item->geojson) {
            $features[] = [
                'type' => 'Feature',
                'properties' => [
                    'id' => $item->id,
                    'nama' => $item->WADMKC,
                    'net_flow' => $item->net_flow !== null ? (float) $item->net_flow : null,
                    'leaving_flow' => $item->leaving_flow !== null ? (float) $item->leaving_flow : null,
                    'entering_flow' => $item->entering_flow !== null ? (float) $item->entering_flow : null,
                    'peringkat' => $item->peringkat,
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

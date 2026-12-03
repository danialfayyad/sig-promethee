<?php

namespace App\Imports;

use App\Models\FasilitasKesehatan;
use App\Models\Kecamatan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;

class FaskesImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $kecamatan = Kecamatan::where('WADMKC', $row['kecamatan'] ?? $row['wadmkc'] ?? null)->first();

        $lon = isset($row['longitude']) ? (float) $row['longitude'] : 0;
        $lat = isset($row['latitude']) ? (float) $row['latitude'] : 0;

        return new FasilitasKesehatan([
            'nama_faskes'         => $row['nama_faskes'] ?? $row['nama'] ?? null,
            'jenis'               => $row['jenis'],
            'kecamatan_id'        => $kecamatan ? $kecamatan->id : null,
            'jumlah_tenaga_medis' => $row['jumlah_tenaga_medis'] ?? 0,
            'latitude'            => $lat,
            'longitude'           => $lon,
            'geom'                => DB::getDriverName() === 'pgsql'
                ? DB::raw("ST_SetSRID(ST_MakePoint({$lon}, {$lat}), 4326)")
                : null,
        ]);
    }
}
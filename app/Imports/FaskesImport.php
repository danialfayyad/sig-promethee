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
        // Mencari ID kecamatan berdasarkan nama kolom WADMKC di database yang cocok dengan CSV
        $kecamatan = Kecamatan::where('WADMKC', $row['kecamatan'])->first();

        return new FasilitasKesehatan([
            'nama_faskes'         => $row['nama_faskes'],
            'jenis'               => $row['jenis'],
            'kecamatan_id'        => $kecamatan ? $kecamatan->id : null, // Mengubah nama teks menjadi ID angka yang valid
            'jumlah_tenaga_medis' => $row['jumlah_tenaga_medis'],
            'latitude'            => $row['latitude'],
            'longitude'           => $row['longitude'],
            'geom'                => DB::raw(
                "ST_SetSRID(ST_MakePoint({$row['longitude']}, {$row['latitude']}), 4326)"
            ),
        ]);
    }
}
<?php

namespace Database\Seeders;

use App\Models\FasilitasKesehatan;
use App\Models\Kecamatan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FasilitasKesehatanSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['kecamatan' => 'Kraksaan', 'nama_faskes' => 'RSUD Waluyo Jati Kraksaan', 'jenis' => 'Rumah Sakit Umum', 'jumlah_tenaga_medis' => 145, 'latitude' => -7.759500, 'longitude' => 113.416200],
            ['kecamatan' => 'Kraksaan', 'nama_faskes' => 'Puskesmas Kraksaan', 'jenis' => 'Puskesmas', 'jumlah_tenaga_medis' => 42, 'latitude' => -7.760400, 'longitude' => 113.413900],
            ['kecamatan' => 'Tongas', 'nama_faskes' => 'RSUD Tongas', 'jenis' => 'Rumah Sakit Umum', 'jumlah_tenaga_medis' => 98, 'latitude' => -7.734100, 'longitude' => 113.112800],
            ['kecamatan' => 'Dringu', 'nama_faskes' => 'Puskesmas Dringu', 'jenis' => 'Puskesmas', 'jumlah_tenaga_medis' => 36, 'latitude' => -7.772200, 'longitude' => 113.255400],
            ['kecamatan' => 'Paiton', 'nama_faskes' => 'RS Rizani Paiton', 'jenis' => 'Rumah Sakit Umum', 'jumlah_tenaga_medis' => 84, 'latitude' => -7.721900, 'longitude' => 113.524500],
            ['kecamatan' => 'Sukapura', 'nama_faskes' => 'Puskesmas Sukapura', 'jenis' => 'Puskesmas', 'jumlah_tenaga_medis' => 28, 'latitude' => -7.864800, 'longitude' => 113.025700],
        ];

        $isPgsql = DB::getDriverName() === 'pgsql';

        foreach ($samples as $row) {
            $kecamatan = Kecamatan::findByNameCaseInsensitive($row['kecamatan']);
            if (! $kecamatan) {
                continue;
            }

            $lat = (float) $row['latitude'];
            $lon = (float) $row['longitude'];

            FasilitasKesehatan::firstOrCreate(
                ['nama_faskes' => $row['nama_faskes']],
                [
                    'jenis' => $row['jenis'],
                    'kecamatan_id' => $kecamatan->id,
                    'jumlah_tenaga_medis' => $row['jumlah_tenaga_medis'],
                    'latitude' => $lat,
                    'longitude' => $lon,
                    'geom' => $isPgsql ? DB::raw("ST_SetSRID(ST_MakePoint({$lon}, {$lat}), 4326)") : null,
                ]
            );
        }
    }
}

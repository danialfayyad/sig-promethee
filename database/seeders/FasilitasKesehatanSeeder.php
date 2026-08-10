<?php

namespace Database\Seeders;

use App\Models\FasilitasKesehatan;
use Illuminate\Database\Seeder;

class FasilitasKesehatanSeeder extends Seeder
{
    public function run(): void
    {
        $faskes = [
            [
                'nama_faskes' => 'Puskesmas Sumbersari',
                'jenis' => 'Puskesmas',
                'kecamatan_id' => 1, // Pastikan ID Kecamatan 1 ada (misal: Sumbersari)
                'latitude' => -8.169123,
                'longitude' => 113.702012,
                'geom' => null, // Isi null jika tipe kolom nullable, atau sesuaikan jika menggunakan PostGIS/MySQL Spatial
            ],
            [
                'nama_faskes' => 'RSUD dr. Soebandi',
                'jenis' => 'Rumah Sakit',
                'kecamatan_id' => 2, // Misal: Patrang
                'latitude' => -8.151945,
                'longitude' => 113.714850,
                'geom' => null,
            ],
            [
                'nama_faskes' => 'Klinik Rolas Medika',
                'jenis' => 'Klinik',
                'kecamatan_id' => 3, // Misal: Kaliwates
                'latitude' => -8.175432,
                'longitude' => 113.682114,
                'geom' => null,
            ],
        ];

        foreach ($faskes as $data) {
            FasilitasKesehatan::create($data);
        }
    }
}
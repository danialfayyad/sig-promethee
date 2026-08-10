<?php

namespace Database\Seeders;

use App\Models\KriteriaPenilaian;
use Illuminate\Database\Seeder;

class KriteriaPenilaianSeeder extends Seeder
{
    public function run(): void
    {
        $kriteria = [
            [
                'kecamatan_id' => 1,
                'jumlah_penduduk' => 135400,
                'kepadatan_penduduk' => 3500.50,
                'jumlah_faskes' => 8,
                'jumlah_tenaga_medis' => 120,
                'aksesibilitas' => 85, // Misal skala 1-100
            ],
            [
                'kecamatan_id' => 2,
                'jumlah_penduduk' => 98500,
                'kepadatan_penduduk' => 2800.75,
                'jumlah_faskes' => 12,
                'jumlah_tenaga_medis' => 250,
                'aksesibilitas' => 90,
            ],
            [
                'kecamatan_id' => 3,
                'jumlah_penduduk' => 120300,
                'kepadatan_penduduk' => 3100.20,
                'jumlah_faskes' => 10,
                'jumlah_tenaga_medis' => 180,
                'aksesibilitas' => 88,
            ],
        ];

        foreach ($kriteria as $data) {
            KriteriaPenilaian::create($data);
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\HasilPromethee;
use Illuminate\Database\Seeder;

class HasilPrometheeSeeder extends Seeder
{
    public function run(): void
    {
        $hasil = [
            [
                'kecamatan_id' => 2, // Patrang
                'leaving_flow' => 0.4500,
                'entering_flow' => 0.1200,
                'net_flow' => 0.3300,
                'peringkat' => 1,
            ],
            [
                'kecamatan_id' => 3, // Kaliwates
                'leaving_flow' => 0.3200,
                'entering_flow' => 0.2100,
                'net_flow' => 0.1100,
                'peringkat' => 2,
            ],
            [
                'kecamatan_id' => 1, // Sumbersari
                'leaving_flow' => 0.1500,
                'entering_flow' => 0.3500,
                'net_flow' => -0.2000,
                'peringkat' => 3,
            ],
        ];

        foreach ($hasil as $data) {
            HasilPromethee::create($data);
        }
    }
}
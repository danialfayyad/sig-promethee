<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use Illuminate\Database\Seeder;

class KecamatanSeeder extends Seeder
{
    public function run(): void
    {
        $kecamatan = [
            [
                'id' => 1,
                'NAMOBJ' => 'Kecamatan Probolinggo 1', // Atau sesuaikan dengan nama kecamatan riil
                'WADMKC' => 'Kecamatan Probolinggo 1',
            ],
            [
                'id' => 2,
                'NAMOBJ' => 'Kecamatan Probolinggo 2',
                'WADMKC' => 'Kecamatan Probolinggo 2',
            ],
            [
                'id' => 3,
                'NAMOBJ' => 'Kecamatan Probolinggo 3',
                'WADMKC' => 'Kecamatan Probolinggo 3',
            ],
        ];

        foreach ($kecamatan as $data) {
            Kecamatan::create($data);
        }
    }
}
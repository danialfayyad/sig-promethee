<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use Illuminate\Database\Seeder;

class KecamatanSeeder extends Seeder
{
    public function run(): void
    {
        $kecamatans = [
            ['WADMKC' => 'Bantaran', 'jumlah_penduduk' => 46137, 'kepadatan_penduduk' => 1095.00],
            ['WADMKC' => 'Banyuanyar', 'jumlah_penduduk' => 58249, 'kepadatan_penduduk' => 1275.00],
            ['WADMKC' => 'Besuk', 'jumlah_penduduk' => 53260, 'kepadatan_penduduk' => 152.00],
            ['WADMKC' => 'Dringu', 'jumlah_penduduk' => 54086, 'kepadatan_penduduk' => 1737.00],
            ['WADMKC' => 'Gading', 'jumlah_penduduk' => 56339, 'kepadatan_penduduk' => 384.00],
            ['WADMKC' => 'Gending', 'jumlah_penduduk' => 43784, 'kepadatan_penduduk' => 1196.00],
            ['WADMKC' => 'Kotaanyar', 'jumlah_penduduk' => 38559, 'kepadatan_penduduk' => 906.00],
            ['WADMKC' => 'Kraksaan', 'jumlah_penduduk' => 71679, 'kepadatan_penduduk' => 1896.00],
            ['WADMKC' => 'Krejengan', 'jumlah_penduduk' => 42831, 'kepadatan_penduduk' => 1244.00],
            ['WADMKC' => 'Krucil', 'jumlah_penduduk' => 60443, 'kepadatan_penduduk' => 298.00],
            ['WADMKC' => 'Kuripan', 'jumlah_penduduk' => 31856, 'kepadatan_penduduk' => 477.00],
            ['WADMKC' => 'Leces', 'jumlah_penduduk' => 59117, 'kepadatan_penduduk' => 1606.00],
            ['WADMKC' => 'Lumbang', 'jumlah_penduduk' => 69493, 'kepadatan_penduduk' => 367.00],
            ['WADMKC' => 'Maron', 'jumlah_penduduk' => 69493, 'kepadatan_penduduk' => 1352.00],
            ['WADMKC' => 'Paiton', 'jumlah_penduduk' => 72376, 'kepadatan_penduduk' => 1358.00],
            ['WADMKC' => 'Pajarakan', 'jumlah_penduduk' => 35474, 'kepadatan_penduduk' => 1662.00],
            ['WADMKC' => 'Pakuniran', 'jumlah_penduduk' => 46804, 'kepadatan_penduduk' => 411.00],
            ['WADMKC' => 'Sukapura', 'jumlah_penduduk' => 20162, 'kepadatan_penduduk' => 198.00],
            ['WADMKC' => 'Sumber', 'jumlah_penduduk' => 27080, 'kepadatan_penduduk' => 191.00],
            ['WADMKC' => 'Sumberasih', 'jumlah_penduduk' => 67344, 'kepadatan_penduduk' => 2226.00],
            ['WADMKC' => 'Tegalsiwalan', 'jumlah_penduduk' => 38920, 'kepadatan_penduduk' => 932.00],
            ['WADMKC' => 'Tiris', 'jumlah_penduduk' => 73965, 'kepadatan_penduduk' => 446.00],
            ['WADMKC' => 'Tongas', 'jumlah_penduduk' => 71444, 'kepadatan_penduduk' => 917.00],
            ['WADMKC' => 'Wonomerto', 'jumlah_penduduk' => 44512, 'kepadatan_penduduk' => 975.00],
        ];

        foreach ($kecamatans as $row) {
            Kecamatan::firstOrCreate(
                ['WADMKC' => $row['WADMKC']],
                [
                    'NAMOBJ' => $row['WADMKC'],
                    'jumlah_penduduk' => $row['jumlah_penduduk'],
                    'kepadatan_penduduk' => $row['kepadatan_penduduk'],
                ]
            );
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Pastikan KecamatanSeeder dijalankan lebih dulu jika Anda membuatnya
            // KecamatanSeeder::class, 
            KecamatanSeeder::class,
            FasilitasKesehatanSeeder::class,
            KriteriaPenilaianSeeder::class,
            HasilPrometheeSeeder::class,
        ]);
    }
}
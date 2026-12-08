<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use App\Models\KriteriaPenilaian;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class KriteriaPenilaianSeeder extends Seeder
{
    public function run(): void
    {
        $hasLegacyCount = Schema::hasColumn('kriteria_penilaian', 'jumlah_faskes');

        foreach (Kecamatan::all() as $kecamatan) {
            $defaults = ['aksesibilitas' => 4.50];
            if ($hasLegacyCount) {
                $defaults['jumlah_faskes'] = $kecamatan->fasilitasKesehatan()->count();
            }

            KriteriaPenilaian::firstOrCreate(
                ['kecamatan_id' => $kecamatan->id],
                $defaults
            );
        }
    }
}

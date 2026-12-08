<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use App\Services\PrometheeService;
use Illuminate\Database\Seeder;

class HasilPrometheeSeeder extends Seeder
{
    public function run(): void
    {
        if (Kecamatan::count() < 2) {
            return;
        }

        app(PrometheeService::class)->calculate();
    }
}

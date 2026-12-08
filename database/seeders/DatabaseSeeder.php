<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@probolinggokab.go.id'],
            [
                'name' => 'Administrator Dinkes',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        if ($admin->role !== 'admin') {
            $admin->role = 'admin';
            $admin->save();
        }

        $this->call([
            KecamatanSeeder::class,
            FasilitasKesehatanSeeder::class,
            KriteriaPenilaianSeeder::class,
            HasilPrometheeSeeder::class,
        ]);
    }
}

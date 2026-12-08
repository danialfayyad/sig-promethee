<?php

namespace Tests\Feature;

use App\Imports\FaskesImport;
use App\Models\FasilitasKesehatan;
use App\Models\Kecamatan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_user_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_admin_can_manage_faskes_kriteria_and_calculate_promethee(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $kecA = Kecamatan::create([
            'WADMKC' => 'Gending',
            'jumlah_penduduk' => 42000,
            'kepadatan_penduduk' => 1150,
        ]);
        $kecB = Kecamatan::create([
            'WADMKC' => 'Maron',
            'jumlah_penduduk' => 65000,
            'kepadatan_penduduk' => 1450,
        ]);

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/kecamatan?search=gend')->assertOk()->assertSee('Gending');
        $this->actingAs($admin)->get('/admin/faskes')->assertOk();
        $this->actingAs($admin)->get('/admin/kriteria?search=mar')->assertOk()->assertSee('Maron');
        $this->actingAs($admin)->get('/admin/promethee')->assertOk();
        $this->actingAs($admin)->get('/admin/kecamatan/locate?lat=-7.78&lng=113.31')
            ->assertOk()
            ->assertJsonStructure(['kecamatan_id', 'nama']);

        $this->actingAs($admin)->post('/admin/faskes', [
            'nama_faskes' => 'Puskesmas Gending',
            'jenis' => 'Puskesmas',
            'kecamatan_id' => $kecA->id,
            'jumlah_tenaga_medis' => 24,
            'latitude' => -7.78,
            'longitude' => 113.31,
        ])->assertRedirect(route('admin.faskes.index'));

        $this->assertDatabaseHas('fasilitas_kesehatan', [
            'nama_faskes' => 'Puskesmas Gending',
            'kecamatan_id' => $kecA->id,
        ]);

        $this->actingAs($admin)->put("/admin/kriteria/{$kecB->id}", [
            'aksesibilitas' => 7.4,
        ])->assertRedirect(route('admin.kriteria.index'));

        $this->assertDatabaseHas('kriteria_penilaian', [
            'kecamatan_id' => $kecB->id,
            'aksesibilitas' => 7.4,
        ]);

        $this->actingAs($admin)->post('/admin/promethee/hitung', [
            'preference' => 'vshape',
            'weights' => [
                'jumlah_penduduk' => 0.20,
                'kepadatan_penduduk' => 0.15,
                'jumlah_faskes' => 0.25,
                'jumlah_tenaga_medis' => 0.20,
                'aksesibilitas' => 0.20,
            ],
        ])->assertRedirect(route('admin.promethee.index'));

        $this->assertDatabaseCount('hasil_promethee', 2);
        $this->assertSame(1, FasilitasKesehatan::count());

        $this->actingAs($admin)->get('/admin/faskes/template')->assertOk();
        $this->actingAs($admin)->get('/admin/faskes/export')->assertOk();
        $this->actingAs($admin)->get('/admin/promethee/export')->assertOk();
        $this->actingAs($admin)->get('/admin/kecamatan/template')->assertOk();
    }

    public function test_faskes_import_matches_case_insensitively_and_skips_invalid_rows(): void
    {
        Kecamatan::create(['WADMKC' => 'Kraksaan', 'jumlah_penduduk' => 71679, 'kepadatan_penduduk' => 1896]);

        $import = new FaskesImport;

        $validModel = $import->model([
            'nama_faskes' => 'Puskesmas Kraksaan',
            'jenis' => 'Puskesmas',
            'kecamatan' => 'kecamatan kraksaan',
            'jumlah_tenaga_medis' => 42,
            'latitude' => -7.76,
            'longitude' => 113.41,
        ]);
        $this->assertNotNull($validModel);
        $validModel->save();

        $invalidModel = $import->model([
            'nama_faskes' => 'Klinik Entah',
            'jenis' => 'Klinik Pratama',
            'kecamatan' => 'Tidak Ada',
            'jumlah_tenaga_medis' => 5,
            'latitude' => -7.76,
            'longitude' => 113.41,
        ]);
        $this->assertNull($invalidModel);

        $this->assertSame(1, $import->imported);
        $this->assertSame(1, $import->skipped);
    }

    public function test_database_seeder_runs_cleanly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(24, Kecamatan::count());
        $this->assertGreaterThanOrEqual(6, FasilitasKesehatan::count());
        $this->assertDatabaseCount('hasil_promethee', 24);
    }
}

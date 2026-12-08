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

    public function test_faskes_ikut_puskesmas_induk_forces_zero_nakes_in_crud_and_import(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kec = Kecamatan::create(['WADMKC' => 'Sukapura', 'jumlah_penduduk' => 20162, 'kepadatan_penduduk' => 198]);

        $this->actingAs($admin)->post('/admin/faskes', [
            'nama_faskes' => 'Pustu Ngadisari',
            'jenis' => 'Puskesmas Pembantu',
            'kecamatan_id' => $kec->id,
            'jumlah_tenaga_medis' => 15,
            'ikut_puskesmas_induk' => '1',
            'latitude' => -7.91,
            'longitude' => 112.97,
        ])->assertRedirect(route('admin.faskes.index'));

        $this->assertDatabaseHas('fasilitas_kesehatan', [
            'nama_faskes' => 'Pustu Ngadisari',
            'jenis' => 'Puskesmas Pembantu',
            'jumlah_tenaga_medis' => 0,
            'ikut_puskesmas_induk' => true,
        ]);

        $import = new FaskesImport;
        $importedPustu = $import->model([
            'nama_faskes' => 'Pustu Wonotoro',
            'jenis' => 'Puskesmas Pembantu',
            'kecamatan' => 'Sukapura',
            'jumlah_tenaga_medis' => 9,
            'ikut_puskesmas_induk' => '1',
            'latitude' => -7.90,
            'longitude' => 112.98,
        ]);

        $this->assertNotNull($importedPustu);
        $this->assertTrue($importedPustu->ikut_puskesmas_induk);
        $this->assertSame(0, $importedPustu->jumlah_tenaga_medis);
    }

    public function test_database_seeder_runs_cleanly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(24, Kecamatan::count());
        $this->assertGreaterThanOrEqual(6, FasilitasKesehatan::count());
        $this->assertDatabaseCount('hasil_promethee', 24);
    }
}

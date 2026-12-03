<?php

namespace Tests\Feature;

use App\Models\FasilitasKesehatan;
use App\Models\Kecamatan;
use App\Models\User;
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
        $this->actingAs($admin)->get('/admin/kecamatan')->assertOk()->assertSee('Gending');
        $this->actingAs($admin)->get('/admin/faskes')->assertOk();
        $this->actingAs($admin)->get('/admin/kriteria')->assertOk();
        $this->actingAs($admin)->get('/admin/promethee')->assertOk();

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

        $this->actingAs($admin)->post('/admin/promethee/hitung')
            ->assertRedirect(route('admin.promethee.index'));

        $this->assertDatabaseCount('hasil_promethee', 2);
        $this->assertSame(1, FasilitasKesehatan::count());
    }
}

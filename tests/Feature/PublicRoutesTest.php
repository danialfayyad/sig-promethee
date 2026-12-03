<?php

namespace Tests\Feature;

use App\Models\FasilitasKesehatan;
use App\Models\Kecamatan;
use App\Models\KriteriaPenilaian;
use App\Services\PrometheeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_and_api_endpoints_return_expected_data(): void
    {
        $kecA = Kecamatan::create([
            'WADMKC' => 'Dringu',
            'jumlah_penduduk' => 54000,
            'kepadatan_penduduk' => 1700.5,
        ]);
        $kecB = Kecamatan::create([
            'WADMKC' => 'Tongas',
            'jumlah_penduduk' => 68000,
            'kepadatan_penduduk' => 1200.0,
        ]);

        KriteriaPenilaian::create(['kecamatan_id' => $kecA->id, 'aksesibilitas' => 4.2]);
        KriteriaPenilaian::create(['kecamatan_id' => $kecB->id, 'aksesibilitas' => 8.9]);

        $faskes = FasilitasKesehatan::create([
            'kecamatan_id' => $kecA->id,
            'nama_faskes' => 'Puskesmas Dringu',
            'jenis' => 'Puskesmas',
            'jumlah_tenaga_medis' => 28,
            'latitude' => -7.772,
            'longitude' => 113.255,
        ]);

        app(PrometheeService::class)->calculate();

        $this->get('/')->assertOk()->assertSee('Dringu');
        $this->get('/peringkat')->assertOk()->assertSee('Dringu')->assertSee('Tongas');
        $this->get('/dashboard')->assertRedirect(route('kecamatan.ranking'));
        $this->get("/kecamatan/{$kecA->id}")->assertOk()->assertSee('Dringu')->assertSee('54.000');

        $this->getJson('/api/dashboard')
            ->assertOk()
            ->assertJson([
                'total_kecamatan' => 2,
                'total_faskes' => 1,
                'puskesmas' => 1,
            ]);

        $this->getJson("/api/kecamatan/{$kecA->id}")
            ->assertOk()
            ->assertJson([
                'nama' => 'Dringu',
                'penduduk' => 54000,
                'jumlah_faskes' => 1,
                'tenaga_medis' => 28,
                'aksesibilitas' => 4.2,
            ]);

        $this->getJson("/api/faskes/{$faskes->id}")
            ->assertOk()
            ->assertJson([
                'nama' => 'Puskesmas Dringu',
                'jenis' => 'Puskesmas',
                'kecamatan' => 'Dringu',
            ]);

        $this->getJson('/api/faskes-data')
            ->assertOk()
            ->assertJsonPath('type', 'FeatureCollection')
            ->assertJsonCount(1, 'features');

        $this->getJson('/api/geojson-probolinggo')
            ->assertOk()
            ->assertJsonPath('type', 'FeatureCollection');
    }
}

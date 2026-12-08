<?php

namespace Tests\Unit;

use App\Models\FasilitasKesehatan;
use App\Models\HasilPromethee;
use App\Models\Kecamatan;
use App\Models\KriteriaPenilaian;
use App\Services\PrometheeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrometheeServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_calculate_requires_at_least_two_kecamatan(): void
    {
        Kecamatan::create(['WADMKC' => 'Kraksaan', 'jumlah_penduduk' => 50000, 'kepadatan_penduduk' => 1200]);

        $this->expectException(\RuntimeException::class);

        app(PrometheeService::class)->calculate();
    }

    public function test_calculate_usual_ranks_kecamatan_accurately_and_persists_results(): void
    {
        $highPriority = Kecamatan::create([
            'WADMKC' => 'Sumber',
            'jumlah_penduduk' => 90000,
            'kepadatan_penduduk' => 2500,
        ]);
        KriteriaPenilaian::create([
            'kecamatan_id' => $highPriority->id,
            'aksesibilitas' => 18.5,
        ]);
        FasilitasKesehatan::create([
            'kecamatan_id' => $highPriority->id,
            'nama_faskes' => 'Puskesmas Sumber',
            'jenis' => 'Puskesmas',
            'jumlah_tenaga_medis' => 10,
            'latitude' => -7.9,
            'longitude' => 113.1,
        ]);

        $lowPriority = Kecamatan::create([
            'WADMKC' => 'Kraksaan',
            'jumlah_penduduk' => 45000,
            'kepadatan_penduduk' => 900,
        ]);
        KriteriaPenilaian::create([
            'kecamatan_id' => $lowPriority->id,
            'aksesibilitas' => 2.5,
        ]);
        FasilitasKesehatan::create([
            'kecamatan_id' => $lowPriority->id,
            'nama_faskes' => 'RSUD Waluyo Jati',
            'jenis' => 'Rumah Sakit Umum',
            'jumlah_tenaga_medis' => 120,
            'latitude' => -7.76,
            'longitude' => 113.41,
        ]);
        FasilitasKesehatan::create([
            'kecamatan_id' => $lowPriority->id,
            'nama_faskes' => 'Puskesmas Kraksaan',
            'jenis' => 'Puskesmas',
            'jumlah_tenaga_medis' => 40,
            'latitude' => -7.77,
            'longitude' => 113.42,
        ]);

        $service = app(PrometheeService::class);
        $output = $service->calculate(null, 'usual');

        $this->assertSame(2, $output['count']);
        $this->assertSame('usual', $output['preference']);
        $this->assertSame('Sumber', $output['results'][0]['nama_kecamatan']);
        $this->assertSame(1, $output['results'][0]['peringkat']);
        $this->assertEqualsWithDelta(1.0, $output['results'][0]['net_flow'], 0.0001);

        $this->assertSame('Kraksaan', $output['results'][1]['nama_kecamatan']);
        $this->assertSame(2, $output['results'][1]['peringkat']);
        $this->assertEqualsWithDelta(-1.0, $output['results'][1]['net_flow'], 0.0001);

        $this->assertDatabaseHas('hasil_promethee', [
            'kecamatan_id' => $highPriority->id,
            'peringkat' => 1,
        ]);

        $summary = $service->summary();
        $this->assertSame(2, $summary['total_kecamatan']);
        $this->assertSame(2, $summary['calculated']);
        $this->assertTrue($summary['is_complete']);
        $this->assertSame($highPriority->id, $summary['top']->kecamatan_id);
        $this->assertSame(2, HasilPromethee::count());
    }

    public function test_evaluate_preference_matches_proposal_equations_for_types_iii_iv_and_v(): void
    {
        $service = app(PrometheeService::class);

        // Tipe III (V-Shape, Persamaan 2.5)
        $this->assertEqualsWithDelta(0.0, $service->evaluatePreference(0.0, 'vshape', 0.0, 100.0), 0.0001);
        $this->assertEqualsWithDelta(0.25, $service->evaluatePreference(25.0, 'vshape', 0.0, 100.0), 0.0001);
        $this->assertEqualsWithDelta(1.0, $service->evaluatePreference(150.0, 'vshape', 0.0, 100.0), 0.0001);

        // Tipe IV (Level Criterion, Persamaan 2.7)
        $this->assertEqualsWithDelta(0.0, $service->evaluatePreference(10.0, 'level', 13.0, 63.0), 0.0001);
        $this->assertEqualsWithDelta(0.5, $service->evaluatePreference(30.0, 'level', 13.0, 63.0), 0.0001);
        $this->assertEqualsWithDelta(0.5, $service->evaluatePreference(63.0, 'level', 13.0, 63.0), 0.0001);
        $this->assertEqualsWithDelta(1.0, $service->evaluatePreference(64.0, 'level', 13.0, 63.0), 0.0001);

        // Tipe V (Linear + Indifference Area, Persamaan 2.6)
        $this->assertEqualsWithDelta(0.0, $service->evaluatePreference(1.0, 'linear_indifference', 1.0, 6.0), 0.0001);
        $this->assertEqualsWithDelta(0.5, $service->evaluatePreference(3.5, 'linear_indifference', 1.0, 6.0), 0.0001);
        $this->assertEqualsWithDelta(1.0, $service->evaluatePreference(7.5, 'linear_indifference', 1.0, 6.0), 0.0001);
    }

    public function test_calculate_proposal_mode_computes_stats_thresholds_and_ranks(): void
    {
        $sumber = Kecamatan::create(['WADMKC' => 'Sumber', 'jumlah_penduduk' => 27080, 'kepadatan_penduduk' => 191]);
        $sukapura = Kecamatan::create(['WADMKC' => 'Sukapura', 'jumlah_penduduk' => 20162, 'kepadatan_penduduk' => 198]);
        $dringu = Kecamatan::create(['WADMKC' => 'Dringu', 'jumlah_penduduk' => 54086, 'kepadatan_penduduk' => 1737]);
        $kraksaan = Kecamatan::create(['WADMKC' => 'Kraksaan', 'jumlah_penduduk' => 71679, 'kepadatan_penduduk' => 1896]);

        KriteriaPenilaian::create(['kecamatan_id' => $sumber->id, 'aksesibilitas' => 5.18]);
        KriteriaPenilaian::create(['kecamatan_id' => $sukapura->id, 'aksesibilitas' => 6.50]);
        KriteriaPenilaian::create(['kecamatan_id' => $dringu->id, 'aksesibilitas' => 2.24]);
        KriteriaPenilaian::create(['kecamatan_id' => $kraksaan->id, 'aksesibilitas' => 1.97]);

        FasilitasKesehatan::create(['kecamatan_id' => $sumber->id, 'nama_faskes' => 'Puskesmas Sumber', 'jenis' => 'Puskesmas', 'jumlah_tenaga_medis' => 29, 'latitude' => -7.9, 'longitude' => 113.1]);
        FasilitasKesehatan::create(['kecamatan_id' => $sukapura->id, 'nama_faskes' => 'Puskesmas Sukapura', 'jenis' => 'Puskesmas', 'jumlah_tenaga_medis' => 46, 'latitude' => -7.8, 'longitude' => 113.0]);
        FasilitasKesehatan::create(['kecamatan_id' => $dringu->id, 'nama_faskes' => 'Puskesmas Dringu', 'jenis' => 'Puskesmas', 'jumlah_tenaga_medis' => 36, 'latitude' => -7.7, 'longitude' => 113.2]);
        FasilitasKesehatan::create(['kecamatan_id' => $kraksaan->id, 'nama_faskes' => 'RSUD Waluyo Jati', 'jenis' => 'Rumah Sakit Umum', 'jumlah_tenaga_medis' => 300, 'latitude' => -7.76, 'longitude' => 113.41]);
        FasilitasKesehatan::create(['kecamatan_id' => $kraksaan->id, 'nama_faskes' => 'Puskesmas Kraksaan', 'jenis' => 'Puskesmas', 'jumlah_tenaga_medis' => 55, 'latitude' => -7.76, 'longitude' => 113.42]);

        $output = app(PrometheeService::class)->calculate();

        $this->assertSame('proposal', $output['preference']);
        $this->assertSame(4, $output['count']);
        $this->assertSame('vshape', $output['stats']['jumlah_penduduk']['type']);
        $this->assertSame('linear_indifference', $output['stats']['kepadatan_penduduk']['type']);
        $this->assertSame('level', $output['stats']['jumlah_faskes']['type']);
        $this->assertSame('vshape', $output['stats']['jumlah_tenaga_medis']['type']);
        $this->assertSame('linear_indifference', $output['stats']['aksesibilitas']['type']);

        // q = 0.2 * p for Tipe IV & V (Persamaan 3.1)
        $this->assertEqualsWithDelta(
            $output['stats']['aksesibilitas']['std'],
            $output['stats']['aksesibilitas']['p'],
            0.001
        );
        $this->assertEqualsWithDelta(
            0.2 * $output['stats']['aksesibilitas']['p'],
            $output['stats']['aksesibilitas']['q'],
            0.001
        );

        // Sum of net flows in PROMETHEE II must always equal 0
        $netSum = array_sum(array_column($output['results'], 'net_flow'));
        $this->assertEqualsWithDelta(0.0, $netSum, 0.0001);

        // Kraksaan (2 faskes, 355 nakes, 1.97 km) should be lowest priority (#4)
        $this->assertSame('Kraksaan', $output['results'][3]['nama_kecamatan']);
    }

    public function test_calculate_supports_vshape_and_reports_missing_criteria(): void
    {
        $kecA = Kecamatan::create(['WADMKC' => 'Pajarakan', 'jumlah_penduduk' => 35000, 'kepadatan_penduduk' => 1600]);
        $kecB = Kecamatan::create(['WADMKC' => 'Tiris', 'jumlah_penduduk' => 74000, 'kepadatan_penduduk' => 450]);
        $kecC = Kecamatan::create(['WADMKC' => 'Sukapura', 'jumlah_penduduk' => 20000, 'kepadatan_penduduk' => 200]);

        KriteriaPenilaian::create(['kecamatan_id' => $kecB->id, 'aksesibilitas' => 12.0]);
        KriteriaPenilaian::create(['kecamatan_id' => $kecC->id, 'aksesibilitas' => 4.0]);

        $output = app(PrometheeService::class)->calculate(null, 'vshape');

        $this->assertSame('vshape', $output['preference']);
        $this->assertSame(['Pajarakan'], $output['missing_akses']);
        $this->assertSame(3, $output['count']);
        $this->assertSame(3, HasilPromethee::count());
    }

    public function test_calculate_rejects_weights_not_summing_to_one(): void
    {
        Kecamatan::create(['WADMKC' => 'Dringu', 'jumlah_penduduk' => 54000, 'kepadatan_penduduk' => 1700]);
        Kecamatan::create(['WADMKC' => 'Tongas', 'jumlah_penduduk' => 71000, 'kepadatan_penduduk' => 900]);

        $this->expectException(\InvalidArgumentException::class);

        app(PrometheeService::class)->calculate([
            'jumlah_penduduk' => 0.50,
            'kepadatan_penduduk' => 0.10,
            'jumlah_faskes' => 0.10,
            'jumlah_tenaga_medis' => 0.10,
            'aksesibilitas' => 0.10,
        ]);
    }
}

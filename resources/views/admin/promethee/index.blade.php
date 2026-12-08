@extends('admin.layouts.app')
@section('title', 'PROMETHEE II Perhitungan Prioritas')

@section('content')
<div class="mb-6 flex items-start justify-between gap-4 flex-wrap">
    <div>
        <p class="text-xs font-mono-data uppercase tracking-wider text-teal-dark font-semibold mb-1">
            PROMETHEE II
        </p>
        <h1 class="text-2xl sm:text-3xl font-display font-bold text-ink tracking-tight">Perhitungan Prioritas</h1>
        <p class="text-ink-soft mt-1 text-sm max-w-2xl">
            Menghitung <em>leaving flow</em> (Φ⁺), <em>entering flow</em> (Φ⁻), dan <em>net flow</em> (Φ = Φ⁺ - Φ⁻). Net flow tertinggi menandakan prioritas peningkatan tertinggi.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        @if($results->count() > 0)
            <a href="{{ route('admin.promethee.export') }}"
               class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-lg border border-line bg-paper hover:bg-mint text-teal-dark text-sm font-semibold transition-colors">
                Export Excel
            </a>
        @endif
    </div>
</div>

@if(count($summary['missing_akses'] ?? []) > 0 || count($summary['missing_penduduk'] ?? []) > 0)
    <div class="mb-6 rounded-xl border border-amber/50 bg-amber/10 px-5 py-4 text-sm text-ink" role="alert">
        <p class="font-display font-bold text-[#92400E]">Data Kriteria Belum Lengkap</p>
        @if(count($summary['missing_akses'] ?? []) > 0)
            <p class="text-xs sm:text-sm text-ink mt-1">
                Kecamatan tanpa nilai <strong>aksesibilitas</strong>: <strong>{{ implode(', ', $summary['missing_akses']) }}</strong>.
                <a href="{{ route('admin.kriteria.index') }}" class="font-semibold text-teal-dark hover:underline ml-1">Lengkapi sekarang</a>
            </p>
        @endif
        @if(count($summary['missing_penduduk'] ?? []) > 0)
            <p class="text-xs sm:text-sm text-ink mt-1">
                Kecamatan tanpa data <strong>jumlah penduduk</strong>: <strong>{{ implode(', ', $summary['missing_penduduk']) }}</strong>.
                <a href="{{ route('admin.kecamatan.index') }}" class="font-semibold text-teal-dark hover:underline ml-1">Lengkapi sekarang</a>
            </p>
        @endif
    </div>
@endif

{{-- Ringkasan --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-paper rounded-xl border border-line p-4">
        <p class="text-xs uppercase tracking-wide text-ink-soft font-mono-data">Total Kecamatan</p>
        <p class="font-mono-data text-2xl font-bold text-ink mt-1">{{ $summary['total_kecamatan'] }}</p>
    </div>
    <div class="bg-paper rounded-xl border border-line p-4">
        <p class="text-xs uppercase tracking-wide text-ink-soft font-mono-data">Sudah Dihitung</p>
        <p class="font-mono-data text-2xl font-bold text-teal-dark mt-1">{{ $summary['calculated'] }}</p>
        <p class="text-xs text-ink-soft mt-1">{{ $summary['is_complete'] ? 'Lengkap' : 'Belum lengkap' }}</p>
    </div>
    <div class="bg-paper rounded-xl border border-line p-4">
        <p class="text-xs uppercase tracking-wide text-ink-soft font-mono-data">Prioritas #1</p>
        <p class="font-display text-sm font-bold text-ink mt-1 truncate">{{ $summary['top']->kecamatan->WADMKC ?? '-' }}</p>
        <p class="font-mono-data text-xs text-ink-soft mt-1">{{ $summary['top'] ? number_format($summary['top']->net_flow, 4) : '-' }}</p>
    </div>
    <div class="bg-paper rounded-xl border border-line p-4">
        <p class="text-xs uppercase tracking-wide text-ink-soft font-mono-data">Update Terakhir</p>
        <p class="text-sm font-medium text-ink mt-1">{{ $summary['last_update'] ? \Carbon\Carbon::parse($summary['last_update'])->translatedFormat('d M Y H:i') : 'Belum pernah' }}</p>
    </div>
</div>

{{-- Konfigurasi Bobot & Perhitungan --}}
<form action="{{ route('admin.promethee.calculate') }}"
      method="POST"
      onsubmit="return confirm('Hitung ulang PROMETHEE II untuk seluruh kecamatan dengan konfigurasi di bawah?')"
      class="bg-paper rounded-xl border border-line p-5 mb-6">
    @csrf

    <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
        <div>
            <h2 class="font-display font-bold text-ink">Bobot Kriteria &amp; Fungsi Preferensi</h2>
            <p class="text-xs text-ink-soft mt-0.5">
                Nilai default berasal dari <code class="bg-mint border border-line px-1.5 py-0.5 rounded">config/promethee.php</code>. Total bobot harus tepat <strong>1.00</strong>.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <span id="weightSumBadge" class="text-xs font-mono-data font-semibold px-3 py-1 rounded-full bg-mint border border-line text-teal-dark">
                Total: 1.00
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 mb-4">
        @foreach($weights as $k => $w)
            <div class="rounded-lg bg-mint border border-line p-3">
                <label for="weight_{{ $k }}" class="block text-[11px] font-mono-data uppercase tracking-wide text-ink-soft font-semibold">
                    {{ str_replace('_', ' ', $k) }}
                </label>
                <input id="weight_{{ $k }}"
                       type="number"
                       step="0.01"
                       min="0"
                       max="1"
                       name="weights[{{ $k }}]"
                       value="{{ old('weights.' . $k, number_format($w, 2, '.', '')) }}"
                       class="promethee-weight-input mt-1.5 w-full min-h-[38px] bg-paper border border-line rounded-md px-2.5 py-1 text-sm font-mono-data font-bold text-teal-dark focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                <p class="text-[11px] text-ink-soft mt-1">{{ $directions[$k] === 'benefit' ? 'benefit (tinggi)' : 'cost (rendah)' }}</p>
            </div>
        @endforeach
    </div>

    <div class="flex flex-wrap items-end justify-between gap-4 pt-4 border-t border-line">
        <div class="w-full sm:w-auto">
            <label for="preference_mode" class="block text-xs font-semibold text-ink-soft mb-1">
                Fungsi Preferensi PROMETHEE
            </label>
            <select id="preference_mode" name="preference"
                    class="w-full sm:w-96 min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-sm text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                <option value="proposal" {{ old('preference', $preference) === 'proposal' ? 'selected' : '' }}>Kombinasi Proposal (Tipe III, IV, V — otomatis q &amp; p)</option>
                <option value="usual" {{ old('preference', $preference) === 'usual' ? 'selected' : '' }}>Usual (Tipe I: selisih langsung = 1)</option>
                <option value="vshape" {{ old('preference', $preference) === 'vshape' ? 'selected' : '' }}>V-Shape (Tipe III: proporsional rentang data)</option>
            </select>
        </div>

        <button type="submit"
                id="btnCalculatePromethee"
                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2.5 rounded-lg bg-teal-dark hover:bg-teal disabled:opacity-50 text-white text-sm font-semibold transition-colors">
            Hitung Ulang PROMETHEE
        </button>
    </div>
</form>

{{-- Statistik Deskriptif & Parameter Ambang Batas (Persamaan 3.1) --}}
@if(! empty($stats))
    <div class="bg-paper rounded-xl border border-line overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-line flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-display font-bold text-ink">Statistik Deskriptif &amp; Parameter Ambang Batas</h2>
                <p class="text-xs text-ink-soft mt-0.5">
                    Parameter <span class="font-mono-data">p</span> diturunkan dari <span class="font-mono-data">range(X)</span> atau <span class="font-mono-data">std(X)</span> dan <span class="font-mono-data">q = 0,2p</span> sesuai Persamaan (3.1) Proposal.
                </p>
            </div>
            <span class="text-xs font-mono-data text-teal-dark bg-mint border border-line px-2.5 py-1 rounded-full">
                Mode: {{ $preference }}
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-mint border-b border-line text-ink-soft text-[11px] font-mono-data uppercase tracking-wider">
                        <th class="p-3">Kriteria</th>
                        <th class="p-3">Tipe Fungsi</th>
                        <th class="p-3 text-right">Min</th>
                        <th class="p-3 text-right">Max</th>
                        <th class="p-3 text-right">Mean</th>
                        <th class="p-3 text-right">Std</th>
                        <th class="p-3 text-right">Range</th>
                        <th class="p-3 text-right">q</th>
                        <th class="p-3 text-right">p</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line text-xs">
                    @foreach($stats as $key => $s)
                        @php($dec = $key === 'aksesibilitas' ? 2 : ($key === 'jumlah_faskes' ? 2 : 1))
                        <tr class="hover:bg-mint/50">
                            <td class="p-3 font-semibold text-ink capitalize">{{ str_replace('_', ' ', $key) }}</td>
                            <td class="p-3 text-ink-soft">
                                {{ $s['label'] }}
                                <span class="block text-[10px] font-mono-data text-ink-soft/80">basis: {{ $s['basis'] }}</span>
                            </td>
                            <td class="p-3 text-right font-mono-data tabular-nums text-ink">{{ number_format($s['min'], $dec) }}</td>
                            <td class="p-3 text-right font-mono-data tabular-nums text-ink">{{ number_format($s['max'], $dec) }}</td>
                            <td class="p-3 text-right font-mono-data tabular-nums text-ink-soft">{{ number_format($s['mean'], $dec) }}</td>
                            <td class="p-3 text-right font-mono-data tabular-nums text-ink-soft">{{ number_format($s['std'], $dec) }}</td>
                            <td class="p-3 text-right font-mono-data tabular-nums text-ink-soft">{{ number_format($s['range'], $dec) }}</td>
                            <td class="p-3 text-right font-mono-data tabular-nums font-semibold text-teal-dark">{{ $s['q'] > 0 ? number_format($s['q'], 2) : '—' }}</td>
                            <td class="p-3 text-right font-mono-data tabular-nums font-semibold text-teal-dark">{{ $s['p'] > 0 ? number_format($s['p'], 2) : '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

{{-- Tabel hasil --}}
<div class="bg-paper rounded-xl border border-line overflow-hidden">
    <div class="px-5 py-4 border-b border-line flex items-center justify-between">
        <h2 class="font-display font-bold text-ink">Hasil Peringkat PROMETHEE II</h2>
        <span class="text-xs font-mono-data text-ink-soft">{{ $results->count() }} kecamatan</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-mint border-b border-line text-ink-soft text-xs font-mono-data uppercase tracking-wider">
                    <th class="p-3 text-center w-14">#</th>
                    <th class="p-3">Kecamatan</th>
                    <th class="p-3 text-right">Φ⁺</th>
                    <th class="p-3 text-right">Φ⁻</th>
                    <th class="p-3 text-right">Net Φ</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line text-sm">
                @forelse($results as $r)
                    <tr class="hover:bg-mint/50">
                        <td class="p-3 text-center">
                            @if($r->peringkat === 1)
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-[#C43B27]/15 text-[#C43B27] text-xs font-bold">1</span>
                            @else
                                <span class="font-mono-data text-ink-soft">{{ $r->peringkat }}</span>
                            @endif
                        </td>
                        <td class="p-3 font-semibold text-ink">{{ $r->kecamatan->WADMKC ?? '-' }}</td>
                        <td class="p-3 text-right font-mono-data text-xs text-teal-dark">{{ number_format($r->leaving_flow, 4) }}</td>
                        <td class="p-3 text-right font-mono-data text-xs text-[#C43B27]">{{ number_format($r->entering_flow, 4) }}</td>
                        <td class="p-3 text-right font-mono-data text-xs font-bold {{ $r->net_flow >= 0 ? 'text-[#15803D]' : 'text-[#C43B27]' }}">{{ number_format($r->net_flow, 4) }}</td>
                        <td class="p-3 text-center">
                            <a href="{{ route('kecamatan.show', $r->kecamatan_id) }}" class="text-xs font-semibold text-teal-dark hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-10 text-center text-ink-soft text-sm">
                            Belum ada hasil. Klik <strong>Hitung Ulang PROMETHEE</strong> untuk memulai perhitungan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('.promethee-weight-input');
    const badge = document.getElementById('weightSumBadge');
    const submitBtn = document.getElementById('btnCalculatePromethee');

    function updateSum() {
        let sum = 0;
        inputs.forEach(el => {
            sum += parseFloat(el.value || '0');
        });
        const valid = Math.abs(sum - 1.0) <= 0.001;
        if (badge) {
            badge.textContent = `Total: ${sum.toFixed(2)}`;
            badge.classList.toggle('text-teal-dark', valid);
            badge.classList.toggle('text-[#C43B27]', !valid);
        }
        if (submitBtn) {
            submitBtn.disabled = !valid;
        }
    }

    inputs.forEach(el => el.addEventListener('input', updateSum));
    updateSum();
});
</script>
@endsection

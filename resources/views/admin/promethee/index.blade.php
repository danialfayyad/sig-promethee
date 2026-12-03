@extends('admin.layouts.app')
@section('title', 'PROMETHEE II — Perhitungan Prioritas')

@section('content')
<div class="mb-6 flex items-start justify-between gap-4 flex-wrap">
    <div>
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--teal)]/10 text-[var(--teal)] text-[11px] font-mono-data uppercase tracking-wider mb-3">
            <span class="w-1.5 h-1.5 rounded-full bg-[var(--teal)]"></span>
            PROMETHEE II
        </span>
        <h1 class="text-3xl font-display font-bold text-[var(--ink)] tracking-tight">Perhitungan Prioritas</h1>
        <p class="text-slate-500 mt-1 text-sm max-w-2xl">
            PROMETHEE II menghitung <em>leaving flow</em> (Φ⁺), <em>entering flow</em> (Φ⁻), dan <em>net flow</em> (Φ = Φ⁺ − Φ⁻).
            Net flow tertinggi = prioritas tertinggi peningkatan faskes.
        </p>
    </div>
    <form action="{{ route('admin.promethee.calculate') }}" method="POST" onsubmit="return confirm('Hitung ulang PROMETHEE II untuk seluruh kecamatan? Data peringkat lama akan diganti.')">
        @csrf
        <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[var(--teal)] hover:bg-[var(--teal)]/90 text-white text-sm font-semibold shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182"/></svg>
            Hitung Ulang PROMETHEE
        </button>
    </form>
</div>

@if(session('success'))
    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
@endif

{{-- Ringkasan --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-[var(--line)] p-4">
        <p class="text-xs uppercase tracking-wide text-slate-400 font-mono-data">Total Kecamatan</p>
        <p class="font-mono-data text-2xl font-bold text-[var(--ink)] mt-1">{{ $summary['total_kecamatan'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[var(--line)] p-4">
        <p class="text-xs uppercase tracking-wide text-slate-400 font-mono-data">Sudah Dihitung</p>
        <p class="font-mono-data text-2xl font-bold text-[var(--teal)] mt-1">{{ $summary['calculated'] }}</p>
        <p class="text-xs text-slate-400 mt-1">{{ $summary['is_complete'] ? 'Lengkap' : 'Belum lengkap' }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[var(--line)] p-4">
        <p class="text-xs uppercase tracking-wide text-slate-400 font-mono-data">Prioritas #1</p>
        <p class="font-display text-sm font-semibold text-[var(--ink)] mt-1 truncate">{{ $summary['top']->kecamatan->WADMKC ?? '—' }}</p>
        <p class="font-mono-data text-xs text-slate-500 mt-1">{{ $summary['top'] ? number_format($summary['top']->net_flow, 4) : '—' }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-[var(--line)] p-4">
        <p class="text-xs uppercase tracking-wide text-slate-400 font-mono-data">Update Terakhir</p>
        <p class="text-sm text-[var(--ink)] mt-1">{{ $summary['last_update'] ? \Carbon\Carbon::parse($summary['last_update'])->translatedFormat('d M Y H:i') : 'Belum pernah' }}</p>
    </div>
</div>

{{-- Bobot kriteria --}}
<div class="bg-white rounded-2xl border border-[var(--line)] p-5 mb-6">
    <h2 class="font-display font-semibold text-[var(--ink)] mb-3">Bobot Kriteria (config/promethee.php)</h2>
    <p class="text-xs text-slate-500 mb-4">Ubah bobot di <code class="bg-slate-100 px-1.5 py-0.5 rounded text-xs">.env</code> : PROMETHEE_W_PENDUDUK, PROMETHEE_W_KEPADATAN, PROMETHEE_W_FASKES, PROMETHEE_W_NAKES, PROMETHEE_W_AKSES — total harus 1.0</p>
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        @foreach($weights as $k => $w)
            <div class="rounded-xl bg-slate-50 border border-[var(--line)] px-3 py-3 text-center">
                <p class="text-[11px] font-mono-data uppercase tracking-wide text-slate-500">{{ str_replace('_',' ', $k) }}</p>
                <p class="font-mono-data text-lg font-bold text-[var(--teal)] mt-1">{{ number_format($w, 2) }}</p>
                <p class="text-[11px] text-slate-400 mt-1">{{ $directions[$k] === 'benefit' ? 'benefit ↑' : 'cost ↓' }}</p>
            </div>
        @endforeach
    </div>
    <p class="text-xs text-slate-400 mt-3">
        benefit = semakin besar semakin prioritas · cost = semakin kecil semakin prioritas (faskes/nakes sedikit = butuh peningkatan)
    </p>
</div>

{{-- Tabel hasil --}}
<div class="bg-white rounded-2xl border border-[var(--line)] shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-[var(--line)] flex items-center justify-between">
        <h2 class="font-display font-semibold text-[var(--ink)]">Hasil Peringkat PROMETHEE II</h2>
        <span class="text-xs font-mono-data text-slate-400">{{ $results->count() }} kecamatan</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-[var(--line)] text-slate-500 text-xs font-mono-data uppercase tracking-wider">
                    <th class="p-3 text-center w-14">#</th>
                    <th class="p-3">Kecamatan</th>
                    <th class="p-3 text-right">Φ⁺</th>
                    <th class="p-3 text-right">Φ⁻</th>
                    <th class="p-3 text-right">Net Φ</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--line)] text-sm">
                @forelse($results as $r)
                    <tr class="hover:bg-slate-50/60">
                        <td class="p-3 text-center">
                            @if($r->peringkat === 1)
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">1</span>
                            @else
                                <span class="font-mono-data text-slate-500">{{ $r->peringkat }}</span>
                            @endif
                        </td>
                        <td class="p-3 font-medium text-[var(--ink)]">{{ $r->kecamatan->WADMKC ?? '—' }}</td>
                        <td class="p-3 text-right font-mono-data text-xs text-[var(--teal)]">{{ number_format($r->leaving_flow, 4) }}</td>
                        <td class="p-3 text-right font-mono-data text-xs text-amber-600">{{ number_format($r->entering_flow, 4) }}</td>
                        <td class="p-3 text-right font-mono-data text-xs font-bold {{ $r->net_flow >= 0 ? 'text-emerald-600' : 'text-red-600' }}">{{ number_format($r->net_flow, 4) }}</td>
                        <td class="p-3 text-center">
                            <a href="{{ route('kecamatan.show', $r->kecamatan_id) }}" class="text-xs font-medium text-[var(--teal)] hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-10 text-center text-slate-400 text-sm">
                            Belum ada hasil. Klik <strong>Hitung Ulang PROMETHEE</strong> untuk memulai perhitungan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 rounded-xl bg-slate-50 border border-[var(--line)] px-4 py-3 text-xs text-slate-500">
    <p class="font-medium text-slate-600 mb-1">Catatan untuk sidang:</p>
    <ul class="list-disc list-inside space-y-1">
        <li>Fungsi preferensi saat ini: <strong>Usual (Tipe I)</strong> — P(a,b)=1 jika a lebih baik dari b pada kriteria tersebut.</li>
        <li>Jumlah faskes &amp; nakes dihitung live dari tabel fasilitas_kesehatan, bukan dari kriteria_penilaian.</li>
        <li>Penduduk &amp; kepadatan diambil dari tabel kecamatan.</li>
        <li>Aksesibilitas diambil dari kriteria_penilaian.aksesibilitas (diisi manual/QGIS).</li>
    </ul>
</div>
@endsection

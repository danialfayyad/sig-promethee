@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="mb-6 flex items-center justify-between flex-wrap gap-4">
    <div>
        <p class="text-xs font-mono-data uppercase tracking-wider text-teal-dark font-semibold mb-1">
            Ringkasan Sistem
        </p>
        <h1 class="text-2xl sm:text-3xl font-display font-bold text-ink tracking-tight">
            Dashboard Administrator
        </h1>
        <p class="text-ink-soft mt-1 text-sm">
            Sistem Informasi Geografis PROMETHEE II Kabupaten Probolinggo.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('admin.promethee.index') }}"
           class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-lg border border-line bg-paper text-sm font-semibold text-ink hover:bg-mint transition-colors">
            Kelola PROMETHEE
        </a>
        <form action="{{ route('admin.promethee.calculate') }}" method="POST" onsubmit="return confirm('Hitung ulang PROMETHEE II untuk seluruh kecamatan? Data peringkat akan diperbarui.')">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-teal-dark hover:bg-teal text-white text-sm font-semibold transition-colors">
                Hitung Ulang PROMETHEE
            </button>
        </form>
    </div>
</div>

@if(isset($topPrioritas) && $topPrioritas)
    <div class="mb-6 rounded-xl border border-amber/40 bg-amber/10 px-5 py-4 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs font-mono-data uppercase tracking-wide text-[#92400E] font-semibold">Prioritas Tertinggi Saat Ini</p>
            <p class="font-display font-bold text-ink mt-1">
                {{ $topPrioritas->kecamatan->WADMKC ?? '-' }}
                <span class="font-mono-data text-sm font-normal text-ink-soft">
                    (Net Flow {{ number_format($topPrioritas->net_flow, 4) }})
                </span>
            </p>
            @if(isset($lastUpdate) && $lastUpdate)
                <p class="text-xs text-ink-soft mt-1">
                    Terakhir dihitung: {{ \Carbon\Carbon::parse($lastUpdate)->translatedFormat('d F Y H:i') }} WIB · {{ $isComplete ? 'Seluruh kecamatan lengkap' : 'Sebagian kecamatan belum terhitung' }}
                </p>
            @endif
        </div>
        <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#B45309] text-white text-xs font-semibold">
            Peringkat #{{ $topPrioritas->peringkat }}
        </span>
    </div>
@endif

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-paper rounded-xl border border-line p-5">
        <p class="text-ink-soft text-xs font-medium uppercase tracking-wide">Total Kecamatan</p>
        <p class="text-3xl font-mono-data font-bold text-ink mt-1">{{ $totalKecamatan ?? 0 }}</p>
    </div>

    <div class="bg-paper rounded-xl border border-line p-5">
        <p class="text-ink-soft text-xs font-medium uppercase tracking-wide">Total Faskes</p>
        <p class="text-3xl font-mono-data font-bold text-teal-dark mt-1">{{ $totalFaskes ?? 0 }}</p>
    </div>

    <div class="bg-paper rounded-xl border border-line p-5">
        <p class="text-ink-soft text-xs font-medium uppercase tracking-wide">Data Aksesibilitas</p>
        <p class="text-3xl font-mono-data font-bold text-[#B45309] mt-1">{{ $totalKriteria ?? 0 }}</p>
    </div>

    <div class="bg-paper rounded-xl border border-line p-5">
        <p class="text-ink-soft text-xs font-medium uppercase tracking-wide">Wilayah Terperingkat</p>
        <p class="text-3xl font-mono-data font-bold text-[#C43B27] mt-1">{{ $totalPrioritas ?? 0 }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
    <div class="lg:col-span-2 bg-paper rounded-xl border border-line p-5 sm:p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-display font-bold text-lg text-ink">
                Peta Sebaran Fasilitas Kesehatan
            </h2>
            <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-mint border border-line text-ink-soft text-xs font-mono-data font-medium">
                Leaflet GIS
            </span>
        </div>
        <div id="dashboardMap" class="h-[380px] rounded-lg border border-line bg-mint overflow-hidden"></div>
    </div>

    <div class="bg-paper rounded-xl border border-line p-5 sm:p-6">
        <h2 class="font-display font-bold text-lg text-ink mb-1">
            Kesiapan Data PROMETHEE
        </h2>
        <p class="text-xs text-ink-soft mb-5">
            Pantau kelengkapan data riil sebelum menjalankan perhitungan ulang.
        </p>

        <ul class="space-y-3 text-sm">
            <li class="flex items-center justify-between gap-3 p-3 rounded-lg bg-mint border border-line">
                <div>
                    <p class="font-semibold text-ink">Batas Wilayah (Geom)</p>
                    <p class="text-xs text-ink-soft">{{ $readiness['tanpa_geom'] === 0 ? 'Semua kecamatan punya polygon' : $readiness['tanpa_geom'] . ' kecamatan belum punya geom' }}</p>
                </div>
                <a href="{{ route('admin.kecamatan.index') }}" class="text-xs font-semibold text-teal-dark hover:underline shrink-0">Cek</a>
            </li>

            <li class="flex items-center justify-between gap-3 p-3 rounded-lg bg-mint border border-line">
                <div>
                    <p class="font-semibold text-ink">Data Penduduk</p>
                    <p class="text-xs text-ink-soft">{{ $readiness['tanpa_penduduk'] === 0 ? 'Semua kecamatan terisi' : $readiness['tanpa_penduduk'] . ' kecamatan belum diisi' }}</p>
                </div>
                <a href="{{ route('admin.kecamatan.index') }}" class="text-xs font-semibold text-teal-dark hover:underline shrink-0">Cek</a>
            </li>

            <li class="flex items-center justify-between gap-3 p-3 rounded-lg bg-mint border border-line">
                <div>
                    <p class="font-semibold text-ink">Nilai Aksesibilitas</p>
                    <p class="text-xs text-ink-soft">{{ $readiness['tanpa_akses'] === 0 ? 'Semua kecamatan terisi' : $readiness['tanpa_akses'] . ' kecamatan belum diisi' }}</p>
                </div>
                <a href="{{ route('admin.kriteria.index') }}" class="text-xs font-semibold text-teal-dark hover:underline shrink-0">Isi</a>
            </li>

            <li class="flex items-center justify-between gap-3 p-3 rounded-lg bg-mint border border-line">
                <div>
                    <p class="font-semibold text-ink">Tenaga Medis Faskes</p>
                    <p class="text-xs text-ink-soft">{{ $readiness['faskes_tanpa_nakes'] === 0 ? 'Semua faskes punya data nakes' : $readiness['faskes_tanpa_nakes'] . ' faskes bernilai 0 / kosong' }}</p>
                </div>
                <a href="{{ route('admin.faskes.index') }}" class="text-xs font-semibold text-teal-dark hover:underline shrink-0">Cek</a>
            </li>
        </ul>
    </div>
</div>

@endsection

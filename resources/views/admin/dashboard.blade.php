@extends('admin.layouts.app')

@section('title','Dashboard')

@section('content')

<div class="mb-8 flex items-center justify-between flex-wrap gap-4">
    <div>
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--teal)]/10 text-[var(--teal)] text-[11px] font-mono-data uppercase tracking-wider mb-3">
            <span class="w-1.5 h-1.5 rounded-full bg-[var(--teal)] animate-pulse"></span>
            Ringkasan
        </span>
        <h1 class="text-3xl font-display font-bold text-[var(--ink)] tracking-tight">
            Dashboard Administrator
        </h1>
        <p class="text-slate-500 mt-1.5 text-sm">
            Sistem Informasi Geografis PROMETHEE &middot; Kabupaten Probolinggo
        </p>
    </div>
</div>

<!-- Cards Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    
    <div class="bg-white rounded-2xl border border-[var(--line)] p-5 hover:shadow-xl hover:shadow-slate-200/50 hover:-translate-y-1 transition-all duration-300">
        <div class="w-12 h-12 rounded-xl bg-[var(--teal)]/10 flex items-center justify-center mb-4">
            <svg class="w-6 h-6 text-[var(--teal)]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <circle cx="12" cy="11" r="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <p class="text-slate-400 text-xs font-medium uppercase tracking-wide">Total Kecamatan</p>
        <h2 class="text-3xl font-display font-bold text-[var(--ink)] mt-1">
            {{ $totalKecamatan ?? 0 }}
        </h2>
    </div>

    <div class="bg-white rounded-2xl border border-[var(--line)] p-5 hover:shadow-xl hover:shadow-slate-200/50 hover:-translate-y-1 transition-all duration-300">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center mb-4">
            <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
            </svg>
        </div>
        <p class="text-slate-400 text-xs font-medium uppercase tracking-wide">Total Faskes</p>
        <h2 class="text-3xl font-display font-bold text-[var(--ink)] mt-1">
            {{ $totalFaskes ?? 0 }}
        </h2>
    </div>

    <div class="bg-white rounded-2xl border border-[var(--line)] p-5 hover:shadow-xl hover:shadow-slate-200/50 hover:-translate-y-1 transition-all duration-300">
        <div class="w-12 h-12 rounded-xl bg-[var(--amber)]/10 flex items-center justify-center mb-4">
            <svg class="w-6 h-6 text-[var(--amber)]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7"/>
            </svg>
        </div>
        <p class="text-slate-400 text-xs font-medium uppercase tracking-wide">Total Kriteria</p>
        <h2 class="text-3xl font-display font-bold text-[var(--ink)] mt-1">
            {{ $totalKriteria ?? 0 }}
        </h2>
    </div>

    <div class="bg-white rounded-2xl border border-[var(--line)] p-5 hover:shadow-xl hover:shadow-slate-200/50 hover:-translate-y-1 transition-all duration-300">
        <div class="w-12 h-12 rounded-xl bg-rose-50 flex items-center justify-center mb-4">
            <svg class="w-6 h-6 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
            </svg>
        </div>
        <p class="text-slate-400 text-xs font-medium uppercase tracking-wide">Wilayah Prioritas</p>
        <h2 class="text-3xl font-display font-bold text-[var(--ink)] mt-1">
            {{ $totalPrioritas ?? 0 }}
        </h2>
    </div>

</div>

<!-- Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">

    <!-- Map Section -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-[var(--line)] p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-display font-semibold text-lg text-[var(--ink)]">
                Peta Sebaran Fasilitas Kesehatan
            </h2>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-50 border border-[var(--line)] text-slate-500 text-[11px] font-mono-data font-medium">
                <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></span>
                Peta Aktif
            </span>
        </div>
        <div id="dashboardMap" class="h-[400px] rounded-xl border border-[var(--line)] bg-slate-50 overflow-hidden">
            <!-- Peta dirender di sini -->
        </div>
    </div>

    <!-- Activity Section -->
    <div class="bg-white rounded-2xl border border-[var(--line)] p-6">
        <h2 class="font-display font-semibold text-lg text-[var(--ink)] mb-6">
            Aktivitas Terbaru
        </h2>
        <ul class="space-y-5">
            <li class="flex items-start gap-3">
                <span class="mt-0.5 w-6 h-6 rounded-full bg-[var(--teal)]/10 text-[var(--teal)] flex items-center justify-center flex-shrink-0 text-xs font-bold">✓</span>
                <div>
                    <p class="text-sm font-medium text-[var(--ink)]">Data Kecamatan diperbarui</p>
                    <p class="text-xs text-slate-400 mt-1">2 jam yang lalu</p>
                </div>
            </li>
            <li class="flex items-start gap-3">
                <span class="mt-0.5 w-6 h-6 rounded-full bg-[var(--teal)]/10 text-[var(--teal)] flex items-center justify-center flex-shrink-0 text-xs font-bold">✓</span>
                <div>
                    <p class="text-sm font-medium text-[var(--ink)]">Data Faskes ditambahkan</p>
                    <p class="text-xs text-slate-400 mt-1">Kemarin, 14:30</p>
                </div>
            </li>
            <li class="flex items-start gap-3">
                <span class="mt-0.5 w-6 h-6 rounded-full bg-[var(--teal)]/10 text-[var(--teal)] flex items-center justify-center flex-shrink-0 text-xs font-bold">✓</span>
                <div>
                    <p class="text-sm font-medium text-[var(--ink)]">Perhitungan PROMETHEE selesai</p>
                    <p class="text-xs text-slate-400 mt-1">Kemarin, 10:15</p>
                </div>
            </li>
        </ul>
    </div>

</div>

@endsection
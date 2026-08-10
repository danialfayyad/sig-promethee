@extends('admin.layouts.app')

@section('title', 'Isi Kriteria Penilaian')

@section('content')

<div class="mb-6">
    <h1 class="text-3xl font-display font-bold text-[var(--ink)] tracking-tight">
        Kriteria Penilaian — {{ $kecamatan->WADMKC }}
    </h1>
    <p class="text-slate-500 mt-1 text-sm">
        Empat kriteria di bawah bersifat otomatis. Hanya aksesibilitas yang perlu diisi manual.
    </p>
</div>

<div class="bg-white rounded-2xl border border-[var(--line)] shadow-sm p-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-slate-50 rounded-xl p-3">
            <p class="text-xs text-slate-400 mb-1">Jumlah Penduduk (jiwa)</p>
            <p class="font-mono-data text-sm text-[var(--ink)]">{{ $kecamatan->jumlah_penduduk ?? '-' }}</p>
        </div>
        <div class="bg-slate-50 rounded-xl p-3">
            <p class="text-xs text-slate-400 mb-1">Kepadatan Penduduk (jiwa/km²)</p>
            <p class="font-mono-data text-sm text-[var(--ink)]">{{ $kecamatan->kepadatan_penduduk ?? '-' }}</p>
        </div>
        <div class="bg-slate-50 rounded-xl p-3">
            <p class="text-xs text-slate-400 mb-1">Jumlah Fasilitas Kesehatan</p>
            <p class="font-mono-data text-sm text-[var(--ink)]">{{ $jumlahFaskes }}</p>
        </div>
        <div class="bg-slate-50 rounded-xl p-3">
            <p class="text-xs text-slate-400 mb-1">Jumlah Tenaga Medis</p>
            <p class="font-mono-data text-sm text-[var(--ink)]">{{ $jumlahTenagaMedis ?? 0 }}</p>
        </div>
    </div>

    <form action="{{ route('admin.kriteria.update', $kecamatan->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1.5">Aksesibilitas Wilayah</label>
            <input type="number" step="0.01" name="aksesibilitas"
                value="{{ old('aksesibilitas', $kriteria->aksesibilitas ?? '') }}"
                class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm font-mono-data focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
            <p class="text-xs text-slate-400 mt-1">Diisi berdasarkan hasil pengolahan data spasial (QGIS).</p>
        </div>

        <div class="pt-4 border-t border-[var(--line)] flex justify-end gap-3">
            <a href="{{ route('admin.kriteria.index') }}"
                class="px-5 py-2.5 border border-[var(--line)] text-slate-500 rounded-xl text-sm font-medium hover:bg-slate-50 transition-colors">
                Batal
            </a>
            <button type="submit"
                class="px-6 py-2.5 bg-[var(--teal)] hover:bg-[var(--teal)]/90 text-white rounded-xl text-sm font-medium shadow-sm transition-colors">
                Simpan Kriteria
            </button>
        </div>
    </form>
</div>

@endsection
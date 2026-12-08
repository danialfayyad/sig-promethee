@extends('admin.layouts.app')

@section('title', 'Isi Kriteria Penilaian')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.kriteria.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-teal-dark hover:underline mb-3">
        Kembali ke Daftar Kriteria
    </a>
    <h1 class="text-2xl sm:text-3xl font-display font-bold text-ink tracking-tight">
        Kriteria Penilaian: {{ $kecamatan->WADMKC }}
    </h1>
    <p class="text-ink-soft mt-1 text-sm">
        Empat kriteria di bawah dihitung otomatis dari data kecamatan dan faskes. Hanya nilai aksesibilitas yang perlu diisi manual.
    </p>
</div>

<div class="bg-paper rounded-xl border border-line p-5 sm:p-6 max-w-2xl">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
        <div class="bg-mint border border-line rounded-lg p-3.5">
            <p class="text-xs text-ink-soft mb-1">Jumlah Penduduk (jiwa)</p>
            <p class="font-mono-data text-base font-bold text-ink">{{ $kecamatan->jumlah_penduduk ?? '-' }}</p>
        </div>
        <div class="bg-mint border border-line rounded-lg p-3.5">
            <p class="text-xs text-ink-soft mb-1">Kepadatan Penduduk (jiwa/km²)</p>
            <p class="font-mono-data text-base font-bold text-ink">{{ $kecamatan->kepadatan_penduduk ?? '-' }}</p>
        </div>
        <div class="bg-mint border border-line rounded-lg p-3.5">
            <p class="text-xs text-ink-soft mb-1">Jumlah Fasilitas Kesehatan</p>
            <p class="font-mono-data text-base font-bold text-ink">{{ $jumlahFaskes }}</p>
        </div>
        <div class="bg-mint border border-line rounded-lg p-3.5">
            <p class="text-xs text-ink-soft mb-1">Jumlah Tenaga Medis</p>
            <p class="font-mono-data text-base font-bold text-ink">{{ $jumlahTenagaMedis ?? 0 }}</p>
        </div>
    </div>

    <form action="{{ route('admin.kriteria.update', $kecamatan->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="aksesibilitas" class="block text-xs font-mono-data uppercase tracking-wide text-ink-soft font-semibold mb-1.5">
                Aksesibilitas Wilayah (km)
            </label>
            <input id="aksesibilitas"
                   type="number"
                   step="0.01"
                   min="0"
                   name="aksesibilitas"
                   value="{{ old('aksesibilitas', $kriteria->aksesibilitas ?? '') }}"
                   class="w-full min-h-[44px] bg-paper border border-line rounded-lg px-3.5 py-2 text-sm font-mono-data text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
            @error('aksesibilitas')
                <p class="text-xs text-[#C43B27] font-medium mt-1">{{ $message }}</p>
            @enderror
            <p class="text-xs text-ink-soft mt-1.5">Diisi berdasarkan rata-rata jarak tempuh ke puskesmas atau hasil pengolahan QGIS.</p>
        </div>

        <div class="pt-4 border-t border-line flex justify-end gap-3">
            <a href="{{ route('admin.kriteria.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 border border-line text-ink-soft rounded-lg text-sm font-semibold hover:bg-mint transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center justify-center min-h-[44px] px-6 py-2 bg-teal-dark hover:bg-teal text-white rounded-lg text-sm font-semibold transition-colors">
                Simpan Kriteria
            </button>
        </div>
    </form>
</div>

@endsection

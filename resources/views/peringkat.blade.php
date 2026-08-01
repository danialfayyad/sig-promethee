@extends('layouts.app-public')

@section('title', 'Peringkat Seluruh Kecamatan - Kabupaten Probolinggo')

@section('content')

    {{-- HEADER --}}
    <section class="relative py-14">
        <div class="max-w-7xl mx-auto px-6">

            <a href="{{ route('home') }}#map-section" class="reveal is-visible inline-flex items-center gap-1.5 text-sm font-medium text-ink/50 hover:text-teal-dark transition-colors mb-5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Peta Utama
            </a>

            <div class="reveal is-visible flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span class="chip mb-4"><span class="chip-dot"></span>Peringkat Lengkap</span>
                    <h1 class="font-display text-4xl md:text-5xl font-extrabold text-ink mt-4">
                        Peringkat Seluruh Kecamatan
                    </h1>
                    <p class="text-ink-soft mt-3 max-w-2xl">
                        Halaman ini menyajikan seluruh kecamatan dalam bentuk tabel yang diurutkan
                        berdasarkan nilai <span class="font-semibold text-ink">net flow (Φ)</span> dari
                        prioritas tertinggi hingga terendah, sehingga Anda dapat melihat peringkat
                        lengkap kecamatan tanpa perlu memilihnya satu per satu pada peta.
                    </p>
                </div>

                <div class="glass rounded-2xl px-6 py-4 text-center shrink-0">
                    <p class="text-xs uppercase tracking-wide text-ink/40 font-mono-data">Total Kecamatan</p>
                    <p class="font-mono-data text-4xl font-bold text-teal-dark mt-1">{{ $kecamatans->count() }}</p>
                    <p class="text-xs text-ink/45 mt-1">wilayah dianalisis</p>
                </div>
            </div>
        </div>
    </section>

    {{-- TABEL PERINGKAT --}}
    <section class="relative pb-16">
        <div class="max-w-7xl mx-auto px-6">

            <h2 class="reveal font-display text-xl font-bold text-ink mb-2 flex items-center gap-2">
                <span class="text-coral">Φ</span> Tabel Peringkat PROMETHEE II
            </h2>
            <p class="reveal text-sm text-ink/50 mb-6 max-w-2xl">
                Diurutkan berdasarkan net flow (Φ⁺ − Φ⁻) dari nilai tertinggi (prioritas utama)
                ke nilai terendah (prioritas akhir).
            </p>

            <div class="reveal glass panel-card rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-ink/10 bg-ink/[0.03] text-left">
                                <th class="px-4 py-3 font-mono-data text-xs uppercase tracking-wide text-ink/45 whitespace-nowrap">#</th>
                                <th class="px-4 py-3 font-mono-data text-xs uppercase tracking-wide text-ink/45">Kecamatan</th>
                                <th class="px-4 py-3 font-mono-data text-xs uppercase tracking-wide text-ink/45 text-right whitespace-nowrap">Penduduk</th>
                                <th class="px-4 py-3 font-mono-data text-xs uppercase tracking-wide text-ink/45 text-right whitespace-nowrap">Kepadatan</th>
                                <th class="px-4 py-3 font-mono-data text-xs uppercase tracking-wide text-ink/45 text-right whitespace-nowrap">Faskes</th>
                                <th class="px-4 py-3 font-mono-data text-xs uppercase tracking-wide text-ink/45 text-right whitespace-nowrap">Nakes</th>
                                <th class="px-4 py-3 font-mono-data text-xs uppercase tracking-wide text-ink/45 text-right whitespace-nowrap">Akses (km)</th>
                                <th class="px-4 py-3 font-mono-data text-xs uppercase tracking-wide text-ink/45 text-right whitespace-nowrap">Φ⁺</th>
                                <th class="px-4 py-3 font-mono-data text-xs uppercase tracking-wide text-ink/45 text-right whitespace-nowrap">Φ⁻</th>
                                <th class="px-4 py-3 font-mono-data text-xs uppercase tracking-wide text-ink/45 text-right whitespace-nowrap">Net Flow (Φ)</th>
                                <th class="px-4 py-3 font-mono-data text-xs uppercase tracking-wide text-ink/45 text-right whitespace-nowrap">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kecamatans as $index => $item)
                                <tr class="border-b border-ink/5 last:border-b-0 hover:bg-teal/5 transition-colors">
                                    <td class="px-4 py-3 font-mono-data font-semibold whitespace-nowrap">
                                        @if($index === 0)
                                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-coral/10 text-coral">1</span>
                                        @else
                                            {{ $index + 1 }}
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 font-medium text-ink whitespace-nowrap">
                                        {{ $item->nama_kecamatan }}
                                    </td>
                                    <td class="px-4 py-3 font-mono-data text-right text-ink-soft whitespace-nowrap">
                                        {{ isset($item->jumlah_penduduk) ? number_format($item->jumlah_penduduk, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 font-mono-data text-right text-ink-soft whitespace-nowrap">
                                        {{ isset($item->kepadatan_penduduk) ? number_format($item->kepadatan_penduduk, 1, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 font-mono-data text-right text-ink-soft whitespace-nowrap">
                                        {{ $item->jumlah_faskes ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 font-mono-data text-right text-ink-soft whitespace-nowrap">
                                        {{ $item->jumlah_tenaga_medis ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 font-mono-data text-right text-ink-soft whitespace-nowrap">
                                        {{ isset($item->aksesibilitas) ? number_format($item->aksesibilitas, 2, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 font-mono-data text-right text-teal-dark whitespace-nowrap">
                                        {{ isset($item->leaving_flow) ? number_format($item->leaving_flow, 4) : '-' }}
                                    </td>
                                    <td class="px-4 py-3 font-mono-data text-right text-coral whitespace-nowrap">
                                        {{ isset($item->entering_flow) ? number_format($item->entering_flow, 4) : '-' }}
                                    </td>
                                    <td class="px-4 py-3 font-mono-data text-right font-bold whitespace-nowrap {{ isset($item->net_flow) && $item->net_flow >= 0 ? 'text-leaf' : 'text-coral' }}">
                                        {{ isset($item->net_flow) ? number_format($item->net_flow, 4) : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('kecamatan.show', $item->id) }}" class="inline-flex items-center gap-1 text-xs font-medium text-teal-dark hover:underline">
                                            Lihat
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="px-4 py-10 text-center text-ink/40 text-sm">
                                        Belum ada data hasil perhitungan PROMETHEE untuk ditampilkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>

@endsection
@extends('layouts.app-public')

@section('title', 'Peringkat Kecamatan Kabupaten Probolinggo')

@section('content')

    <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-8 pb-6">
        <a href="{{ route('home') }}#map-section"
           class="inline-flex items-center gap-1.5 text-sm font-semibold text-teal-dark hover:underline mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Peta Utama
        </a>

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-wider text-teal-dark font-semibold mb-2">
                    Kabupaten Probolinggo
                </p>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-ink">
                    Peringkat Prioritas Kecamatan
                </h1>
                <p class="text-ink-soft mt-2 max-w-2xl text-sm sm:text-base">
                    Daftar seluruh kecamatan yang diurutkan dari wilayah yang paling membutuhkan peningkatan fasilitas kesehatan hingga yang layanannya sudah lebih memadai.
                </p>
            </div>

            <div class="surface-card rounded-xl px-5 py-3.5 text-center shrink-0">
                <p class="text-xs text-ink-soft font-medium">Total Wilayah</p>
                <p class="font-mono-data text-3xl font-bold text-teal-dark mt-0.5">{{ $kecamatans->count() }}</p>
                <p class="text-xs text-ink-soft">kecamatan</p>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-14">
        {{-- Pencarian Cepat --}}
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="relative w-full sm:max-w-sm">
                <label for="filterRanking" class="sr-only">Cari nama kecamatan</label>
                <input
                    type="text"
                    id="filterRanking"
                    placeholder="Cari nama kecamatan..."
                    class="w-full min-h-[44px] bg-paper border border-line rounded-lg pl-10 pr-4 py-2 text-sm text-ink placeholder:text-ink-soft/70 focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-ink-soft">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
                    </svg>
                </div>
            </div>
            <p id="rankingFilterInfo" class="text-xs text-ink-soft">
                Menampilkan {{ $kecamatans->count() }} kecamatan
            </p>
        </div>

        {{-- Tampilan Kartu untuk Mobile (< md) --}}
        <div class="space-y-3 md:hidden" id="rankingMobileList">
            @forelse($kecamatans as $index => $item)
                @php
                    $statusLabel = !isset($item->net_flow)
                        ? 'Belum Dinilai'
                        : ($item->net_flow > 0 ? 'Perlu Peningkatan' : 'Cukup Terlayani');
                    $statusClass = !isset($item->net_flow)
                        ? 'text-ink-soft'
                        : ($item->net_flow > 0 ? 'text-[#C43B27]' : 'text-[#15803D]');
                @endphp
                <article class="surface-card rounded-xl p-4 ranking-item" data-name="{{ strtolower($item->nama_kecamatan) }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full font-mono-data text-xs font-bold shrink-0 {{ $index === 0 ? 'bg-[#C43B27]/15 text-[#C43B27]' : 'bg-mint text-ink' }}">
                                {{ $index + 1 }}
                            </span>
                            <div class="min-w-0">
                                <h2 class="font-display font-bold text-ink truncate">{{ $item->nama_kecamatan }}</h2>
                                <p class="text-xs font-semibold {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('kecamatan.show', $item->id) }}"
                           class="inline-flex items-center justify-center min-h-[40px] px-3 py-1.5 rounded-lg bg-teal-dark text-white text-xs font-semibold shrink-0">
                            Detail
                        </a>
                    </div>

                    <dl class="grid grid-cols-3 gap-2 mt-3 pt-3 border-t border-line text-xs">
                        <div>
                            <dt class="text-ink-soft">Faskes</dt>
                            <dd class="font-mono-data font-semibold text-ink">{{ $item->jumlah_faskes ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-ink-soft">Tenaga Medis</dt>
                            <dd class="font-mono-data font-semibold text-ink">{{ $item->jumlah_tenaga_medis ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-ink-soft">Jarak Puskesmas</dt>
                            <dd class="font-mono-data font-semibold text-ink">{{ isset($item->aksesibilitas) ? number_format($item->aksesibilitas, 2, ',', '.') . ' km' : '-' }}</dd>
                        </div>
                    </dl>
                </article>
            @empty
                <div class="surface-card rounded-xl p-8 text-center text-ink-soft text-sm">
                    Belum ada data peringkat kecamatan untuk ditampilkan.
                </div>
            @endforelse
        </div>

        {{-- Tampilan Tabel untuk Desktop (>= md) --}}
        <div class="hidden md:block surface-card rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-line bg-mint text-left">
                            <th class="px-4 py-3 text-xs font-semibold text-ink-soft whitespace-nowrap">Peringkat</th>
                            <th class="px-4 py-3 text-xs font-semibold text-ink-soft">Kecamatan</th>
                            <th class="px-4 py-3 text-xs font-semibold text-ink-soft text-right whitespace-nowrap">Penduduk (jiwa)</th>
                            <th class="px-4 py-3 text-xs font-semibold text-ink-soft text-right whitespace-nowrap">Kepadatan (/km²)</th>
                            <th class="px-4 py-3 text-xs font-semibold text-ink-soft text-right whitespace-nowrap">Jumlah Faskes</th>
                            <th class="px-4 py-3 text-xs font-semibold text-ink-soft text-right whitespace-nowrap">Tenaga Medis</th>
                            <th class="px-4 py-3 text-xs font-semibold text-ink-soft text-right whitespace-nowrap">Jarak ke Puskesmas</th>
                            <th class="px-4 py-3 text-xs font-semibold text-ink-soft text-center whitespace-nowrap">Status Layanan</th>
                            <th class="px-4 py-3 text-xs font-semibold text-ink-soft text-right whitespace-nowrap">Detail</th>
                        </tr>
                    </thead>
                    <tbody id="rankingTableBody">
                        @forelse($kecamatans as $index => $item)
                            @php
                                $statusLabel = !isset($item->net_flow)
                                    ? 'Belum Dinilai'
                                    : ($item->net_flow > 0 ? 'Perlu Peningkatan' : 'Cukup Terlayani');
                                $badgeClass = !isset($item->net_flow)
                                    ? 'bg-mint text-ink-soft'
                                    : ($item->net_flow > 0 ? 'bg-red-50 text-[#C43B27]' : 'bg-emerald-50 text-[#15803D]');
                            @endphp
                            <tr class="border-b border-line last:border-b-0 hover:bg-mint/50 transition-colors ranking-item" data-name="{{ strtolower($item->nama_kecamatan) }}">
                                <td class="px-4 py-3 font-mono-data font-semibold whitespace-nowrap">
                                    @if($index === 0)
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-[#C43B27]/15 text-[#C43B27]">1</span>
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-semibold text-ink whitespace-nowrap">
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
                                    {{ isset($item->aksesibilitas) ? number_format($item->aksesibilitas, 2, ',', '.') . ' km' : '-' }}
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('kecamatan.show', $item->id) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-teal-dark hover:underline">
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-10 text-center text-ink-soft text-sm">
                                    Belum ada data peringkat kecamatan untuk ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div id="rankingEmptyFilter" class="hidden surface-card rounded-xl p-8 text-center text-ink-soft text-sm mt-3">
            Tidak ada kecamatan yang cocok dengan kata kunci pencarian.
        </div>
    </section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('filterRanking');
    const info = document.getElementById('rankingFilterInfo');
    const emptyBox = document.getElementById('rankingEmptyFilter');
    if (!input) return;

    input.addEventListener('input', function () {
        const q = input.value.trim().toLowerCase();
        const rows = document.querySelectorAll('#rankingTableBody .ranking-item');
        const cards = document.querySelectorAll('#rankingMobileList .ranking-item');

        let visibleCount = 0;
        rows.forEach(function (el) {
            const match = !q || (el.dataset.name || '').includes(q);
            el.classList.toggle('hidden', !match);
            if (match) visibleCount++;
        });
        cards.forEach(function (el) {
            const match = !q || (el.dataset.name || '').includes(q);
            el.classList.toggle('hidden', !match);
        });

        if (info) {
            info.textContent = 'Menampilkan ' + visibleCount + ' kecamatan';
        }
        if (emptyBox) {
            emptyBox.classList.toggle('hidden', visibleCount > 0 || rows.length === 0);
        }
    });
});
</script>
@endpush

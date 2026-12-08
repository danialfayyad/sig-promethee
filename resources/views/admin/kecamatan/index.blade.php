@extends('admin.layouts.app')

@section('title', 'Data Kecamatan Kabupaten Probolinggo')

@section('content')

<div class="flex justify-between items-center mb-6 flex-wrap gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-display font-bold text-ink tracking-tight">
            Data Wilayah Kecamatan
        </h1>
        <p class="text-ink-soft mt-1 text-sm">
            Daftar seluruh wilayah administrasi kecamatan beserta data penduduk dan geometri spasial.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <button type="button" onclick="toggleModal('importKecamatanModal')"
                class="inline-flex items-center gap-2 min-h-[44px] bg-teal-dark hover:bg-teal text-white px-5 py-2 rounded-lg text-sm font-semibold transition-colors">
            Import CSV Penduduk
        </button>
    </div>
</div>

<form method="GET" class="mb-6">
    <div class="relative max-w-md">
        <label for="searchKecamatanAdmin" class="sr-only">Cari nama kecamatan</label>
        <input id="searchKecamatanAdmin" type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama kecamatan..."
               class="w-full min-h-[44px] bg-paper border border-line rounded-lg pl-10 pr-4 py-2 text-sm text-ink placeholder:text-ink-soft/70 focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-ink-soft">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div>
</form>

<div class="bg-paper rounded-xl border border-line overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-mint border-b border-line text-ink-soft text-xs font-mono-data uppercase tracking-wider">
                    <th class="p-3.5 w-14 text-center">No</th>
                    <th class="p-3.5">Nama Kecamatan (WADMKC)</th>
                    <th class="p-3.5 text-right">Penduduk</th>
                    <th class="p-3.5 text-right">Kepadatan</th>
                    <th class="p-3.5 text-center">Status Spasial (Geom)</th>
                    <th class="p-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line text-sm text-ink">
                @forelse($kecamatans as $item)
                    <tr class="hover:bg-mint/40 transition-colors">
                        <td class="p-3.5 text-center font-mono-data text-ink-soft">
                            {{ $loop->iteration + ($kecamatans->currentPage() - 1) * $kecamatans->perPage() }}
                        </td>
                        <td class="p-3.5 font-semibold text-ink">{{ $item->WADMKC ?? '-' }}</td>
                        <td class="p-3.5 text-right font-mono-data text-xs">{{ $item->jumlah_penduduk ?? '-' }}</td>
                        <td class="p-3.5 text-right font-mono-data text-xs">{{ $item->kepadatan_penduduk ?? '-' }}</td>
                        <td class="p-3.5 text-center">
                            @if($item->geom)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-[#15803D] text-xs font-semibold">
                                    Tersedia
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-amber-50 text-[#92400E] text-xs font-semibold">
                                    Kosong
                                </span>
                            @endif
                        </td>
                        <td class="p-3.5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                        onclick="openDetailKecamatanModal({{ $item->id }}, '{{ addslashes($item->WADMKC) }}')"
                                        class="inline-flex items-center justify-center min-h-[36px] px-3 py-1.5 bg-mint hover:bg-teal-dark hover:text-white text-teal-dark border border-line rounded-lg text-xs font-semibold transition-colors">
                                    Detail
                                </button>

                                <button type="button"
                                        onclick="openEditKecamatanModal({{ $item->id }}, '{{ addslashes($item->WADMKC) }}', '{{ addslashes($item->NAMOBJ) }}', {{ $item->jumlah_penduduk ?? 'null' }}, {{ $item->kepadatan_penduduk ?? 'null' }})"
                                        class="inline-flex items-center justify-center min-h-[36px] px-3 py-1.5 bg-paper hover:bg-teal-dark hover:text-white text-ink border border-line rounded-lg text-xs font-semibold transition-colors">
                                    Edit
                                </button>

                                <button type="button"
                                        onclick="openDeleteKecamatanModal({{ $item->id }}, '{{ addslashes($item->WADMKC) }}')"
                                        class="inline-flex items-center justify-center min-h-[36px] px-3 py-1.5 bg-red-50 hover:bg-red-700 hover:text-white text-[#C43B27] rounded-lg text-xs font-semibold transition-colors">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-ink-soft">
                            Tidak ada data kecamatan ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($kecamatans) && method_exists($kecamatans, 'hasPages') && $kecamatans->hasPages())
        <div class="p-4 border-t border-line bg-mint/40">
            {{ $kecamatans->links() }}
        </div>
    @endif
</div>

{{-- Modal Import CSV Penduduk Kecamatan --}}
<div id="importKecamatanModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="import-kecamatan-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div onclick="toggleModal('importKecamatanModal')" class="fixed inset-0 bg-ink/40 backdrop-blur-sm" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-paper rounded-xl text-left border border-line shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full overflow-hidden">
            <div class="p-5 border-b border-line flex justify-between items-center bg-mint">
                <div>
                    <h2 class="text-lg font-display font-bold text-ink" id="import-kecamatan-title">
                        Import Data Penduduk Kecamatan
                    </h2>
                    <p class="text-xs text-ink-soft mt-0.5">Perbarui jumlah penduduk dan kepadatan secara massal via CSV.</p>
                </div>
                <button type="button" onclick="toggleModal('importKecamatanModal')" aria-label="Tutup modal import penduduk"
                        class="text-ink-soft hover:text-ink p-2 rounded-lg hover:bg-paper transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('admin.kecamatan.import') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
                @csrf

                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <label for="csv_file_kecamatan" class="block text-xs font-semibold text-ink-soft">File CSV Penduduk</label>
                        <a href="{{ route('admin.kecamatan.template') }}" class="text-xs font-semibold text-teal-dark hover:underline">
                            Download Template CSV
                        </a>
                    </div>
                    <input id="csv_file_kecamatan" type="file" name="csv_file" accept=".csv,.txt" required
                           class="block w-full text-xs text-ink-soft file:mr-3 file:py-2 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-teal-dark file:text-white border border-line bg-paper rounded-lg p-1.5">
                    <p class="text-[11px] text-ink-soft mt-1.5">
                        Kolom: <code>wadmkc, jumlah_penduduk, kepadatan_penduduk</code>.
                    </p>
                </div>

                <div class="pt-4 border-t border-line flex justify-end gap-3">
                    <button type="button" onclick="toggleModal('importKecamatanModal')"
                            class="min-h-[40px] px-4 py-2 border border-line text-ink-soft rounded-lg text-sm font-semibold hover:bg-mint transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="min-h-[40px] px-5 py-2 bg-teal-dark hover:bg-teal text-white rounded-lg text-sm font-semibold transition-colors">
                        Upload &amp; Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit Kecamatan --}}
<div id="editKecamatanModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div onclick="toggleModal('editKecamatanModal')" class="fixed inset-0 bg-ink/40 backdrop-blur-sm" aria-hidden="true"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-paper rounded-xl text-left border border-line shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full overflow-hidden">
            <div class="p-5 border-b border-line flex justify-between items-center bg-mint">
                <div>
                    <h2 class="text-lg font-display font-bold text-ink" id="modal-title">
                        Edit Data Kecamatan
                    </h2>
                    <p class="text-xs text-ink-soft mt-0.5">Perbarui nama atau data penduduk kecamatan.</p>
                </div>
                <button type="button" onclick="toggleModal('editKecamatanModal')" aria-label="Tutup modal edit kecamatan"
                        class="text-ink-soft hover:text-ink p-2 rounded-lg hover:bg-paper transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form id="editKecamatanForm" method="POST" class="p-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_WADMKC" class="block text-xs font-semibold text-ink-soft mb-1.5">Nama Administrasi Kecamatan (WADMKC)</label>
                    <input type="text" id="edit_WADMKC" name="WADMKC" required
                           class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-sm text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="edit_jumlah_penduduk" class="block text-xs font-semibold text-ink-soft mb-1.5">Jumlah Penduduk (jiwa)</label>
                        <input type="number" id="edit_jumlah_penduduk" name="jumlah_penduduk" min="0"
                               class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-sm font-mono-data text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                    </div>

                    <div>
                        <label for="edit_kepadatan_penduduk" class="block text-xs font-semibold text-ink-soft mb-1.5">Kepadatan (jiwa/km²)</label>
                        <input type="number" step="0.01" id="edit_kepadatan_penduduk" name="kepadatan_penduduk" min="0"
                               class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-sm font-mono-data text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                    </div>
                </div>

                <div class="pt-4 border-t border-line flex justify-end gap-3">
                    <button type="button" onclick="toggleModal('editKecamatanModal')"
                            class="min-h-[40px] px-4 py-2 border border-line text-ink-soft rounded-lg text-sm font-semibold hover:bg-mint transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="min-h-[40px] px-5 py-2 bg-teal-dark hover:bg-teal text-white rounded-lg text-sm font-semibold transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Kecamatan --}}
<div id="deleteKecamatanModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="delete-modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div onclick="toggleModal('deleteKecamatanModal')" class="fixed inset-0 bg-ink/40 backdrop-blur-sm" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-paper rounded-xl text-left border border-line shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full overflow-hidden">
            <div class="p-6">
                <h2 class="text-lg font-display font-bold text-ink" id="delete-modal-title">
                    Hapus data kecamatan?
                </h2>
                <p class="text-sm text-ink-soft mt-2">
                    Kamu akan menghapus <strong id="delete_kecamatan_nama" class="text-ink"></strong> beserta seluruh data fasilitas kesehatan, kriteria penilaian, dan hasil PROMETHEE yang terkait. Tindakan ini tidak bisa dibatalkan.
                </p>
            </div>

            <div class="px-6 pb-6 flex justify-end gap-3">
                <button type="button" onclick="toggleModal('deleteKecamatanModal')"
                        class="min-h-[40px] px-4 py-2 border border-line text-ink-soft rounded-lg text-sm font-semibold hover:bg-mint transition-colors">
                    Batal
                </button>
                <form id="deleteKecamatanForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="min-h-[40px] px-5 py-2 bg-[#C43B27] hover:bg-red-800 text-white rounded-lg text-sm font-semibold transition-colors">
                        Ya, Hapus Data
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal Detail Kecamatan --}}
<div id="detailKecamatanModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="detail-modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div onclick="toggleModal('detailKecamatanModal')" class="fixed inset-0 bg-ink/40 backdrop-blur-sm" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        @php $weights = config('promethee.weights'); @endphp
        <div class="inline-block align-bottom bg-paper rounded-xl text-left border border-line shadow-2xl sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full overflow-hidden">
            <div class="p-5 border-b border-line flex justify-between items-center bg-mint">
                <div>
                    <h2 class="text-lg font-display font-bold text-ink" id="detail-modal-title">
                        Detail Kecamatan: <span id="detail_nama_kecamatan"></span>
                    </h2>
                    <p class="text-xs text-ink-soft mt-0.5">Nilai kriteria dan hasil perhitungan PROMETHEE II.</p>
                </div>
                <button type="button" onclick="toggleModal('detailKecamatanModal')" aria-label="Tutup modal detail kecamatan"
                        class="text-ink-soft hover:text-ink p-2 rounded-lg hover:bg-paper transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-5 max-h-[calc(100vh-200px)] overflow-y-auto">
                <div id="detail_loading" class="text-center text-ink-soft text-sm py-10">
                    Memuat data...
                </div>

                <div id="detail_content" class="hidden space-y-6">
                    <div>
                        <p class="text-xs font-semibold text-ink-soft uppercase tracking-wide mb-3">Nilai Kriteria Penilaian</p>
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                            <div class="bg-mint border border-line rounded-lg p-3">
                                <p class="text-xs text-ink-soft mb-1">Jumlah Penduduk</p>
                                <p class="font-mono-data text-base font-bold text-teal-dark" id="detail_jumlah_penduduk">-</p>
                                <p class="text-[11px] text-ink-soft mt-0.5">jiwa · {{ number_format($weights['jumlah_penduduk'] ?? 0.20, 2) }}</p>
                            </div>
                            <div class="bg-mint border border-line rounded-lg p-3">
                                <p class="text-xs text-ink-soft mb-1">Kepadatan</p>
                                <p class="font-mono-data text-base font-bold text-teal-dark" id="detail_kepadatan_penduduk">-</p>
                                <p class="text-[11px] text-ink-soft mt-0.5">jiwa/km² · {{ number_format($weights['kepadatan_penduduk'] ?? 0.15, 2) }}</p>
                            </div>
                            <div class="bg-mint border border-line rounded-lg p-3">
                                <p class="text-xs text-ink-soft mb-1">Jumlah Faskes</p>
                                <p class="font-mono-data text-base font-bold text-[#B45309]" id="detail_jumlah_faskes">-</p>
                                <p class="text-[11px] text-ink-soft mt-0.5">unit · {{ number_format($weights['jumlah_faskes'] ?? 0.25, 2) }}</p>
                            </div>
                            <div class="bg-mint border border-line rounded-lg p-3">
                                <p class="text-xs text-ink-soft mb-1">Tenaga Medis</p>
                                <p class="font-mono-data text-base font-bold text-[#15803D]" id="detail_jumlah_tenaga_medis">-</p>
                                <p class="text-[11px] text-ink-soft mt-0.5">orang · {{ number_format($weights['jumlah_tenaga_medis'] ?? 0.20, 2) }}</p>
                            </div>
                            <div class="bg-mint border border-line rounded-lg p-3 col-span-2 sm:col-span-1">
                                <p class="text-xs text-ink-soft mb-1">Aksesibilitas</p>
                                <p class="font-mono-data text-base font-bold text-ink" id="detail_aksesibilitas">-</p>
                                <p class="text-[11px] text-ink-soft mt-0.5">km · {{ number_format($weights['aksesibilitas'] ?? 0.20, 2) }}</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-xs font-semibold text-ink-soft uppercase tracking-wide">Hasil Perhitungan PROMETHEE II</p>
                            <span id="detail_rank_badge" class="hidden text-xs font-mono-data bg-teal-light/60 text-teal-dark font-semibold px-2.5 py-1 rounded-full"></span>
                        </div>
                        <div class="grid grid-cols-3 gap-3">
                            <div class="bg-mint border border-line rounded-lg p-4 text-center">
                                <p class="text-[11px] uppercase tracking-wide text-ink-soft font-mono-data mb-1">Leaving Flow (Φ⁺)</p>
                                <p class="font-mono-data text-xl font-bold text-teal-dark" id="detail_leaving_flow">-</p>
                            </div>
                            <div class="bg-mint border border-line rounded-lg p-4 text-center">
                                <p class="text-[11px] uppercase tracking-wide text-ink-soft font-mono-data mb-1">Entering Flow (Φ⁻)</p>
                                <p class="font-mono-data text-xl font-bold text-[#C43B27]" id="detail_entering_flow">-</p>
                            </div>
                            <div class="bg-mint border border-line rounded-lg p-4 text-center">
                                <p class="text-[11px] uppercase tracking-wide text-ink-soft font-mono-data mb-1">Net Flow (Φ)</p>
                                <p class="font-mono-data text-xl font-bold text-ink" id="detail_net_flow">-</p>
                            </div>
                        </div>
                        <p id="detail_belum_promethee" class="hidden text-center text-ink-soft text-xs mt-3">
                            Hasil perhitungan PROMETHEE untuk kecamatan ini belum tersedia.
                        </p>
                    </div>
                </div>
            </div>

            <div class="px-5 pb-5 flex justify-end">
                <button type="button" onclick="toggleModal('detailKecamatanModal')"
                        class="min-h-[40px] px-5 py-2 border border-line text-ink-soft rounded-lg text-sm font-semibold hover:bg-mint transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const TOTAL_KECAMATAN = {{ $kecamatans->total() }};

    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        } else {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }

    function openEditKecamatanModal(id, wadmkc, namobj, jumlahPenduduk, kepadatanPenduduk) {
        document.getElementById('edit_WADMKC').value = wadmkc;
        document.getElementById('edit_jumlah_penduduk').value = jumlahPenduduk ?? '';
        document.getElementById('edit_kepadatan_penduduk').value = kepadatanPenduduk ?? '';

        const form = document.getElementById('editKecamatanForm');
        form.action = `{{ url('admin/kecamatan') }}/${id}`;

        toggleModal('editKecamatanModal');
    }

    function openDeleteKecamatanModal(id, nama) {
        document.getElementById('delete_kecamatan_nama').textContent = nama;
        document.getElementById('deleteKecamatanForm').action = `{{ url('admin/kecamatan') }}/${id}`;
        toggleModal('deleteKecamatanModal');
    }

    function formatNumber(value, decimals = 0) {
        if (value === null || value === undefined) return '-';
        return Number(value).toLocaleString('id-ID', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        });
    }

    function openDetailKecamatanModal(id, nama) {
        document.getElementById('detail_nama_kecamatan').textContent = nama;
        document.getElementById('detail_loading').textContent = 'Memuat data...';
        document.getElementById('detail_loading').classList.remove('hidden');
        document.getElementById('detail_content').classList.add('hidden');

        toggleModal('detailKecamatanModal');

        fetch(`{{ url('admin/kecamatan') }}/${id}/detail`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('detail_jumlah_penduduk').textContent = formatNumber(data.jumlah_penduduk);
                document.getElementById('detail_kepadatan_penduduk').textContent = formatNumber(data.kepadatan_penduduk, 1);
                document.getElementById('detail_jumlah_faskes').textContent = data.jumlah_faskes ?? 0;
                document.getElementById('detail_jumlah_tenaga_medis').textContent = data.jumlah_tenaga_medis ?? 0;
                document.getElementById('detail_aksesibilitas').textContent = formatNumber(data.aksesibilitas, 2);

                document.getElementById('detail_leaving_flow').textContent = data.leaving_flow !== null ? Number(data.leaving_flow).toFixed(4) : '-';
                document.getElementById('detail_entering_flow').textContent = data.entering_flow !== null ? Number(data.entering_flow).toFixed(4) : '-';
                document.getElementById('detail_net_flow').textContent = data.net_flow !== null ? Number(data.net_flow).toFixed(4) : '-';

                const rankBadge = document.getElementById('detail_rank_badge');
                if (data.rank) {
                    rankBadge.textContent = `Peringkat #${data.rank} dari ${TOTAL_KECAMATAN} kecamatan`;
                    rankBadge.classList.remove('hidden');
                } else {
                    rankBadge.classList.add('hidden');
                }

                document.getElementById('detail_belum_promethee').classList.toggle('hidden', data.net_flow !== null);

                document.getElementById('detail_loading').classList.add('hidden');
                document.getElementById('detail_content').classList.remove('hidden');
            })
            .catch(() => {
                document.getElementById('detail_loading').textContent = 'Gagal memuat data. Coba lagi.';
            });
    }
</script>

@endsection

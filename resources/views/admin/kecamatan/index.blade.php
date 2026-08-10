@extends('admin.layouts.app')

@section('title', 'Data Kecamatan - Kabupaten Probolinggo')

@section('content')

<div class="flex justify-between items-center mb-6 flex-wrap gap-4">
    <div>
        <h1 class="text-3xl font-display font-bold text-[var(--ink)] tracking-tight">
            Data Wilayah Kecamatan
        </h1>
        <p class="text-slate-500 mt-1 text-sm">
            Daftar seluruh wilayah administrasi kecamatan beserta data spasial peta.
        </p>
    </div>
</div>

<form method="GET" class="mb-6">
    <div class="relative">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama kecamatan..."
            class="w-full bg-white border border-[var(--line)] rounded-xl pl-11 pr-4 py-2.5 text-sm focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div>
</form>

<div class="bg-white rounded-2xl border border-[var(--line)] shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-[var(--line)] text-slate-500 text-xs font-mono-data uppercase tracking-wider">
                    <th class="p-4 w-16 text-center">No</th>
                    <th class="p-4">Nama Kecamatan (WADMKC)</th>
                    <th class="p-4 text-right">Jml Penduduk</th>
                    <th class="p-4 text-right">Kepadatan</th>
                    <th class="p-4 text-center">Status Spasial (Geom)</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--line)] text-sm text-[var(--ink)]">
                @forelse($kecamatans as $item)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="p-4 text-center font-mono-data text-slate-400">
                            {{ $loop->iteration + ($kecamatans->currentPage()-1)*$kecamatans->perPage() }}
                        </td>
                        <td class="p-4 font-semibold text-[var(--ink)]">{{ $item->WADMKC ?? '-' }}</td>
                        <td class="p-4 text-right font-mono-data text-xs">{{ $item->jumlah_penduduk ?? '-' }}</td>
                        <td class="p-4 text-right font-mono-data text-xs">{{ $item->kepadatan_penduduk ?? '-' }}</td>
                        <td class="p-4 text-center">
                            @if($item->geom)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tersedia
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-600 text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Kosong
                                </span>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                    onclick="openDetailKecamatanModal({{ $item->id }}, '{{ addslashes($item->WADMKC) }}')"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 hover:bg-[var(--teal)] hover:text-white text-slate-600 rounded-lg text-xs font-medium transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Detail
                                </button>

                                <button type="button"
                                    onclick="openEditKecamatanModal({{ $item->id }}, '{{ addslashes($item->WADMKC) }}', '{{ addslashes($item->NAMOBJ) }}', {{ $item->jumlah_penduduk ?? 'null' }}, {{ $item->kepadatan_penduduk ?? 'null' }})"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 hover:bg-[var(--teal)] hover:text-white text-slate-600 rounded-lg text-xs font-medium transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487z"/>
                                    </svg>
                                    Edit
                                </button>

                                <button type="button"
                                    onclick="openDeleteKecamatanModal({{ $item->id }}, '{{ addslashes($item->WADMKC) }}')"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 hover:bg-red-600 hover:text-white text-red-600 rounded-lg text-xs font-medium transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                    </svg>
                                    Hapus
                                </button>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400">
                            Tidak ada data kecamatan ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($kecamatans) && method_exists($kecamatans, 'hasPages') && $kecamatans->hasPages())
        <div class="p-4 border-t border-[var(--line)] bg-slate-50">
            {{ $kecamatans->links() }}
        </div>
    @endif
</div>

{{-- Modal Edit Kecamatan --}}
<div id="editKecamatanModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div onclick="toggleModal('editKecamatanModal')" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-2xl text-left border border-[var(--line)] shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full overflow-hidden">

            <div class="p-6 border-b border-[var(--line)] flex justify-between items-center bg-slate-50">
                <div>
                    <h3 class="text-xl font-display font-bold text-[var(--ink)]" id="modal-title">
                        Edit Data Kecamatan
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Perbarui nama atau data penduduk kecamatan.</p>
                </div>
                <button onclick="toggleModal('editKecamatanModal')" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-200/50 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form id="editKecamatanForm" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1.5">Nama Administrasi Kecamatan (WADMKC)</label>
                    <input type="text" id="edit_WADMKC" name="WADMKC" required
                        class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">Jumlah Penduduk (jiwa)</label>
                        <input type="number" id="edit_jumlah_penduduk" name="jumlah_penduduk" min="0"
                            class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm font-mono-data focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">Kepadatan (jiwa/km²)</label>
                        <input type="number" step="0.01" id="edit_kepadatan_penduduk" name="kepadatan_penduduk" min="0"
                            class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm font-mono-data focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                    </div>
                </div>

                <div class="pt-4 border-t border-[var(--line)] flex justify-end gap-3">
                    <button type="button" onclick="toggleModal('editKecamatanModal')"
                        class="px-4 py-2 border border-[var(--line)] text-slate-500 rounded-xl text-sm font-medium hover:bg-slate-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-2 bg-[var(--teal)] hover:bg-[var(--teal)]/90 text-white rounded-xl text-sm font-medium shadow-sm transition-colors">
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
        <div onclick="toggleModal('deleteKecamatanModal')" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-2xl text-left border border-[var(--line)] shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full overflow-hidden">

            <div class="p-6">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-11 h-11 rounded-full bg-red-50 flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-display font-bold text-[var(--ink)]" id="delete-modal-title">
                            Hapus data kecamatan?
                        </h3>
                        <p class="text-sm text-slate-500 mt-1.5">
                            Kamu akan menghapus <strong id="delete_kecamatan_nama" class="text-[var(--ink)]"></strong> beserta seluruh data fasilitas kesehatan, kriteria penilaian, dan hasil PROMETHEE yang terkait. Tindakan ini tidak bisa dibatalkan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="px-6 pb-6 flex justify-end gap-3">
                <button type="button" onclick="toggleModal('deleteKecamatanModal')"
                    class="px-4 py-2 border border-[var(--line)] text-slate-500 rounded-xl text-sm font-medium hover:bg-slate-50 transition-colors">
                    Batal
                </button>
                <form id="deleteKecamatanForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-medium shadow-sm transition-colors">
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
        <div onclick="toggleModal('detailKecamatanModal')" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-2xl text-left border border-[var(--line)] shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full overflow-hidden">

            <div class="p-6 border-b border-[var(--line)] flex justify-between items-center bg-slate-50">
                <div>
                    <h3 class="text-xl font-display font-bold text-[var(--ink)]" id="detail-modal-title">
                        Detail Kecamatan — <span id="detail_nama_kecamatan"></span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Nilai kriteria dan hasil perhitungan PROMETHEE II.</p>
                </div>
                <button onclick="toggleModal('detailKecamatanModal')" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-200/50 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-6 max-h-[calc(100vh-200px)] overflow-y-auto">

                <div id="detail_loading" class="text-center text-slate-400 text-sm py-10">
                    Memuat data...
                </div>

                <div id="detail_content" class="hidden space-y-6">

                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wide mb-3">Nilai Kriteria Penilaian</p>
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                            <div class="bg-slate-50 rounded-xl p-3">
                                <p class="text-xs text-slate-400 mb-1">Jumlah Penduduk</p>
                                <p class="font-mono-data text-lg font-semibold text-[var(--teal)]" id="detail_jumlah_penduduk">-</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">jiwa · bobot 0.20</p>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-3">
                                <p class="text-xs text-slate-400 mb-1">Kepadatan Penduduk</p>
                                <p class="font-mono-data text-lg font-semibold text-[var(--teal)]" id="detail_kepadatan_penduduk">-</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">jiwa/km² · bobot 0.15</p>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-3">
                                <p class="text-xs text-slate-400 mb-1">Jumlah Faskes</p>
                                <p class="font-mono-data text-lg font-semibold text-[var(--amber)]" id="detail_jumlah_faskes">-</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">unit · bobot 0.25</p>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-3">
                                <p class="text-xs text-slate-400 mb-1">Jumlah Tenaga Medis</p>
                                <p class="font-mono-data text-lg font-semibold text-emerald-600" id="detail_jumlah_tenaga_medis">-</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">orang · bobot 0.20</p>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-3">
                                <p class="text-xs text-slate-400 mb-1">Aksesibilitas</p>
                                <p class="font-mono-data text-lg font-semibold text-[var(--violet)]" id="detail_aksesibilitas">-</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">km ke puskesmas · bobot 0.20</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Hasil Perhitungan PROMETHEE II</p>
                            <span id="detail_rank_badge" class="hidden text-xs font-mono-data bg-[var(--teal)]/10 text-[var(--teal)] px-2.5 py-1 rounded-full"></span>
                        </div>
                        <div class="grid grid-cols-3 gap-3">
                            <div class="bg-slate-50 rounded-xl p-4 text-center">
                                <p class="text-[10px] uppercase tracking-wide text-slate-400 font-mono-data mb-1">Leaving Flow (Φ⁺)</p>
                                <p class="font-mono-data text-2xl font-bold text-[var(--teal)]" id="detail_leaving_flow">-</p>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-4 text-center">
                                <p class="text-[10px] uppercase tracking-wide text-slate-400 font-mono-data mb-1">Entering Flow (Φ⁻)</p>
                                <p class="font-mono-data text-2xl font-bold text-[var(--amber)]" id="detail_entering_flow">-</p>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-4 text-center">
                                <p class="text-[10px] uppercase tracking-wide text-slate-400 font-mono-data mb-1">Net Flow (Φ)</p>
                                <p class="font-mono-data text-2xl font-bold text-[var(--ink)]" id="detail_net_flow">-</p>
                            </div>
                        </div>
                        <p id="detail_belum_promethee" class="hidden text-center text-slate-400 text-xs mt-3">
                            Hasil perhitungan PROMETHEE untuk kecamatan ini belum tersedia.
                        </p>
                    </div>

                </div>
            </div>

            <div class="px-6 pb-6 flex justify-end">
                <button type="button" onclick="toggleModal('detailKecamatanModal')"
                    class="px-5 py-2 border border-[var(--line)] text-slate-500 rounded-xl text-sm font-medium hover:bg-slate-50 transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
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
                rankBadge.textContent = `Peringkat #${data.rank} dari 24 kecamatan`;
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
@extends('admin.layouts.app')

@section('title', 'Data Fasilitas Kesehatan')

@section('content')

<div class="flex justify-between items-center mb-6 flex-wrap gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-display font-bold text-ink tracking-tight">
            Data Fasilitas Kesehatan
        </h1>
        <p class="text-ink-soft mt-1 text-sm">
            Daftar seluruh rumah sakit, puskesmas, dan klinik di Kabupaten Probolinggo.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        @if($faskes->total() > 0)
            <a href="{{ route('admin.faskes.export') }}"
               class="inline-flex items-center gap-2 min-h-[44px] bg-paper hover:bg-mint text-teal-dark border border-line px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                Export Excel
            </a>

            <button type="button" onclick="toggleModal('deleteAllFaskesModal')"
                    class="inline-flex items-center gap-2 min-h-[44px] bg-paper hover:bg-red-50 text-[#C43B27] border border-red-200 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                Hapus Semua
            </button>
        @endif

        <button type="button" onclick="toggleModal('faskesModal')"
                class="inline-flex items-center gap-2 min-h-[44px] bg-teal-dark hover:bg-teal text-white px-5 py-2 rounded-lg text-sm font-semibold transition-colors">
            Tambah Data
        </button>
    </div>
</div>

<form method="GET" class="mb-6">
    <div class="relative max-w-md">
        <label for="searchFaskesAdmin" class="sr-only">Cari fasilitas kesehatan</label>
        <input id="searchFaskesAdmin" type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari fasilitas kesehatan..."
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
                    <th class="p-3.5">Nama Faskes</th>
                    <th class="p-3.5">Jenis</th>
                    <th class="p-3.5">Kecamatan</th>
                    <th class="p-3.5 text-right">Tenaga Medis</th>
                    <th class="p-3.5">Latitude</th>
                    <th class="p-3.5">Longitude</th>
                    <th class="p-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line text-sm text-ink">
                @forelse($faskes as $item)
                    <tr class="hover:bg-mint/40 transition-colors">
                        <td class="p-3.5 text-center font-mono-data text-ink-soft">
                            {{ $loop->iteration + ($faskes->currentPage() - 1) * $faskes->perPage() }}
                        </td>
                        <td class="p-3.5 font-semibold">{{ $item->nama_faskes }}</td>
                        <td class="p-3.5">
                            <span class="inline-flex px-2.5 py-1 rounded-md bg-mint border border-line text-ink text-xs font-medium">
                                {{ $item->jenis }}
                            </span>
                        </td>
                        <td class="p-3.5 text-ink-soft">{{ $item->kecamatan->WADMKC ?? '-' }}</td>
                        <td class="p-3.5 text-right font-mono-data text-xs">
                            @if($item->ikut_puskesmas_induk)
                                <span class="inline-flex px-2 py-0.5 rounded bg-mint border border-line text-[11px] font-sans text-ink-soft">
                                    Ikut Puskesmas induk
                                </span>
                            @else
                                {{ $item->jumlah_tenaga_medis ?? 0 }}
                            @endif
                        </td>
                        <td class="p-3.5 font-mono-data text-xs text-ink-soft">{{ $item->latitude }}</td>
                        <td class="p-3.5 font-mono-data text-xs text-ink-soft">{{ $item->longitude }}</td>
                        <td class="p-3.5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                        onclick="openEditFaskesModal({{ $item->id }}, '{{ addslashes($item->nama_faskes) }}', '{{ addslashes($item->jenis) }}', {{ $item->kecamatan_id ?? 0 }}, {{ $item->jumlah_tenaga_medis ?? 0 }}, {{ $item->ikut_puskesmas_induk ? 'true' : 'false' }}, '{{ $item->latitude }}', '{{ $item->longitude }}')"
                                        class="inline-flex items-center justify-center min-h-[36px] px-3 py-1.5 bg-mint hover:bg-teal-dark hover:text-white text-teal-dark border border-line rounded-lg text-xs font-semibold transition-colors">
                                    Edit
                                </button>

                                <button type="button"
                                        onclick="openDeleteFaskesModal({{ $item->id }}, '{{ addslashes($item->nama_faskes) }}')"
                                        class="inline-flex items-center justify-center min-h-[36px] px-3 py-1.5 bg-red-50 hover:bg-red-700 hover:text-white text-[#C43B27] rounded-lg text-xs font-semibold transition-colors">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-ink-soft">
                            Tidak ada data fasilitas kesehatan ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($faskes->hasPages())
        <div class="p-4 border-t border-line bg-mint/40">
            {{ $faskes->links() }}
        </div>
    @endif
</div>

<!-- MODAL TAMBAH FASKES & IMPORT / OSM -->
<div id="faskesModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="add-faskes-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div onclick="toggleModal('faskesModal')" class="fixed inset-0 bg-ink/40 backdrop-blur-sm" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-paper rounded-xl text-left border border-line shadow-2xl sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full overflow-hidden">
            <div class="p-5 border-b border-line flex justify-between items-center bg-mint">
                <div>
                    <h2 id="add-faskes-title" class="text-lg font-display font-bold text-ink">
                        Tambah Fasilitas Kesehatan
                    </h2>
                    <p class="text-xs text-ink-soft mt-0.5">Pilih import CSV, tarik data OpenStreetMap, atau input manual.</p>
                </div>
                <button type="button" onclick="toggleModal('faskesModal')" aria-label="Tutup modal tambah faskes"
                        class="text-ink-soft hover:text-ink p-2 rounded-lg hover:bg-paper transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-5 space-y-5 max-h-[calc(100vh-200px)] overflow-y-auto">
                <!-- Opsi 1: Import CSV -->
                <div class="p-4 rounded-lg border border-dashed border-line bg-mint/60">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <label for="csv_file_faskes" class="block font-display font-semibold text-sm text-ink">
                            Import Data via File CSV
                        </label>
                        <a href="{{ route('admin.faskes.template') }}"
                           class="text-xs font-semibold text-teal-dark hover:underline">
                            Download Template CSV
                        </a>
                    </div>
                    <form action="{{ route('admin.faskes.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2">
                        @csrf
                        <input id="csv_file_faskes" type="file" name="csv_file" accept=".csv,.txt" required
                               class="block w-full text-xs text-ink-soft file:mr-3 file:py-2 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-teal-dark file:text-white border border-line bg-paper rounded-lg p-1.5">
                        <button type="submit" class="min-h-[40px] bg-ink hover:bg-ink-soft text-white px-4 py-2 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors">
                            Upload CSV
                        </button>
                    </form>
                    <p class="text-[11px] text-ink-soft mt-1.5">
                        Kolom: <code>nama_faskes, jenis, kecamatan, jumlah_tenaga_medis, ikut_puskesmas_induk, latitude, longitude</code> (kolom <code>ikut_puskesmas_induk</code> opsional: <code>1</code>/<code>0</code>).
                    </p>
                </div>

                <!-- Opsi 2: Tarik Otomatis via OpenStreetMap -->
                <div class="p-4 rounded-lg border border-dashed border-emerald-300 bg-emerald-50/50 flex flex-wrap justify-between items-center gap-3">
                    <div>
                        <h3 class="font-display font-semibold text-sm text-ink">Tarik Otomatis dari OpenStreetMap</h3>
                        <p class="text-xs text-ink-soft">Ambil data faskes wilayah Probolinggo dari Nominatim OSM.</p>
                    </div>
                    <a href="{{ route('admin.faskes.fetch-osm') }}"
                       onclick="return confirm('Tarik data faskes otomatis dari server OpenStreetMap?')"
                       class="inline-flex items-center justify-center min-h-[40px] bg-[#15803D] hover:bg-emerald-800 text-white px-4 py-2 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors">
                        Tarik Data OSM
                    </a>
                </div>

                <div class="relative flex py-1 items-center">
                    <div class="flex-grow border-t border-line"></div>
                    <span class="flex-shrink mx-4 text-ink-soft text-xs uppercase font-mono-data">Atau Input Manual</span>
                    <div class="flex-grow border-t border-line"></div>
                </div>

                <!-- Form Input Manual -->
                <form action="{{ route('admin.faskes.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nama_faskes" class="block text-xs font-semibold text-ink-soft mb-1.5">Nama Fasilitas Kesehatan</label>
                            <input id="nama_faskes" type="text" name="nama_faskes" required placeholder="Contoh: Puskesmas Kraksaan"
                                   class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-sm text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                        </div>

                        <div>
                            <label for="jenis_faskes" class="block text-xs font-semibold text-ink-soft mb-1.5">Jenis Faskes</label>
                            <select id="jenis_faskes" name="jenis" onchange="handleJenisChange('add')" class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-sm text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                                <option>Rumah Sakit Umum</option>
                                <option>Puskesmas</option>
                                <option>Puskesmas Pembantu</option>
                                <option>Klinik Utama</option>
                                <option>Klinik Pratama</option>
                            </select>
                        </div>

                        <div>
                            <label for="kecamatan_id_faskes" class="block text-xs font-semibold text-ink-soft mb-1.5">Kecamatan Wilayah</label>
                            <select id="kecamatan_id_faskes" name="kecamatan_id" class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-sm text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                                @foreach($kecamatans as $k)
                                    <option value="{{ $k->id }}">{{ $k->WADMKC }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="jumlah_tenaga_medis" class="block text-xs font-semibold text-ink-soft mb-1.5">Jumlah Tenaga Medis</label>
                            <input id="jumlah_tenaga_medis" type="number" name="jumlah_tenaga_medis" min="0" value="0" required
                                   class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-sm font-mono-data text-ink disabled:bg-mint/70 disabled:text-ink-soft focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                            <label for="ikut_puskesmas_induk" class="mt-2 inline-flex items-start gap-2 text-xs text-ink-soft cursor-pointer">
                                <input id="ikut_puskesmas_induk" type="checkbox" name="ikut_puskesmas_induk" value="1"
                                       onchange="toggleIkutInduk('add')"
                                       class="mt-0.5 rounded border-line text-teal-dark focus:ring-teal-dark">
                                <span>Tenaga medis mengikuti Puskesmas induk <span class="block text-[11px] text-ink-soft/80">Tidak dihitung ulang di total kecamatan (anti double counting).</span></span>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="latitude" class="block text-xs font-semibold text-ink-soft mb-1.5">Latitude (Garis Lintang)</label>
                            <input type="text" id="latitude" name="latitude" required placeholder="Contoh: -7.78291"
                                   class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-xs font-mono-data text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                        </div>

                        <div>
                            <label for="longitude" class="block text-xs font-semibold text-ink-soft mb-1.5">Longitude (Garis Bujur)</label>
                            <input type="text" id="longitude" name="longitude" required placeholder="Contoh: 113.4182"
                                   class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-xs font-mono-data text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                        </div>
                    </div>

    <div>
                        <p class="block text-xs font-semibold text-ink-soft mb-1.5">Preview &amp; Pilih Lokasi di Peta</p>
                        <div id="faskesPickerMap" class="h-[300px] rounded-lg border border-line"></div>
                        <p id="locateKecamatanHint" class="text-xs text-ink-soft mt-1">Klik peta untuk mengisi koordinat dan mendeteksi kecamatan otomatis.</p>
                    </div>

                    <div class="pt-4 border-t border-line flex justify-end gap-3">
                        <button type="button" onclick="toggleModal('faskesModal')"
                                class="min-h-[40px] px-4 py-2 border border-line text-ink-soft rounded-lg text-sm font-semibold hover:bg-mint transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                                class="min-h-[40px] px-5 py-2 bg-teal-dark hover:bg-teal text-white rounded-lg text-sm font-semibold transition-colors">
                            Simpan Data Faskes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT FASKES -->
<div id="editFaskesModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="edit-faskes-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div onclick="toggleModal('editFaskesModal')" class="fixed inset-0 bg-ink/40 backdrop-blur-sm" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-paper rounded-xl text-left border border-line shadow-2xl sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full overflow-hidden">
            <div class="p-5 border-b border-line flex justify-between items-center bg-mint">
                <div>
                    <h2 class="text-lg font-display font-bold text-ink" id="edit-faskes-title">Edit Fasilitas Kesehatan</h2>
                    <p class="text-xs text-ink-soft mt-0.5">Perbarui data fasilitas kesehatan.</p>
                </div>
                <button type="button" onclick="toggleModal('editFaskesModal')" aria-label="Tutup modal edit faskes"
                        class="text-ink-soft hover:text-ink p-2 rounded-lg hover:bg-paper transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form id="editFaskesForm" method="POST" class="p-5 space-y-4 max-h-[calc(100vh-200px)] overflow-y-auto">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit_nama_faskes" class="block text-xs font-semibold text-ink-soft mb-1.5">Nama Fasilitas Kesehatan</label>
                        <input type="text" id="edit_nama_faskes" name="nama_faskes" required
                               class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-sm text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                    </div>
                    <div>
                        <label for="edit_jenis" class="block text-xs font-semibold text-ink-soft mb-1.5">Jenis Faskes</label>
                        <select id="edit_jenis" name="jenis" class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-sm text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                            <option>Rumah Sakit Umum</option>
                            <option>Puskesmas</option>
                            <option>Puskesmas Pembantu</option>
                            <option>Klinik Utama</option>
                            <option>Klinik Pratama</option>
                        </select>
                    </div>
                    <div>
                        <label for="edit_kecamatan_id" class="block text-xs font-semibold text-ink-soft mb-1.5">Kecamatan Wilayah</label>
                        <select id="edit_kecamatan_id" name="kecamatan_id" class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-sm text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                            @foreach($kecamatans as $k)
                                <option value="{{ $k->id }}">{{ $k->WADMKC }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="edit_jumlah_tenaga_medis" class="block text-xs font-semibold text-ink-soft mb-1.5">Jumlah Tenaga Medis</label>
                        <input type="number" id="edit_jumlah_tenaga_medis" name="jumlah_tenaga_medis" min="0" required
                               class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-sm font-mono-data text-ink disabled:bg-mint/70 disabled:text-ink-soft focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                        <label for="edit_ikut_puskesmas_induk" class="mt-2 inline-flex items-start gap-2 text-xs text-ink-soft cursor-pointer">
                            <input id="edit_ikut_puskesmas_induk" type="checkbox" name="ikut_puskesmas_induk" value="1"
                                   onchange="toggleIkutInduk('edit')"
                                   class="mt-0.5 rounded border-line text-teal-dark focus:ring-teal-dark">
                            <span>Tenaga medis mengikuti Puskesmas induk <span class="block text-[11px] text-ink-soft/80">Tidak dihitung ulang di total kecamatan (anti double counting).</span></span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit_latitude" class="block text-xs font-semibold text-ink-soft mb-1.5">Latitude</label>
                        <input type="text" id="edit_latitude" name="latitude" required
                               class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-xs font-mono-data text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                    </div>
                    <div>
                        <label for="edit_longitude" class="block text-xs font-semibold text-ink-soft mb-1.5">Longitude</label>
                        <input type="text" id="edit_longitude" name="longitude" required
                               class="w-full min-h-[42px] bg-paper border border-line rounded-lg px-3 py-2 text-xs font-mono-data text-ink focus:border-teal-dark focus:ring-2 focus:ring-teal-dark/20">
                    </div>
                </div>

                <div>
                    <p class="block text-xs font-semibold text-ink-soft mb-1.5">Preview Lokasi</p>
                    <div id="editMap" class="h-[280px] rounded-lg border border-line"></div>
                    <p id="editLocateKecamatanHint" class="text-xs text-ink-soft mt-1">Klik peta untuk memindahkan lokasi dan mendeteksi kecamatan otomatis.</p>
                </div>

                <div class="pt-4 border-t border-line flex justify-end gap-3">
                    <button type="button" onclick="toggleModal('editFaskesModal')"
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

<!-- MODAL HAPUS SEMUA FASKES -->
<div id="deleteAllFaskesModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="delete-all-faskes-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div onclick="toggleModal('deleteAllFaskesModal')" class="fixed inset-0 bg-ink/40 backdrop-blur-sm" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-paper rounded-xl text-left border border-line shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full overflow-hidden">
            <div class="p-6">
                <h2 class="text-lg font-display font-bold text-ink" id="delete-all-faskes-title">
                    Hapus seluruh data faskes?
                </h2>
                <p class="text-sm text-ink-soft mt-2">
                    Kamu akan menghapus <strong class="text-ink">seluruh {{ $faskes->total() }} data fasilitas kesehatan</strong> secara permanen. Tindakan ini <strong>tidak bisa dibatalkan</strong>.
                </p>
                <label for="confirmDeleteAllCheckbox" class="flex items-center gap-2 mt-4 text-xs text-ink-soft">
                    <input type="checkbox" id="confirmDeleteAllCheckbox" onchange="document.getElementById('confirmDeleteAllBtn').disabled = !this.checked"
                           class="rounded border-line text-[#C43B27] focus:ring-[#C43B27]">
                    <span>Saya yakin ingin menghapus semua data ini.</span>
                </label>
            </div>
            <div class="px-6 pb-6 flex justify-end gap-3">
                <button type="button" onclick="toggleModal('deleteAllFaskesModal')"
                        class="min-h-[40px] px-4 py-2 border border-line text-ink-soft rounded-lg text-sm font-semibold hover:bg-mint transition-colors">
                    Batal
                </button>
                <form method="POST" action="{{ route('admin.faskes.destroyAll') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" id="confirmDeleteAllBtn" disabled
                            class="min-h-[40px] px-5 py-2 bg-[#C43B27] hover:bg-red-800 disabled:opacity-50 text-white rounded-lg text-sm font-semibold transition-colors">
                        Ya, Hapus Semua Data
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL HAPUS FASKES -->
<div id="deleteFaskesModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="delete-faskes-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div onclick="toggleModal('deleteFaskesModal')" class="fixed inset-0 bg-ink/40 backdrop-blur-sm" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-paper rounded-xl text-left border border-line shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full overflow-hidden">
            <div class="p-6">
                <h2 class="text-lg font-display font-bold text-ink" id="delete-faskes-title">Hapus data faskes?</h2>
                <p class="text-sm text-ink-soft mt-2">
                    Kamu akan menghapus <strong id="delete_faskes_nama" class="text-ink"></strong>. Tindakan ini tidak bisa dibatalkan.
                </p>
            </div>
            <div class="px-6 pb-6 flex justify-end gap-3">
                <button type="button" onclick="toggleModal('deleteFaskesModal')"
                        class="min-h-[40px] px-4 py-2 border border-line text-ink-soft rounded-lg text-sm font-semibold hover:bg-mint transition-colors">
                    Batal
                </button>
                <form id="deleteFaskesForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="min-h-[40px] px-5 py-2 bg-[#C43B27] hover:bg-red-800 text-white rounded-lg text-sm font-semibold transition-colors">
                        Ya, Hapus Data
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let faskesMap = null;
let faskesMarker = null;
let editMap = null;
let editMarker = null;

function initFaskesMap() {
    if (typeof window.L === 'undefined') return;
    faskesMap = window.L.map('faskesPickerMap').setView([-7.777, 113.315], 10);
    window.L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(faskesMap);

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');

    function updateMarkerFromInputs() {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);
        if (isNaN(lat) || isNaN(lng)) return;
        const latlng = window.L.latLng(lat, lng);
        if (faskesMarker) faskesMarker.setLatLng(latlng);
        else faskesMarker = window.L.marker(latlng).addTo(faskesMap);
        faskesMap.setView(latlng, 14);
    }

    latInput.addEventListener('input', updateMarkerFromInputs);
    lngInput.addEventListener('input', updateMarkerFromInputs);
    faskesMap.on('click', function (e) {
        const lat = e.latlng.lat.toFixed(6);
        const lng = e.latlng.lng.toFixed(6);
        latInput.value = lat;
        lngInput.value = lng;
        updateMarkerFromInputs();

        const hint = document.getElementById('locateKecamatanHint');
        const kecSelect = document.getElementById('kecamatan_id_faskes');
        fetch(`{{ route('admin.kecamatan.locate') }}?lat=${lat}&lng=${lng}`)
            .then(r => r.ok ? r.json() : null)
            .then(data => {
                if (data && data.kecamatan_id && kecSelect) {
                    kecSelect.value = data.kecamatan_id;
                    if (hint) hint.textContent = `Kecamatan terdeteksi otomatis: ${data.nama}`;
                }
            })
            .catch(() => {});
    });
}

function initEditMap() {
    if (typeof window.L === 'undefined') return;
    editMap = window.L.map('editMap').setView([-7.777, 113.315], 10);
    window.L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(editMap);

    const latInput = document.getElementById('edit_latitude');
    const lngInput = document.getElementById('edit_longitude');

    function updateEditMarker() {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);
        if (isNaN(lat) || isNaN(lng)) return;
        const latlng = window.L.latLng(lat, lng);
        if (editMarker) editMarker.setLatLng(latlng);
        else editMarker = window.L.marker(latlng).addTo(editMap);
        editMap.setView(latlng, 14);
    }

    latInput.addEventListener('input', updateEditMarker);
    lngInput.addEventListener('input', updateEditMarker);
    editMap.on('click', function (e) {
        const lat = e.latlng.lat.toFixed(6);
        const lng = e.latlng.lng.toFixed(6);
        latInput.value = lat;
        lngInput.value = lng;
        updateEditMarker();

        const hint = document.getElementById('editLocateKecamatanHint');
        const kecSelect = document.getElementById('edit_kecamatan_id');
        fetch(`{{ route('admin.kecamatan.locate') }}?lat=${lat}&lng=${lng}`)
            .then(r => r.ok ? r.json() : null)
            .then(data => {
                if (data && data.kecamatan_id && kecSelect) {
                    kecSelect.value = data.kecamatan_id;
                    if (hint) hint.textContent = `Kecamatan terdeteksi otomatis: ${data.nama}`;
                }
            })
            .catch(() => {});
    });

    updateEditMarker();
}

function toggleModal(modalId) {
    const modal = document.getElementById(modalId);

    if (modal.classList.contains('hidden')) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        if (modalId === 'faskesModal') {
            if (!faskesMap) setTimeout(initFaskesMap, 60);
            else setTimeout(() => faskesMap.invalidateSize(), 60);
        }

        if (modalId === 'editFaskesModal') {
            setTimeout(() => {
                if (!editMap) {
                    initEditMap();
                } else {
                    editMap.invalidateSize();
                    const lat = parseFloat(document.getElementById('edit_latitude').value);
                    const lng = parseFloat(document.getElementById('edit_longitude').value);
                    if (!isNaN(lat) && !isNaN(lng) && typeof window.L !== 'undefined') {
                        const latlng = window.L.latLng(lat, lng);
                        if (editMarker) editMarker.setLatLng(latlng);
                        else editMarker = window.L.marker(latlng).addTo(editMap);
                        editMap.setView(latlng, 14);
                    }
                }
            }, 60);
        }
    } else {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}

function toggleIkutInduk(prefix) {
    const isEdit = prefix === 'edit';
    const cb = document.getElementById(isEdit ? 'edit_ikut_puskesmas_induk' : 'ikut_puskesmas_induk');
    const input = document.getElementById(isEdit ? 'edit_jumlah_tenaga_medis' : 'jumlah_tenaga_medis');
    if (!cb || !input) return;

    if (cb.checked) {
        input.value = 0;
        input.disabled = true;
        input.required = false;
    } else {
        input.disabled = false;
        input.required = true;
    }
}

function handleJenisChange(prefix) {
    if (prefix !== 'add') return;
    const jenis = document.getElementById('jenis_faskes')?.value;
    const cb = document.getElementById('ikut_puskesmas_induk');
    if (!cb) return;
    cb.checked = jenis === 'Puskesmas Pembantu';
    toggleIkutInduk('add');
}

function openEditFaskesModal(id, nama, jenis, kecamatanId, tenagaMedis, ikutInduk, lat, lng) {
    document.getElementById('edit_nama_faskes').value = nama;
    document.getElementById('edit_jenis').value = jenis;
    document.getElementById('edit_kecamatan_id').value = kecamatanId;
    document.getElementById('edit_jumlah_tenaga_medis').value = tenagaMedis;
    document.getElementById('edit_ikut_puskesmas_induk').checked = Boolean(ikutInduk);
    toggleIkutInduk('edit');
    document.getElementById('edit_latitude').value = lat;
    document.getElementById('edit_longitude').value = lng;

    document.getElementById('editFaskesForm').action = `{{ url('admin/faskes') }}/${id}`;

    toggleModal('editFaskesModal');
}

function openDeleteFaskesModal(id, nama) {
    document.getElementById('delete_faskes_nama').textContent = nama;
    document.getElementById('deleteFaskesForm').action = `{{ url('admin/faskes') }}/${id}`;
    toggleModal('deleteFaskesModal');
}
</script>

@endsection

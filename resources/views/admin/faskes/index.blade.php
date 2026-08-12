@extends('admin.layouts.app')

@section('title', 'Data Fasilitas Kesehatan')

@section('content')

<div class="flex justify-between items-center mb-6 flex-wrap gap-4">
    <div>
        <h1 class="text-3xl font-display font-bold text-[var(--ink)] tracking-tight">
            Data Fasilitas Kesehatan
        </h1>
        <p class="text-slate-500 mt-1 text-sm">
            Daftar seluruh fasilitas kesehatan yang terintegrasi dalam sistem.
        </p>
    </div>

    <div class="flex items-center gap-3">
        @if($faskes->total() > 0)
        <button onclick="toggleModal('deleteAllFaskesModal')"
            class="inline-flex items-center gap-2 bg-white hover:bg-red-50 text-red-600 border border-red-200 px-5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
            </svg>
            Hapus Semua
        </button>
        @endif

        <button onclick="toggleModal('faskesModal')"
            class="inline-flex items-center gap-2 bg-[var(--teal)] hover:bg-[var(--teal)]/90 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Tambah Data
        </button>
    </div>
</div>

<form method="GET" class="mb-6">
    <div class="relative">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari fasilitas kesehatan..."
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
                    <th class="p-4">Nama Faskes</th>
                    <th class="p-4">Jenis</th>
                    <th class="p-4">Kecamatan</th>
                    <th class="p-4 text-right">Tenaga Medis</th>
                    <th class="p-4">Latitude</th>
                    <th class="p-4">Longitude</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--line)] text-sm text-[var(--ink)]">
                @forelse($faskes as $item)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="p-4 text-center font-mono-data text-slate-400">
                            {{ $loop->iteration + ($faskes->currentPage()-1)*$faskes->perPage() }}
                        </td>
                        <td class="p-4 font-medium">{{ $item->nama_faskes }}</td>
                        <td class="p-4">
                            <span class="inline-flex px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 text-xs font-medium">
                                {{ $item->jenis }}
                            </span>
                        </td>
                        <td class="p-4 text-slate-600">{{ $item->kecamatan->WADMKC ?? '-' }}</td>
                        <td class="p-4 text-right font-mono-data text-xs">{{ $item->jumlah_tenaga_medis ?? 0 }}</td>
                        <td class="p-4 font-mono-data text-xs text-slate-500">{{ $item->latitude }}</td>
                        <td class="p-4 font-mono-data text-xs text-slate-500">{{ $item->longitude }}</td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                    onclick="openEditFaskesModal({{ $item->id }}, '{{ addslashes($item->nama_faskes) }}', '{{ addslashes($item->jenis) }}', {{ $item->kecamatan_id ?? 0 }}, {{ $item->jumlah_tenaga_medis ?? 0 }}, '{{ $item->latitude }}', '{{ $item->longitude }}')"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 hover:bg-[var(--teal)] hover:text-white text-slate-600 rounded-lg text-xs font-medium transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487z"/>
                                    </svg>
                                    Edit
                                </button>

                                <button type="button"
                                    onclick="openDeleteFaskesModal({{ $item->id }}, '{{ addslashes($item->nama_faskes) }}')"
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
                        <td colspan="8" class="p-8 text-center text-slate-400">
                            Tidak ada data fasilitas kesehatan ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($faskes->hasPages())
        <div class="p-4 border-t border-[var(--line)] bg-slate-50">
            {{ $faskes->links() }}
        </div>
    @endif
</div>

<!-- MODAL TAMBAH FASKES & IMPORT / OSM -->
<div id="faskesModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div onclick="toggleModal('faskesModal')" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-2xl text-left border border-[var(--line)] shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full overflow-hidden">
            
            <div class="p-6 border-b border-[var(--line)] flex justify-between items-center bg-slate-50">
                <div>
                    <h3 class="text-xl font-display font-bold text-[var(--ink)]">
                        Tambah Fasilitas Kesehatan
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Silakan pilih metode penambahan data di bawah ini.</p>
                </div>
                <button onclick="toggleModal('faskesModal')" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-200/50 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-6 space-y-6 max-h-[calc(100vh-200px)] overflow-y-auto">
                
                <!-- Opsi 1: Import CSV -->
                <div class="p-4 rounded-xl border border-dashed border-slate-300 bg-slate-50/50">
                    <h4 class="font-display font-semibold text-sm text-[var(--ink)] mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4 text-[var(--teal)]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10.5v6m3-3H9m4.06-7.19l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/>
                        </svg>
                        Import Data via File CSV
                    </h4>
                    <form action="{{ route('admin.faskes.import') }}" method="POST" enctype="multipart/form-data" class="flex gap-2">
                        @csrf
                        <input type="file" name="csv_file" accept=".csv" required
                            class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[var(--teal)]/10 file:text-[var(--teal)] hover:file:bg-[var(--teal)]/20 border border-[var(--line)] bg-white rounded-xl p-1.5 focus:outline-none">
                        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-xl text-xs font-medium transition-colors whitespace-nowrap">
                            Upload CSV
                        </button>
                    </form>
                </div>

                <!-- Opsi 2: Tarik Otomatis via OpenStreetMap (Gratis) -->
                <div class="p-4 rounded-xl border border-dashed border-emerald-300 bg-emerald-50/30 flex justify-between items-center">
                    <div>
                        <h4 class="font-display font-semibold text-sm text-emerald-900 mb-0.5">Tarik Otomatis dari OpenStreetMap</h4>
                        <p class="text-xs text-emerald-700">Ambil data faskes wilayah Probolinggo secara gratis tanpa API key.</p>
                    </div>
                    <a href="{{ route('admin.faskes.fetch-osm') }}" 
                       onclick="return confirm('Tarik data faskes otomatis dari server OpenStreetMap?')"
                       class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-medium transition-colors whitespace-nowrap shadow-sm">
                        Tarik Data OSM
                    </a>
                </div>

                <div class="relative flex py-1 items-center">
                    <div class="flex-grow border-t border-[var(--line)]"></div>
                    <span class="flex-shrink mx-4 text-slate-400 text-xs uppercase font-mono-data">Atau Input Manual</span>
                    <div class="flex-grow border-t border-[var(--line)]"></div>
                </div>

                <!-- Form Input Manual -->
                <form action="{{ route('admin.faskes.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">Nama Fasilitas Kesehatan</label>
                            <input type="text" name="nama_faskes" required placeholder="Contoh: Puskesmas Kraksaan"
                                class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">Jenis Faskes</label>
                            <select name="jenis" class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                                <option>Rumah Sakit Umum</option>
                                <option>Puskesmas</option>
                                <option>Klinik Utama</option>
                                <option>Klinik Pratama</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">Kecamatan Wilayah</label>
                            <select name="kecamatan_id" class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                                @foreach($kecamatans as $k)
                                    <option value="{{ $k->id }}">{{ $k->WADMKC }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">Jumlah Tenaga Medis</label>
                            <input type="number" name="jumlah_tenaga_medis" min="0" value="0" required
                                class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">Latitude (Garis Lintang)</label>
                            <input type="text" id="latitude" name="latitude" required placeholder="Contoh: -7.78291"
                                class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm font-mono-data text-xs focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">Longitude (Garis Bujur)</label>
                            <input type="text" id="longitude" name="longitude" required placeholder="Contoh: 113.4182"
                                class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm font-mono-data text-xs focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">Preview Lokasi</label>
                        <div id="faskesPickerMap" class="h-[350px] rounded-xl border border-[var(--line)] mt-1"></div>
                        <p class="text-xs text-slate-400 mt-1">Peta otomatis update sesuai koordinat yang diketik.</p>
                    </div>

                    <div class="pt-4 border-t border-[var(--line)] flex justify-end gap-3">
                        <button type="button" onclick="toggleModal('faskesModal')"
                            class="px-4 py-2 border border-[var(--line)] text-slate-500 rounded-xl text-sm font-medium hover:bg-slate-50 transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2 bg-[var(--teal)] hover:bg-[var(--teal)]/90 text-white rounded-xl text-sm font-medium shadow-sm transition-colors">
                            Simpan Data faskes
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
        <div onclick="toggleModal('editFaskesModal')" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-2xl text-left border border-[var(--line)] shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full overflow-hidden">
            <div class="p-6 border-b border-[var(--line)] flex justify-between items-center bg-slate-50">
                <div>
                    <h3 class="text-xl font-display font-bold text-[var(--ink)]" id="edit-faskes-title">Edit Fasilitas Kesehatan</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Perbarui data fasilitas kesehatan.</p>
                </div>
                <button onclick="toggleModal('editFaskesModal')" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-200/50 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form id="editFaskesForm" method="POST" class="p-6 space-y-4 max-h-[calc(100vh-200px)] overflow-y-auto">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">Nama Fasilitas Kesehatan</label>
                        <input type="text" id="edit_nama_faskes" name="nama_faskes" required
                            class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">Jenis Faskes</label>
                        <select id="edit_jenis" name="jenis" class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                            <option>Rumah Sakit Umum</option>
                            <option>Puskesmas</option>
                            <option>Klinik Utama</option>
                            <option>Klinik Pratama</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">Kecamatan Wilayah</label>
                        <select id="edit_kecamatan_id" name="kecamatan_id" class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                            @foreach($kecamatans as $k)
                                <option value="{{ $k->id }}">{{ $k->WADMKC }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">Jumlah Tenaga Medis</label>
                        <input type="number" id="edit_jumlah_tenaga_medis" name="jumlah_tenaga_medis" min="0" required
                            class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">Latitude</label>
                        <input type="text" id="edit_latitude" name="latitude" required
                            class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm font-mono-data text-xs focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">Longitude</label>
                        <input type="text" id="edit_longitude" name="longitude" required
                            class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm font-mono-data text-xs focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1.5">Preview Lokasi</label>
                    <div id="editMap" class="h-[300px] rounded-xl border border-[var(--line)] mt-1"></div>
                </div>

                <div class="pt-4 border-t border-[var(--line)] flex justify-end gap-3">
                    <button type="button" onclick="toggleModal('editFaskesModal')"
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

<!-- MODAL HAPUS SEMUA FASKES -->
<div id="deleteAllFaskesModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="delete-all-faskes-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div onclick="toggleModal('deleteAllFaskesModal')" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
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
                        <h3 class="text-lg font-display font-bold text-[var(--ink)]" id="delete-all-faskes-title">
                            Hapus SEMUA data faskes?
                        </h3>
                        <p class="text-sm text-slate-500 mt-1.5">
                            Kamu akan menghapus <strong class="text-[var(--ink)]">seluruh {{ $faskes->total() }} data fasilitas kesehatan</strong> secara permanen. Tindakan ini <strong>tidak bisa dibatalkan</strong>.
                        </p>
                        <label class="flex items-center gap-2 mt-4 text-xs text-slate-500">
                            <input type="checkbox" id="confirmDeleteAllCheckbox" onchange="document.getElementById('confirmDeleteAllBtn').disabled = !this.checked"
                                class="rounded border-[var(--line)] text-red-600 focus:ring-red-500">
                            Saya yakin ingin menghapus semua data ini.
                        </label>
                    </div>
                </div>
            </div>
            <div class="px-6 pb-6 flex justify-end gap-3">
                <button type="button" onclick="toggleModal('deleteAllFaskesModal')"
                    class="px-4 py-2 border border-[var(--line)] text-slate-500 rounded-xl text-sm font-medium hover:bg-slate-50 transition-colors">
                    Batal
                </button>
                <form method="POST" action="{{ route('admin.faskes.destroyAll') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" id="confirmDeleteAllBtn" disabled
                        class="px-5 py-2 bg-red-600 hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed text-white rounded-xl text-sm font-medium shadow-sm transition-colors">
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
        <div onclick="toggleModal('deleteFaskesModal')" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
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
                        <h3 class="text-lg font-display font-bold text-[var(--ink)]" id="delete-faskes-title">Hapus data faskes?</h3>
                        <p class="text-sm text-slate-500 mt-1.5">
                            Kamu akan menghapus <strong id="delete_faskes_nama" class="text-[var(--ink)]"></strong>. Tindakan ini tidak bisa dibatalkan.
                        </p>
                    </div>
                </div>
            </div>
            <div class="px-6 pb-6 flex justify-end gap-3">
                <button type="button" onclick="toggleModal('deleteFaskesModal')"
                    class="px-4 py-2 border border-[var(--line)] text-slate-500 rounded-xl text-sm font-medium hover:bg-slate-50 transition-colors">
                    Batal
                </button>
                <form id="deleteFaskesForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-medium shadow-sm transition-colors">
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
    faskesMap = L.map('faskesPickerMap').setView([-7.777, 113.315], 10);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(faskesMap);

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');

    function updateMarkerFromInputs() {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);
        if (isNaN(lat) || isNaN(lng)) return;
        const latlng = L.latLng(lat, lng);
        if (faskesMarker) faskesMarker.setLatLng(latlng);
        else faskesMarker = L.marker(latlng).addTo(faskesMap);
        faskesMap.setView(latlng, 14);
    }

    latInput.addEventListener('input', updateMarkerFromInputs);
    lngInput.addEventListener('input', updateMarkerFromInputs);
    faskesMap.on('click', function (e) {
        latInput.value = e.latlng.lat.toFixed(6);
        lngInput.value = e.latlng.lng.toFixed(6);
        updateMarkerFromInputs();
    });
}

function initEditMap() {
    editMap = L.map('editMap').setView([-7.777, 113.315], 10);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(editMap);

    const latInput = document.getElementById('edit_latitude');
    const lngInput = document.getElementById('edit_longitude');

    function updateEditMarker() {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);
        if (isNaN(lat) || isNaN(lng)) return;
        const latlng = L.latLng(lat, lng);
        if (editMarker) editMarker.setLatLng(latlng);
        else editMarker = L.marker(latlng).addTo(editMap);
        editMap.setView(latlng, 14);
    }

    latInput.addEventListener('input', updateEditMarker);
    lngInput.addEventListener('input', updateEditMarker);
    editMap.on('click', function (e) {
        latInput.value = e.latlng.lat.toFixed(6);
        lngInput.value = e.latlng.lng.toFixed(6);
        updateEditMarker();
    });

    updateEditMarker();
}

function toggleModal(modalId) {
    const modal = document.getElementById(modalId);

    if (modal.classList.contains('hidden')) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        if (modalId === 'faskesModal') {
            if (!faskesMap) setTimeout(initFaskesMap, 50);
            else setTimeout(() => faskesMap.invalidateSize(), 50);
        }

        if (modalId === 'editFaskesModal') {
            setTimeout(() => {
                if (!editMap) {
                    initEditMap();
                } else {
                    editMap.invalidateSize();
                    const lat = parseFloat(document.getElementById('edit_latitude').value);
                    const lng = parseFloat(document.getElementById('edit_longitude').value);
                    if (!isNaN(lat) && !isNaN(lng)) {
                        const latlng = L.latLng(lat, lng);
                        if (editMarker) editMarker.setLatLng(latlng);
                        else editMarker = L.marker(latlng).addTo(editMap);
                        editMap.setView(latlng, 14);
                    }
                }
            }, 50);
        }
    } else {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}

function openEditFaskesModal(id, nama, jenis, kecamatanId, tenagaMedis, lat, lng) {
    document.getElementById('edit_nama_faskes').value = nama;
    document.getElementById('edit_jenis').value = jenis;
    document.getElementById('edit_kecamatan_id').value = kecamatanId;
    document.getElementById('edit_jumlah_tenaga_medis').value = tenagaMedis;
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
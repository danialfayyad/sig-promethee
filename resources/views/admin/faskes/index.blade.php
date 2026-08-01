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

    <button onclick="toggleModal('faskesModal')"
        class="inline-flex items-center gap-2 bg-[var(--teal)] hover:bg-[var(--teal)]/90 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Tambah Data
    </button>
</div>

<form method="GET" class="mb-6">
    <div class="relative">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari fasilitas kesehatan..."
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
                        <td class="p-4 font-mono-data text-xs text-slate-500">{{ $item->latitude }}</td>
                        <td class="p-4 font-mono-data text-xs text-slate-500">{{ $item->longitude }}</td>
                        <td class="p-4 text-center">
                            <span class="text-slate-400 text-xs">---</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400">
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

                <div class="relative flex py-1 items-center">
                    <div class="flex-grow border-t border-[var(--line)]"></div>
                    <span class="flex-shrink mx-4 text-slate-400 text-xs uppercase font-mono-data">Atau Input Manual</span>
                    <div class="flex-grow border-t border-[var(--line)]"></div>
                </div>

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
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">Kecamatan Wilayah</label>
                        <select name="kecamatan_id" class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] transition-all">
                            @foreach($kecamatans as $k)
                                <option value="{{ $k->id }}">{{ $k->WADMKC }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">Latitude (Garis Lintang)</label>
                            <input type="text" name="latitude" required placeholder="Contoh: -7.78291"
                                class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] font-mono-data text-xs transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1.5">Longitude (Garis Bujur)</label>
                            <input type="text" name="longitude" required placeholder="Contoh: 113.4182"
                                class="w-full bg-white border border-[var(--line)] rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-[var(--teal)] focus:ring-1 focus:ring-[var(--teal)] font-mono-data text-xs transition-all">
                        </div>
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

<script>
    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Kunci scroll halaman utama saat modal buka
        } else {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto'; // Aktifkan kembali scroll halaman utama
        }
    }
</script>

@endsection
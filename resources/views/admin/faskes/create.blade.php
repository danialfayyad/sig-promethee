@extends('admin.layouts.app')

@section('title','Tambah Fasilitas')

@section('content')

<h1 class="text-3xl font-bold mb-6">

Tambah Fasilitas Kesehatan

</h1>

<div class="bg-white rounded-xl border p-5 mb-8">

    <h2 class="font-bold text-lg mb-4">
        Import Data CSV
    </h2>

    <form
        action="{{ route('admin.faskes.import') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="flex gap-3">

            <input
                type="file"
                name="csv_file"
                accept=".csv"
                required
                class="border rounded-lg p-2 flex-1">

            <button
                class="bg-blue-600 text-white px-5 rounded-lg">

                Upload CSV

            </button>

        </div>

    </form>

</div>

<form
action="{{ route('admin.faskes.store') }}"
method="POST">

@csrf

<div class="grid grid-cols-2 gap-6">

<div>

<label>Nama</label>

<input
name="nama_faskes"
class="w-full border rounded-lg p-3 mt-2"
required>

</div>

<div>

<label>Jenis</label>

<select
name="jenis"
class="w-full border rounded-lg p-3 mt-2">

<option>Rumah Sakit Umum</option>

<option>Puskesmas</option>

<option>Klinik Utama</option>

<option>Klinik Pratama</option>

</select>

</div>

<div class="col-span-2">

<label>Kecamatan</label>

<select
name="kecamatan_id"
class="w-full border rounded-lg p-3 mt-2">

@foreach($kecamatans as $k)

<option value="{{ $k->id }}">

{{ $k->WADMKC }}

</option>

@endforeach

</select>

</div>

<div>

<label>Latitude</label>

<input
id="latitude"
name="latitude"
readonly
class="w-full border rounded-lg p-3 mt-2">

</div>

<div>

<label>Longitude</label>

<input
id="longitude"
name="longitude"
readonly
class="w-full border rounded-lg p-3 mt-2">

</div>

<div class="col-span-2">

<label>Pilih Lokasi pada Peta</label>

<div
id="map"
class="h-[500px] rounded-xl border mt-3">

</div>

</div>

<div class="col-span-2">

<button
class="bg-teal-600 text-white px-8 py-3 rounded-xl">

Simpan

</button>

</div>

</div>

</form>
@vite('resources/js/admin/create-faskes.js')
@endsection
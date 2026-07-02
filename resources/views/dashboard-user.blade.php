<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard SIG</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="bg-slate-100">

{{-- Navbar --}}
<nav class="bg-white shadow fixed w-full top-0 z-50">

    <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">

        <h1 class="text-xl font-bold text-blue-600">

            SIG PROMETHEE

        </h1>

        <div class="space-x-8">

            <a href="/" class="hover:text-blue-600">

                Beranda

            </a>

            <a href="/dashboard"
                class="font-semibold text-blue-600">

                Dashboard

            </a>

            <a href="/login"
                class="px-4 py-2 rounded-lg bg-blue-600 text-white">

                Login Admin

            </a>

        </div>

    </div>

</nav>

<div class="h-16"></div>

{{-- HEADER --}}
<section class="py-10">

    <div class="max-w-7xl mx-auto px-6">

        <h1 class="text-4xl font-bold">

            Dashboard Interaktif

        </h1>

        <p class="text-gray-500 mt-2">

            Sistem Informasi Geografis Fasilitas Kesehatan Kabupaten Probolinggo

        </p>

    </div>

</section>

{{-- STATISTIK --}}
<section>

<div class="max-w-7xl mx-auto px-6">

<div class="grid grid-cols-2 md:grid-cols-5 gap-5">

<div class="bg-white rounded-xl shadow p-5">

<p>Total Kecamatan</p>

<h2
id="totalKecamatan"
class="text-3xl font-bold text-blue-600">

0

</h2>

</div>

<div class="bg-white rounded-xl shadow p-5">

<p>Total Faskes</p>

<h2
id="totalFaskes"
class="text-3xl font-bold text-green-600">

0

</h2>

</div>

<div class="bg-white rounded-xl shadow p-5">

<p>Rumah Sakit</p>

<h2
id="rumahSakit"
class="text-3xl font-bold text-red-600">

0

</h2>

</div>

<div class="bg-white rounded-xl shadow p-5">

<p>Puskesmas</p>

<h2
id="puskesmas"
class="text-3xl font-bold text-green-600">

0

</h2>

</div>

<div class="bg-white rounded-xl shadow p-5">

<p>Klinik</p>

<h2
id="klinik"
class="text-3xl font-bold text-orange-500">

0

</h2>

</div>

</div>

</div>

</section>

{{-- MAP --}}
<section class="py-8">

<div class="max-w-7xl mx-auto px-6">

<div class="grid lg:grid-cols-4 gap-6">

<div class="lg:col-span-2">

<div class="bg-white rounded-xl shadow overflow-hidden">

<div
id="map"
class="h-[650px]">

</div>

<div
id="loadingMap"
class="absolute">

</div>

</div>

</div>

{{-- Kecamatan --}}

<div
class="bg-white rounded-xl shadow p-6">

<h2
class="text-xl font-bold mb-6">

Informasi Kecamatan

</h2>

<table class="w-full">

<tr>

<td>Nama</td>

<td
id="infoNama">

-

</td>

</tr>

<tr>

<td>Penduduk</td>

<td
id="infoPenduduk">

-

</td>

</tr>

<tr>

<td>Kepadatan</td>

<td
id="infoKepadatan">

-

</td>

</tr>

<tr>

<td>Jumlah Faskes</td>

<td
id="infoFaskes">

-

</td>

</tr>

<tr>

<td>Tenaga Medis</td>

<td
id="infoTenaga">

-

</td>

</tr>

<tr>

<td>Prioritas</td>

<td
id="infoPrioritas">

Belum dihitung

</td>

</tr>

</table>

</div>

{{-- FASKES --}}

<div
class="bg-white rounded-xl shadow p-6">

<h2
class="text-xl font-bold mb-6">

Informasi Fasilitas Kesehatan

</h2>

<table class="w-full">

<tr>

<td>Nama</td>

<td
id="fNama">

-

</td>

</tr>

<tr>

<td>Jenis</td>

<td
id="fJenis">

-

</td>

</tr>

<tr>

<td>Kecamatan</td>

<td
id="fKecamatan">

-

</td>

</tr>

<tr>

<td>Latitude</td>

<td
id="fLat">

-

</td>

</tr>

<tr>

<td>Longitude</td>

<td
id="fLng">

-

</td>

</tr>

</table>

</div>

</div>

</div>

</section>

<footer
class="bg-white border-t mt-10">

<div
class="max-w-7xl mx-auto py-6 px-6 text-center text-gray-500">

© 2026 SIG PROMETHEE Kabupaten Probolinggo

</div>

</footer>

</body>

</html>
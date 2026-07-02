<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Fasilitas Kesehatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style> #map { height: 400px; border-radius: 0.5rem; z-index: 10; } </style>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-md overflow-hidden flex flex-col md:flex-row">
        
        <div class="w-full md:w-1/2 p-8 border-r border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Input Data Faskes</h2>
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form action="/faskes/simpan" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Fasilitas Kesehatan</label>
                    <input type="text" name="nama_faskes" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Faskes</label>
                    <select name="jenis" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
                        <option value="Rumah Sakit Umum">Rumah Sakit Umum</option>
                        <option value="Puskesmas">Puskesmas</option>
                        <option value="Klinik Utama">Klinik Utama</option>
                        <option value="Klinik Pratama">Klinik Pratama</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kecamatan</label>
                    <select name="kecamatan_id" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
                        <option value="">Pilih Kecamatan...</option>
                        @foreach($kecamatans as $kecamatan)
                            <option value="{{ $kecamatan->id }}">{{ $kecamatan->WADMKC }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-4 mb-6">
                    <div class="w-1/2">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Latitude</label>
                        <input type="text" id="latitude" name="latitude" class="w-full px-3 py-2 border rounded-lg bg-gray-50" readonly required>
                    </div>
                    <div class="w-1/2">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Longitude</label>
                        <input type="text" id="longitude" name="longitude" class="w-full px-3 py-2 border rounded-lg bg-gray-50" readonly required>
                    </div>
                </div>
                <p class="text-sm text-red-500 mb-4">*Silakan klik area pada peta di samping untuk mengisi kordinat.</p>

                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700">
                    Simpan Data
                </button>
            </form>
        </div>

        <div class="w-full md:w-1/2 p-6 bg-gray-50">
            <h3 class="text-lg font-bold text-gray-700 mb-3">Tentukan Lokasi (Klik Peta)</h3>
            <div id="map"></div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        var map = L.map('map').setView([-7.7770, 113.3155], 10);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        var currentMarker = null;

        // Event saat peta diklik
        map.on('click', function(e) {
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            // Masukkan nilai ke form
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            // Pindahkan/buat marker baru
            if (currentMarker) {
                map.removeLayer(currentMarker);
            }
            currentMarker = L.marker([lat, lng]).addTo(map);
        });
    </script>
</body>
</html>
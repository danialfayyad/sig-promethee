# SIG PROMETHEE II — Kabupaten Probolinggo

Sistem Informasi Geografis (SIG) dan Sistem Pendukung Keputusan metode **PROMETHEE II** untuk memetakan sebaran fasilitas kesehatan serta menentukan peringkat prioritas peningkatan fasilitas kesehatan di **24 kecamatan Kabupaten Probolinggo**.

## Tech Stack

- **Backend**: Laravel 13 (PHP 8.4+), PostgreSQL + PostGIS (`clickbar/laravel-magellan`), Maatwebsite Excel, Laravel Breeze
- **Frontend**: Blade, Tailwind CSS 3, Vite 8, Alpine.js, Leaflet + `leaflet.markercluster`
- **Tooling**: PHPUnit 12, Laravel Pint

## Kriteria PROMETHEE II

Konfigurasi bobot dan arah berada di `config/promethee.php` (override via `.env`, lihat `docs/bobot-promethee-dinkes.md`):

| Kode | Kriteria | Arah | Sumber Data | Bobot Default |
|------|----------|------|-------------|---------------|
| C1 | Jumlah Penduduk | `benefit` | `kecamatan.jumlah_penduduk` | 0.20 |
| C2 | Kepadatan Penduduk | `benefit` | `kecamatan.kepadatan_penduduk` | 0.15 |
| C3 | Jumlah Fasilitas Kesehatan | `cost` | `COUNT(fasilitas_kesehatan)` | 0.25 |
| C4 | Jumlah Tenaga Medis | `cost` | `SUM(fasilitas_kesehatan.jumlah_tenaga_medis)` | 0.20 |
| C5 | Aksesibilitas Wilayah | `benefit` | `kriteria_penilaian.aksesibilitas` | 0.20 |

## Menjalankan Secara Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# Sesuaikan DB_CONNECTION=pgsql + PostGIS pada .env
php artisan migrate
npm run build
composer dev
```

## Pengujian & Linting

```bash
composer test      # Menjalankan PHPUnit pada SQLite :memory:
composer lint      # Cek format kode PHP (Laravel Pint)
npm run build      # Build aset frontend via Vite
```

## Panduan AI / Vibe Coding

- Baca `AGENTS.md` (aturan arsitektur, schema source-of-truth, dan kompatibilitas PostGIS vs SQLite test).
- Baca `DESIGN.md` sebelum mengubah antarmuka agar palet warna, tipografi, dan layout tetap konsisten.

## Catatan / Backlog Pengembangan

1. Form evaluasi UAT (Google Form) untuk validasi pengguna.
2. Penambahan identitas/logika logo aplikasi.
3. Penyempurnaan responsivitas di seluruh halaman (termasuk bottom navbar mobile).
4. Konsistensi desain sesuai `DESIGN.md` (menghindari UI generik).
5. Referensi alur dan fitur dari aplikasi SIG kesehatan sejenis.

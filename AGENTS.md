# AGENTS.md

## Project

- **SIG PROMETHEE II — Kabupaten Probolinggo**: Geographic Information System and Decision Support System (SPK) for ranking healthcare facility improvement priorities across 24 subdistricts (*kecamatan*).
- **Backend**: Laravel 13 (`php` ^8.4), PostgreSQL + PostGIS (`clickbar/laravel-magellan`), Laravel Breeze auth, `maatwebsite/excel` for CSV/Excel import.
- **Frontend**: Blade views, Tailwind CSS 3 (`@tailwindcss/forms`), Vite 8 (`laravel-vite-plugin`), Alpine.js, Leaflet + `leaflet.markercluster`.

## Package Managers

- PHP dependencies: `composer` (`composer.lock`).
- JS dependencies: `npm` (`package-lock.json`).

## Commands

```bash
# Development (server, queue, logs, Vite HMR concurrently)
composer dev

# Frontend assets
npm run dev
npm run build

# Automated tests (uses SQLite :memory: via phpunit.xml)
composer test
php artisan test

# PHP style check / auto-fix (Laravel Pint)
composer lint
composer lint:fix
```

## Architecture & Key Files

- **PROMETHEE II engine**: `app/Services/PrometheeService.php` & `config/promethee.php` (reference docs: `docs/bobot-promethee-dinkes.md`).
- **Routes**:
  - `routes/web.php`: public home (`/`), redirect `/dashboard` -> `/peringkat`, profile routes.
  - `routes/sig.php`: public ranking (`/peringkat`), kecamatan detail (`/kecamatan/{id}`), JSON/GeoJSON APIs (`/api/dashboard`, `/api/kecamatan/{id}`, `/api/geojson-probolinggo`, `/api/faskes-data`, `/api/faskes/{id}`).
  - `routes/admin.php`: `auth`, `verified`, `is_admin` (`EnsureIsAdmin`) — dashboard, faskes CRUD + CSV/OSM import, kecamatan management, kriteria accessibility edit, PROMETHEE recalculation (`POST /admin/promethee/hitung`).
  - `routes/auth.php`: Laravel Breeze authentication routes.
- **Frontend JS**:
  - `resources/js/app.js`: bootstraps Alpine, `initSIG()` (`#map`), `loadDashboard()` (`#totalKecamatan`), and `loadAdminMap()` (`#dashboardMap`).
  - `resources/js/maps/`: Leaflet setup (`map.js`), choropleth kecamatan polygons & search (`kecamatan.js`), clustered facility markers & filters (`faskes.js`), legends (`controls.js`), color scales (`style.js`).
- **UI Layouts & Design Tokens**:
  - `DESIGN.md` & `tailwind.config.js` define the Mint/Teal/Coral palette (`mint`, `paper`, `ink`, `ink-soft`, `teal`, `teal-dark`, `teal-light`, `coral`, `amber`, `leaf`, `sky`, `line`) and fonts (`Space Grotesk` `font-display`, `Inter` `font-sans`, `JetBrains Mono` `font-mono-data`).
  - Public layout: `resources/views/layouts/app-public.blade.php` (`partials/navbar.blade.php`, `partials/bottom-nav.blade.php`, `partials/footer.blade.php`).
  - Admin layout: `resources/views/admin/layouts/app.blade.php` (CRUD uses modals inside `index.blade.php` views).

## Data Model & Source of Truth

- `kecamatan`: primary name column is `WADMKC` (plus `NAMOBJ`, `geom` MultiPolygon, `jumlah_penduduk`, `kepadatan_penduduk`).
- `fasilitas_kesehatan`: `nama_faskes`, `jenis` (`Rumah Sakit Umum`, `Puskesmas`, `Klinik Utama`, `Klinik Pratama`), `kecamatan_id`, `jumlah_tenaga_medis`, `latitude`, `longitude`, `geom` Point.
- `kriteria_penilaian`: only stores manual `aksesibilitas` (km); derived columns were dropped in migration `2026_08_08_061516`. Always compute `jumlah_faskes` (`COUNT`) and `jumlah_tenaga_medis` (`SUM`) live from `fasilitas_kesehatan`, and population metrics from `kecamatan`.
- `hasil_promethee`: stores `leaving_flow`, `entering_flow`, `net_flow`, `peringkat`.

## Boundaries & Vibe-Coding Rules

- **PostGIS vs SQLite test compatibility**: Local/production runs on PostgreSQL + PostGIS, while `phpunit.xml` runs tests on SQLite `:memory:`. Never introduce unguarded PostgreSQL/PostGIS raw SQL (`ST_SetSRID`, `ST_MakePoint`, `ST_AsGeoJSON`, `ST_Contains`, `ILIKE`, `geometry(...)` DDL) without checking `DB::getDriverName() === 'pgsql'` or providing a non-pgsql fallback.
- **PROMETHEE weights**: Do not alter default criteria weights or directions in `config/promethee.php` without explicit user approval (see `docs/bobot-promethee-dinkes.md`).
- **Vite vs Tailwind CDN**: Never add a Tailwind CDN `<script>` to Blade layouts; Tailwind is compiled via Vite (`tailwind.config.js` + `resources/css/app.css`).
- **Route ordering**: Keep `DELETE /admin/faskes/hapus-semua` declared before `Route::resource('faskes', ...)` in `routes/admin.php`.
- **Verification**:
  - After PHP edits: run `php artisan test` (and `php vendor/bin/pint --test` on changed files).
  - After Blade/CSS/JS edits: run `npm run build` and verify no missing Tailwind tokens or broken routes.

## Comment Style

- Never place comments on the first two lines of a source file (after `<?php` in PHP, start with `namespace`/`use`/declarations).
- Prefer concise section headings such as `// ── Constants ──` for major sections so files remain easy to scan.
- Use docblocks only when an API, intent, edge case, or constraint needs explanation; do not restate the code.

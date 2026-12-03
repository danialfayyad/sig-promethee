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

## Skill Routing

Before editing code, load the matching project skill `SKILL.md` based on the task scope (in addition to `antislop` rules below for UI/copy/comments):

| Task / File Scope | Skills to Load |
|---|---|
| Laravel controllers, models, routes, requests, services (`app/`, `routes/`) | `.agents/skills/laravel-best-practices/SKILL.md`, `.agents/skills/spatie-laravel-php/SKILL.md` |
| Spatial columns, PostGIS functions, GeoJSON, SRID/GiST (`geom`, `ST_*`) | `.agents/skills/postgis/SKILL.md`, `.agents/skills/design-postgis-tables/SKILL.md` (keep SQLite test fallback) |
| PostgreSQL schema, migrations, query tuning, indexes | `.agents/skills/postgres-patterns/SKILL.md` |
| Blade views, CSS, Tailwind, responsive layout (`resources/views/`, `DESIGN.md`) | `DESIGN.md` + `.agents/skills/antislop/SKILL.md` (+ relevant `antislop-*` & `.agents/skills/frontend-design/SKILL.md`, preserving `DESIGN.md` palette/fonts) |
| Test-first features or bugfixes (`tests/`) | `.agents/skills/tdd/SKILL.md` (when requested or building new core logic) |

<!-- antislop:start -->
## antislop
For UI, copy, people, mobile layout, code comments, or a pixel clone from a reference, read these installed skill files directly (use these paths even if a same-named global skill exists):
- Core filter, always on: `antislop`: `.agents/skills/antislop/SKILL.md`
- UI / visual: `antislop-ui`: `.agents/skills/antislop-ui/SKILL.md`
- Copy & text: `antislop-copywriting`: `.agents/skills/antislop-copywriting/SKILL.md`
- People: `antislop-human`: `.agents/skills/antislop-human/SKILL.md`
- Mobile / responsive: `antislop-layoutmobile`: `.agents/skills/antislop-layoutmobile/SKILL.md`
- Code comments: `antislop-code`: `.agents/skills/antislop-code/SKILL.md`
- Pixel clone or measured design spec: `antislop-pixel`: `.agents/skills/antislop-pixel/SKILL.md`
Before starting, follow the core's "Two Usage Modes" section in strict order: explicit session instruction first, then global preference, then ask. A session instruction always wins. For a resolved mode, say `antislop active: <mode> (session override).` or `antislop active: <mode> (global preference).` once before presenting findings or making edits, using the actual mode and source. Acknowledging the user's request without naming the source does not replace this notice.
Only an explicit choice of antislop during or after selects a session mode. A request to review, audit, or avoid file edits does not select a mode; read the global preference in that case. Another skill's mode does not select antislop's mode.
If the mode is unresolved, ask during/after and end the response; wait for the answer before any UI review, planning, or concept. For read-only tasks, put the active-mode notice only at the start of the final answer, never in progress messages. For editing tasks, announce before the first edit and omit it from the final answer.
To update antislop later: `npx antislop-ai --update`, or run `npx antislop-ai` and pick Overwrite them.
<!-- antislop:end -->

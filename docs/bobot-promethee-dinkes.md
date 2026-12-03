# Validasi Bobot PROMETHEE — Dinas Kesehatan Kabupaten Probolinggo

Gunakan dokumen ini sebagai bahan diskusi / FGD dengan Dinkes. Jangan ubah bobot sepihak tanpa tanda tangan pembimbing & Dinkes.

## 1. Daftar Kriteria

| Kode | Kriteria              | Arah     | Sumber Data                              | Bobot Default | Rencana Bobot Dinkes |
|------|-----------------------|----------|------------------------------------------|---------------|----------------------|
| C1   | Jumlah Penduduk       | benefit ↑ | kecamatan.jumlah_penduduk                 | 0.20          |                      |
| C2   | Kepadatan Penduduk    | benefit ↑ | kecamatan.kepadatan_penduduk              | 0.15          |                      |
| C3   | Jumlah Fasilitas Kes. | cost ↓   | COUNT faskes per kecamatan (live)        | 0.25          |                      |
| C4   | Jumlah Tenaga Medis   | cost ↓   | SUM faskes.jumlah_tenaga_medis (live)    | 0.20          |                      |
| C5   | Aksesibilitas         | benefit ↑ | kriteria_penilaian.aksesibilitas (km)    | 0.20          |                      |

> benefit = semakin besar semakin prioritas (padat/jauh = butuh faskes)
> cost    = semakin kecil semakin prioritas (faskes/nakes sedikit = prioritas)
> Total bobot harus 1.0

## 2. Cara Validasi (pilih salah satu)

### Opsi A — Pembobotan Langsung (paling cepat)
Minta Kabid Yankes / Kasie Perencanaan mengisi kolom "Rencana Bobot Dinkes" di tabel atas
sampai total = 1.0, lalu tanda tangan.

### Opsi B — AHP (lebih akademik, cocok untuk lampiran skripsi)
1. Buat matriks perbandingan berpasangan 5×5 (skala Saaty 1–9).
2. Minta 2–3 pejabat Dinkes mengisi kuesioner AHP.
3. Hitung eigen vector → bobot, cek CR < 0.1.
4. Masukkan bobot hasil AHP ke .env.

Template kuesioner AHP: buat Google Form dengan pertanyaan
"Menurut Anda, mana lebih penting: Jumlah Penduduk vs Jumlah Faskes? (1=sama penting, 9=sangat lebih penting)"

## 3. Cara Menerapkan Bobot Baru

Edit file `.env`:

```
PROMETHEE_W_PENDUDUK=0.25
PROMETHEE_W_KEPADATAN=0.10
PROMETHEE_W_FASKES=0.30
PROMETHEE_W_NAKES=0.20
PROMETHEE_W_AKSES=0.15
```

Lalu di admin: Dashboard → Hitung Ulang PROMETHEE (atau Admin → PROMETHEE → Hitung Ulang).
Hasil di /peringkat dan peta akan otomatis ter-update.

## 4. Checklist Pertemuan Dinkes

- [ ] Surat pengantar kampus + surat izin penelitian
- [ ] Print tabel kriteria + peta choropleth terbaru
- [ ] Minta data pembanding: jumlah penduduk BPS, data nakes Dinkes (untuk validasi)
- [ ] Catat nama & jabatan narasumber (untuk Bab 3 Metodologi)
- [ ] Foto + berita acara (untuk lampiran UAT)
- [ ] Tanda tangan persetujuan bobot

## 5. Catatan Teknis

- Fungsi preferensi saat ini: Usual (Tipe I) — P(a,b)=1 jika a lebih baik dari b.
  Jika Dinkes minta threshold (mis. selisih < 500 jiwa dianggap sama), bisa diganti ke V-shape/Level
  dengan ubah `config/promethee.php` → `preference`.
- Semua perhitungan terdokumentasi di `app/Services/PrometheeService.php` — bisa diuji ulang.

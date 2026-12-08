# Daftar Permintaan Data Riil — Dinas Kesehatan Kabupaten Probolinggo

Dokumen ini disiapkan sebagai lampiran surat permohonan data penelitian skripsi:
**"Sistem Informasi Geografis Berbasis PROMETHEE II untuk Pemetaan Prioritas Peningkatan Fasilitas Kesehatan di Kabupaten Probolinggo"** (Danial Fayyad — NIM E41231116, Politeknik Negeri Jember).

---

## 1. Berkas yang Perlu Dibawa Saat ke Dinas Kesehatan

- [ ] Surat pengantar izin penelitian & permohonan data dari Jurusan TI / Politeknik Negeri Jember
- [ ] Fotokopi / PDF Proposal Skripsi yang sudah ditandatangani pengesahannya
- [ ] Dokumen ini (Daftar Rincian Data yang Diminta)
- [ ] Dokumen validasi bobot kriteria: `docs/bobot-promethee-dinkes.md`
- [ ] Contoh cetakan peta awal (`docs/qgis/peta-prioritas-probolinggo.pdf`) sebagai gambaran visual sistem

---

## 2. Daftar Data Riil yang Dibutuhkan

### A. Data Daftar Fasilitas Kesehatan (Faskes Primer & Rujukan) — **WAJIB**
Digunakan untuk pemetaan titik lokasi di SIG, perhitungan **Kriteria C3 (Jumlah Fasilitas Kesehatan)**, serta perhitungan **Kriteria C5 (Aksesibilitas Wilayah)**.

Cakupan fasilitas yang diminta (seluruh 24 kecamatan di Kabupaten Probolinggo, data terbaru 2025/2026):
1. **Puskesmas** (33 unit — untuk verifikasi silang dengan data yang sudah ada)
2. **Rumah Sakit** (RSUD dan RS Swasta di wilayah Kabupaten Probolinggo)
3. **Klinik Utama** (yang aktif beroperasi)
4. **Klinik Pratama** (yang aktif beroperasi)
5. **Puskesmas Pembantu (Pustu)** *(opsional namun sangat dianjurkan jika daftar alamat/desanya tersedia)*

**Kolom yang diminta (format Excel/CSV/PDF):**

| No | Kolom | Keterangan | Wajib? |
|---|---|---|---|
| 1 | Nama Fasilitas Kesehatan | Nama resmi faskes (mis. RSUD Waluyo Jati, Klinik Pratama X, Pustu Y) | Wajib |
| 2 | Jenis Fasilitas | Puskesmas / Rumah Sakit Umum / Klinik Utama / Klinik Pratama / Pustu | Wajib |
| 3 | Kecamatan | Nama kecamatan administratif (24 kecamatan Kab. Probolinggo) | Wajib |
| 4 | Desa / Alamat Lengkap | Dibutuhkan untuk validasi koordinat akurat di Google Maps / QGIS | Wajib |
| 5 | Status Operasional | Aktif / Tidak Aktif (agar hanya faskes aktif yang dihitung) | Dianjurkan |
| 6 | Koordinat (Latitude, Longitude) | Jika Dinkes sudah memiliki data koordinat / kode faskes Kemenkes | Opsional |
| 7 | Puskesmas Induk *(khusus Pustu)* | Nama Puskesmas induk yang menaungi Pustu tersebut | Jika ada Pustu |

---

### B. Data Jumlah Tenaga Medis / Tenaga Kesehatan — **WAJIB**
Digunakan untuk perhitungan **Kriteria C4 (Jumlah Tenaga Medis)** per kecamatan.

**Yang diminta:**
1. Jumlah tenaga medis/kesehatan **per fasilitas kesehatan** (atau minimal **rekap per kecamatan** jika data per klinik tidak tersedia).
2. Rincian kategori yang dicatat agar definisinya konsisten di Bab 3 & Bab 4 Skripsi:
   - **Dokter Umum**
   - **Dokter Gigi**
   - **Dokter Spesialis** *(khusus RS / Klinik Utama, jika ada)*
   - **Bidan**
   - **Perawat**
   - *(Opsional: Tenaga Kefarmasian / Gizi / Kesmas — tanyakan apakah Dinkes biasa memasukkan ini ke total "tenaga kesehatan" atau memisahkan "tenaga medis" khusus dokter + perawat + bidan)*

> **Konfirmasi Penting ke Staf Dinkes:**
> Tanyakan secara eksplisit: *"Apakah jumlah tenaga medis di Pustu / Ponkesdes sudah digabung dalam laporan Puskesmas induk, atau dicatat terpisah?"*
> Catat jawabannya agar tidak terjadi penghitungan ganda (*double counting*) saat data dimasukkan ke aplikasi.

---

### C. Dokumen Profil Kesehatan Kabupaten Probolinggo Terbaru (2025 / 2026) — **DIANJURKAN**
- Format PDF (resmi publikasi Dinas Kesehatan Kab. Probolinggo).
- Berguna untuk:
  - Validasi silang dengan data *Kabupaten Probolinggo Dalam Angka 2026* (BPS),
  - Referensi narasi ketimpangan distribusi faskes & nakes di Bab 1 & Bab 4,
  - Memverifikasi jumlah penduduk/rasio nakes resmi yang dipakai Dinkes.

---

### D. Validasi Bobot 5 Kriteria PROMETHEE II — **WAJIB (Untuk Bab 3 & 4)**
Minta masukan/persetujuan dari **Kabid Yankes / Kasie Perencanaan / Staf Perencanaan Dinkes** terhadap bobot 5 kriteria (total = `1,00`):

| Kode | Kriteria | Sifat | Bobot Awal | Bobot Hasil Diskusi Dinkes |
|---|---|---|---|---|
| C1 | Jumlah Penduduk | Benefit (makin tinggi = makin prioritas) | 0,20 | ............ |
| C2 | Kepadatan Penduduk | Benefit (makin padat = makin prioritas) | 0,15 | ............ |
| C3 | Jumlah Fasilitas Kesehatan | Cost (makin sedikit = makin prioritas) | 0,25 | ............ |
| C4 | Jumlah Tenaga Medis | Cost (makin sedikit = makin prioritas) | 0,20 | ............ |
| C5 | Aksesibilitas Wilayah (jarak km) | Benefit (makin jauh = makin prioritas) | 0,20 | ............ |
| | **Total** | | **1,00** | **1,00** |

**Catat untuk dokumentasi Bab 3 & Lampiran:**
- Nama lengkap & jabatan narasumber
- Tanggal diskusi / validasi
- Tanda tangan lembar persetujuan bobot & foto dokumentasi (bila diizinkan)

---

### E. Konfirmasi Calon Responden UAT (Kuesioner SUS) — **Untuk Tahap Akhir**
Sesuai Subbab 3.8.4 Proposal Skripsi, saat aplikasi selesai Anda membutuhkan **minimal 3 staf Dinkes** (bagian perencanaan / pelayanan kesehatan / SDK) untuk:
1. Mencoba langsung aplikasi (melihat peta, detail kecamatan, tabel peringkat).
2. Mengisi kuesioner *System Usability Scale* (SUS — 10 pernyataan singkat skala 1–5, ±5 menit).

Tanyakan sekalian saat kunjungan pertama siapa kontak PIC yang bisa dihubungi kembali pada tahap pengujian akhir.

---

## 3. Format Template CSV Siap Import ke Aplikasi

Jika staf Dinkes bersedia mengirim file Excel/CSV, format kolom paling mudah untuk langsung diimpor ke aplikasi SIG PROMETHEE (`Admin → Fasilitas Kesehatan → Import CSV`) adalah:

```csv
nama_faskes,jenis,kecamatan,jumlah_tenaga_medis,latitude,longitude
RSUD Waluyo Jati,Rumah Sakit Umum,Kraksaan,210,-7.760120,113.413450
Klinik Pratama Contoh,Klinik Pratama,Paiton,12,-7.712340,113.524560
Pustu Contoh,Puskesmas Pembantu,Sukapura,0,-7.912340,113.045670
```

> Catatan: Kolom `latitude` dan `longitude` boleh kosong dulu dari Dinkes asalkan **alamat/desa lengkap** tersedia — koordinat dapat dilengkapi dan diaudit spasial di QGIS sebelum diimpor ke aplikasi.

---

## 4. Ringkasan Pertanyaan Singkat Saat Bertemu Pihak Dinkes

1. Apakah tersedia daftar faskes aktif terbaru (RS, Klinik Utama, Klinik Pratama, dan Pustu) beserta alamat/desanya di 24 kecamatan?
2. Untuk data tenaga medis per kecamatan/faskes, kategori apa saja yang termasuk (dokter umum, dokter gigi, bidan, perawat, atau seluruh tenaga kesehatan)?
3. Apakah tenaga medis di Puskesmas Pembantu (Pustu) sudah termasuk dalam data Puskesmas induk atau tercatat terpisah?
4. Menurut sudut pandang perencanaan Dinkes, apakah bobot awal 5 kriteria (0,20 / 0,15 / 0,25 / 0,20 / 0,20) sudah sesuai atau ada kriteria yang perlu diberi bobot lebih besar?
5. Saat sistem selesai nanti, apakah berkenan melibatkan minimal 3 staf terkait untuk uji coba singkat (UAT / SUS)?

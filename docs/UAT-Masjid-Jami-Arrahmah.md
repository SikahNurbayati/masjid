# Lampiran UAT — Sistem Informasi Pengelolaan Masjid Jami Arrahmah

**Versi:** 2.0 (termasuk peran Panitia Pembangunan)  
**URL produksi:** `https://masjidjamiarrahmah.app`  
**Panel admin:** `https://masjidjamiarrahmah.app/admin` (atau path panel yang dikonfigurasi)

---

## A. Informasi Umum

| Item | Keterangan |
|------|------------|
| **Tujuan UAT** | Memastikan sistem memenuhi kebutuhan pengurus dan jamaah sesuai peran akses |
| **Metode** | User Acceptance Testing (UAT): skenario fungsi + kuesioner Likert |
| **Lingkungan uji** | Desktop (≥1280px) & mobile (390–1024px); browser Chrome & Safari |
| **Peran panel** | Administrator Penuh, Admin Konten, Admin Keuangan, **Panitia Pembangunan** |
| **Pengguna publik** | Jamaah (website & push notification) |

**Keterangan status skenario:** ✅ Sesuai · ❌ Tidak Sesuai · ⏳ Belum diuji

**Kategori penilaian kuesioner (skala 1–5):**

| Persentase | Kategori |
|------------|----------|
| 81–100% | Sangat Baik / Diterima |
| 61–80% | Baik |
| 41–60% | Cukup |
| 21–40% | Kurang |
| 0–20% | Sangat Kurang / Tidak Diterima |

---

## B. Akun Penguji

| Peran | Email contoh | Password contoh | Hak akses utama |
|-------|--------------|-----------------|-----------------|
| Administrator Penuh | `admin@masjid.test` | `password` | Semua modul panel |
| Admin Konten | `cms@masjid.test` | `password` | Konten Manajemen & Notifikasi |
| Admin Keuangan | `keuangan@masjid.test` | `password` | Keuangan umum + pembangunan (seluruh modul Keuangan) |
| Panitia Pembangunan | `pembangunan@masjid.test` | `password` | Keuangan pembangunan saja |
| Jamaah | — | — | Website publik & notifikasi |

> **Catatan produksi:** Gunakan akun resmi yang dibuat melalui **Kelola akun** oleh Administrator Penuh. Akun `@masjid.test` hanya untuk lingkungan pengembangan.

---

## C. Use Case Terbaru (setelah penambahan Panitia Pembangunan)

### C.1 Diagram Use Case (ringkas)

```mermaid
flowchart TB
    subgraph Aktor
        AP[Administrator Penuh]
        AC[Admin Konten]
        AK[Admin Keuangan]
        PB[Panitia Pembangunan]
        JM[Jamaah]
    end

    subgraph Panel_Admin
        UC1[Kelola Akun Panel]
        UC2[Kelola Konten Website]
        UC3[Kelola Notifikasi]
        UC4[Kelola Keuangan Umum]
        UC5[Kelola Keuangan Pembangunan]
    end

    subgraph Website_Publik
        UC6[Lihat Informasi Masjid]
        UC7[Donasi Online]
        UC8[Kirim Pesan Kontak]
        UC9[Terima Push Notification]
    end

    AP --> UC1
    AP --> UC2
    AP --> UC3
    AP --> UC4
    AP --> UC5

    AC --> UC2
    AC --> UC3

    AK --> UC4
    AK --> UC5

    PB --> UC5

    JM --> UC6
    JM --> UC7
    JM --> UC8
    JM --> UC9
```

### C.2 Matriks Use Case per Aktor

| ID | Use Case | Aktor | Keterangan |
|----|----------|-------|------------|
| UC-01 | Login panel admin | AP, AC, AK, PB | Akses melalui tombol Sign in di beranda |
| UC-02 | Kelola akun panel | AP | Tambah, ubah peran, hapus akun |
| UC-03 | Kelola konten beranda | AP, AC | Hero, progres pembangunan, ajakan donasi |
| UC-04 | Kelola profil & sejarah | AP, AC | Halaman tentang masjid |
| UC-05 | Kelola halaman donasi | AP, AC | Kategori, target, metode pembayaran |
| UC-06 | Kelola header & navigasi | AP, AC | Logo, menu, identitas situs |
| UC-07 | Kelola kegiatan & jadwal | AP, AC | Pengajian rutin & hari besar |
| UC-08 | Kirim notifikasi manual | AP, AC | Push ke jamaah |
| UC-09 | Kelola pengingat rutin | AP, AC | Pengingat H-1 kegiatan |
| UC-10 | Pengaturan notifikasi | AP, AC | Preferensi push otomatis |
| UC-11 | Ringkasan keuangan umum | AP, AK | Grafik & statistik infaq, yatim, operasional |
| UC-12 | Export laporan keuangan umum | AP, AK | Unduh CSV/Excel periode tertentu |
| UC-13 | Kelola donasi infaq | AP, AK | Data donasi kategori infaq |
| UC-14 | Kelola donasi santunan yatim | AP, AK | Data donasi kategori yatim |
| UC-15 | Kelola pengeluaran operasional | AP, AK | Pengeluaran non-pembangunan |
| UC-16 | Lihat saldo keuangan | AP, AK | Rekap saldo seluruh kategori |
| UC-17 | Ringkasan keuangan pembangunan | AP, AK, PB | Statistik khusus proyek pembangunan |
| UC-18 | Export laporan pembangunan | AP, AK, PB | Unduh rekap donasi & pengeluaran pembangunan |
| UC-19 | Kelola donasi pembangunan | AP, AK, PB | Data donasi kategori pembangunan |
| UC-20 | Kelola pengeluaran pembangunan | AP, AK, PB | Pengeluaran proyek pembangunan |
| UC-21 | Lihat informasi masjid | JM | Beranda, profil, kegiatan |
| UC-22 | Donasi online | JM | Form donasi + bukti transfer wajib |
| UC-23 | Salin nomor rekening donasi | JM | Tombol copy pada metode pembayaran |
| UC-24 | Kirim pesan kontak | JM | Form halaman kontak |
| UC-25 | Terima push notification | JM | Langganan & penerimaan notifikasi |

### C.3 Pembatasan akses peran (untuk skenario keamanan)

| Modul / URL panel | AP | AC | AK | PB |
|-------------------|:--:|:--:|:--:|:--:|
| Kelola akun | ✅ | ❌ | ❌ | ❌ |
| Konten Manajemen | ✅ | ✅ | ❌ | ❌ |
| Notifikasi | ✅ | ✅ | ❌ | ❌ |
| Ringkasan keuangan umum | ✅ | ❌ | ✅ | ❌ |
| Saldo keuangan | ✅ | ❌ | ✅ | ❌ |
| Infaq / Santunan yatim | ✅ | ❌ | ✅ | ❌ |
| Pengeluaran operasional | ✅ | ❌ | ✅ | ❌ |
| Ringkasan pembangunan | ✅ | ❌ | ✅ | ✅ |
| Donasi pembangunan | ✅ | ❌ | ✅ | ✅ |
| Pengeluaran pembangunan | ✅ | ❌ | ✅ | ✅ |

---

## D. Skenario UAT — Administrator Penuh (18 skenario)

| No | ID | Modul | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
|----|-----|-------|-------------|----------|----------------------|--------------|--------|
| 1 | SA-01 | Login | 1. Buka beranda → klik **Sign in**<br>2. Login email & password admin<br>3. Masuk panel | `admin@...` | Berhasil masuk dashboard | | |
| 2 | SA-02 | Dashboard | Periksa widget selamat datang & ringkasan area | — | Muncul: Konten, Keuangan, Notifikasi, Kelola akun | | |
| 3 | SA-03 | Kelola akun | Buat akun **Panitia pembangunan** baru | Nama, email, password | Akun tersimpan dengan peran pembangunan | | |
| 4 | SA-04 | Kelola akun | Edit peran akun uji | Ubah ke Admin konten | Peran berhasil diperbarui | | |
| 5 | SA-05 | Kelola akun | Hapus akun uji (bukan akun sendiri) | — | Akun terhapus | | |
| 6 | SA-06 | Konten | Ubah konten **Beranda** → simpan → cek `/` | Teks hero diubah | Perubahan tampil di beranda | | |
| 7 | SA-07 | Konten | Ubah **Profil & sejarah** → cek `/profile` | 1 field diubah | Perubahan tampil | | |
| 8 | SA-08 | Konten | Ubah **Donasi** (intro, kategori, metode bayar) | 1 metode bayar | Perubahan tampil di `/donation` | | |
| 9 | SA-09 | Konten | Ubah **Header & navigasi** | Nama masjid | Header semua halaman berubah | | |
| 10 | SA-10 | Konten | Ubah **Kegiatan & jadwal** (foto & deskripsi) | 1 kegiatan | Tampil di `/activities` & detail kegiatan | | |
| 11 | SA-11 | Keuangan | Buka **Ringkasan** keuangan umum | — | Statistik & grafik tampil | | |
| 12 | SA-12 | Keuangan | **Export** laporan keuangan umum | Periode 1 bulan | File terunduh & valid | | |
| 13 | SA-13 | Keuangan | Catat **pengeluaran operasional** | Rp 500.000 | Tersimpan & mempengaruhi saldo | | |
| 14 | SA-14 | Keuangan | Tambah donasi **infaq** manual | Rp 100.000 | Tersimpan di kategori infaq | | |
| 15 | SA-15 | Notifikasi | **Kirim notifikasi** manual | Judul & isi | Tercatat / terkirim (jika FCM aktif) | | |
| 16 | SA-16 | Notifikasi | Atur **pengingat rutin** H-1 | 1 kegiatan | Pengaturan tersimpan | | |
| 17 | SA-17 | Notifikasi | **Pengaturan** notifikasi otomatis | — | Pengaturan tersimpan | | |
| 18 | SA-18 | Keamanan | Akses semua modul panel | — | Tidak ada error 403 | | |

---

## E. Skenario UAT — Admin Konten (13 skenario)

| No | ID | Modul | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
|----|-----|-------|-------------|----------|----------------------|--------------|--------|
| 1 | AC-01 | Login | Login akun konten via Sign in beranda | `cms@...` | Berhasil masuk | | |
| 2 | AC-02 | Dashboard | Periksa area dashboard | — | Hanya Konten Manajemen & Notifikasi | | |
| 3 | AC-03 | Keamanan | Akses langsung `/admin/keuangan` | — | Ditolak (403) | | |
| 4 | AC-04 | Keamanan | Akses langsung `/admin/kelola-akun` | — | Ditolak | | |
| 5 | AC-05 | Konten | Ubah beranda → cek website | Teks diubah | Konten beranda berubah | | |
| 6 | AC-06 | Konten | Ubah profil → cek `/profile` | 1 field | Tampil di website | | |
| 7 | AC-07 | Konten | Ubah halaman donasi → cek `/donation` | Judul intro | Halaman donasi berubah | | |
| 8 | AC-08 | Konten | Ubah header & menu navigasi | Label menu | Menu header berubah | | |
| 9 | AC-09 | Konten | Ubah kegiatan rutin / hari besar | Foto & deskripsi | Tampil di `/activities` | | |
| 10 | AC-10 | Notifikasi | Kirim notifikasi kegiatan | Judul & isi | Tercatat / terkirim | | |
| 11 | AC-11 | Notifikasi | Atur pengingat rutin | — | Tersimpan | | |
| 12 | AC-12 | Notifikasi | Ubah pengaturan notifikasi | — | Tersimpan | | |
| 13 | AC-13 | Responsif | Uji `/donation` & `/profile` di mobile 390px | — | Layout rapi, tidak overflow horizontal | | |

---

## F. Skenario UAT — Admin Keuangan (14 skenario)

| No | ID | Modul | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
|----|-----|-------|-------------|----------|----------------------|--------------|--------|
| 1 | AK-01 | Login | Login akun keuangan | `keuangan@...` | Berhasil masuk | | |
| 2 | AK-02 | Dashboard | Periksa area dashboard | — | Modul **Keuangan** (umum + pembangunan) | | |
| 3 | AK-03 | Keamanan | Akses `/admin/konten-manajemen` | — | Ditolak | | |
| 4 | AK-04 | Keamanan | Akses `/admin/notifikasi` | — | Ditolak | | |
| 5 | AK-05 | Keamanan | Akses `/admin/kelola-akun` | — | Ditolak | | |
| 6 | AK-06 | Keuangan | Buka **Ringkasan** keuangan umum | — | Grafik infaq, yatim, operasional tampil | | |
| 7 | AK-07 | Keuangan | Buka **Saldo keuangan** | — | Angka konsisten dengan ringkasan | | |
| 8 | AK-08 | Integrasi | Donasi dari website → cek panel **Infaq** | Donasi Rp 50.000 + bukti | Data muncul dengan sumber website | | |
| 9 | AK-09 | Keuangan | Tambah donasi infaq manual | Rp 200.000 | Tersimpan | | |
| 10 | AK-10 | Keuangan | Kelola donasi **pembangunan** | 1 data | Tersimpan di kategori pembangunan | | |
| 11 | AK-11 | Keuangan | Kelola donasi **santunan yatim** | 1 data | Tersimpan | | |
| 12 | AK-12 | Keuangan | Catat **pengeluaran operasional** | Rp 300.000 | Tersimpan & saldo berkurang | | |
| 13 | AK-13 | Keuangan | **Export** laporan keuangan umum | 2 bulan | File terunduh valid | | |
| 14 | AK-14 | Keuangan | Edit & hapus data uji | — | Perubahan tersimpan sesuai konfirmasi | | |

---

## G. Skenario UAT — Panitia Pembangunan (11 skenario) *(baru)*

| No | ID | Modul | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
|----|-----|-------|-------------|----------|----------------------|--------------|--------|
| 1 | PB-01 | Login | Login akun panitia pembangunan | `pembangunan@...` | Berhasil masuk dashboard | | |
| 2 | PB-02 | Dashboard | Periksa area dashboard | — | Hanya modul **Keuangan pembangunan** | | |
| 3 | PB-03 | Keamanan | Akses `/admin/konten-manajemen` | — | Ditolak | | |
| 4 | PB-04 | Keamanan | Akses `/admin/keuangan/infaq` atau ringkasan umum | — | Ditolak | | |
| 5 | PB-05 | Keamanan | Akses `/admin/kelola-akun` | — | Ditolak | | |
| 6 | PB-06 | Pembangunan | Buka **Ringkasan pembangunan** | — | Statistik donasi & pengeluaran pembangunan tampil | | |
| 7 | PB-07 | Pembangunan | **Export** laporan pembangunan | Periode 1 bulan | File terunduh; hanya data pembangunan | | |
| 8 | PB-08 | Pembangunan | Tambah donasi **pembangunan** manual | Rp 1.000.000 | Tersimpan; bukti opsional | | |
| 9 | PB-09 | Pembangunan | Catat **pengeluaran pembangunan** | Rp 750.000 | Tersimpan di scope pembangunan | | |
| 10 | PB-10 | Pembangunan | Edit & hapus data uji pembangunan | — | Perubahan tersimpan | | |
| 11 | PB-11 | Integrasi | Donasi website kategori pembangunan → cek panel | Donasi via `/donation?category=construction` | Muncul di menu Pembangunan, tidak di Infaq | | |

---

## H. Skenario UAT — Jamaah / Website Publik (8 skenario)

| No | ID | Modul | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
|----|-----|-------|-------------|----------|----------------------|--------------|--------|
| 1 | JM-01 | Beranda | Buka `/` | — | Hero, jadwal, donasi, kegiatan tampil | | |
| 2 | JM-02 | Profil | Buka `/profile` | — | Sejarah, visi-misi, struktur tampil | | |
| 3 | JM-03 | Kegiatan | Buka `/activities` & detail kegiatan | — | Tab rutin/hari besar berfungsi; dokumentasi foto tampil | | |
| 4 | JM-04 | Donasi | Isi & kirim form `/donation` | Nominal + bukti transfer | Pesan sukses; data masuk panel | | |
| 5 | JM-05 | Donasi | Klik **Copy** nomor rekening | — | Hanya nomor rekening tersalin; muncul notifikasi sukses | | |
| 6 | JM-06 | Kontak | Kirim form `/contact` | Nama, pesan | Pesan terkirim / tersimpan | | |
| 7 | JM-07 | Responsif | Uji semua halaman utama di mobile 390px | — | Tidak overflow horizontal; navigasi usable | | |
| 8 | JM-08 | Notifikasi | Langganan & terima push notification | Izin browser | Notifikasi diterima (jika FCM aktif) | | |

---

## I. Ringkasan Jumlah Skenario

| Kelompok Pengguna | Jumlah Skenario |
|-------------------|----------------:|
| Administrator Penuh | 18 |
| Admin Konten | 13 |
| Admin Keuangan | 14 |
| Panitia Pembangunan | 11 |
| Jamaah / Website Publik | 8 |
| **Total** | **64** |

---

## J. Naskah BAB IV — Siap Tempel (kerangka 4.x)

> Ganti `[...]` setelah pengujian lapangan. Nomor tabel/bab sesuaikan dengan skripsi Anda.

### 4.x Testing

Tahap *testing* dilakukan menggunakan metode *User Acceptance Testing* (UAT) sesuai dengan rancangan pengujian yang telah dijelaskan pada BAB III. Pengujian melibatkan pengurus Masjid Jami Arrahmah sebagai pengguna panel administrasi dan jamaah sebagai pengguna website publik.

UAT dilakukan pada Sistem Informasi Pengelolaan Masjid Jami Arrahmah yang telah diterapkan pada alamat `https://masjidjamiarrahmah.app`. Pengujian panel administrasi menggunakan akun dengan peran **Administrator Penuh**, **Admin Konten**, **Admin Keuangan**, dan **Panitia Pembangunan**. Website publik diuji melalui perangkat desktop dan perangkat bergerak menggunakan browser Google Chrome dan Safari.

Pengujian dilakukan dalam dua bagian, yaitu pelaksanaan skenario fungsi dan pengisian kuesioner penerimaan pengguna. Skenario digunakan untuk mengetahui kesesuaian respons sistem dengan hasil yang diharapkan, sedangkan kuesioner digunakan untuk memperoleh penilaian pengguna terhadap kesesuaian fungsi, kemudahan penggunaan, kejelasan informasi, dan manfaat sistem.

#### 4.x.1 Pelaksanaan UAT

Pelaksanaan UAT dilakukan pada tanggal **[tanggal pelaksanaan]** dengan melibatkan **[jumlah] orang pengurus** dan **[jumlah] orang jamaah**. Pembagian responden ditunjukkan pada Tabel 4.x.

**Tabel 4.x Responden UAT**

| No. | Kelompok Responden | Jumlah Responden | Bagian yang Diuji |
| --: | ------------------ | ---------------: | ----------------- |
| 1 | Administrator Penuh | [jumlah] | Seluruh modul panel administrasi |
| 2 | Admin Konten | [jumlah] | Konten Manajemen dan Notifikasi |
| 3 | Admin Keuangan | [jumlah] | Keuangan umum, pembangunan, dan ekspor laporan |
| 4 | Panitia Pembangunan | [jumlah] | Ringkasan, donasi, dan pengeluaran pembangunan |
| 5 | Jamaah/Pengguna Website | [jumlah] | Website publik, formulir, dan *push notification* |
| | **Total** | **[jumlah total]** | |

Setiap responden diminta menjalankan skenario sesuai dengan peran masing-masing. Penguji mencatat hasil pelaksanaan pada lembar UAT dengan status **Sesuai** atau **Tidak Sesuai**. Setelah seluruh skenario selesai, responden mengisi kuesioner skala Likert (1–5) dan memberikan komentar apabila ditemukan bagian yang perlu diperbaiki.

#### 4.x.2 Hasil Pengujian Skenario UAT

Pengujian skenario terdiri atas **64 kasus uji** yang dibagi berdasarkan kelompok pengguna. Hasil pengujian direkapitulasi pada Tabel 4.x.

**Tabel 4.x Rekapitulasi Hasil Skenario UAT**

| No. | Kelompok Pengguna | Jumlah Skenario | Sesuai | Tidak Sesuai | Persentase Keberhasilan |
| --: | ----------------- | --------------: | -----: | -----------: | ----------------------: |
| 1 | Administrator Penuh | 18 | [jumlah] | [jumlah] | [persentase]% |
| 2 | Admin Konten | 13 | [jumlah] | [jumlah] | [persentase]% |
| 3 | Admin Keuangan | 14 | [jumlah] | [jumlah] | [persentase]% |
| 4 | Panitia Pembangunan | 11 | [jumlah] | [jumlah] | [persentase]% |
| 5 | Jamaah/Pengguna Website | 8 | [jumlah] | [jumlah] | [persentase]% |
| | **Total** | **64** | **[jumlah]** | **[jumlah]** | **[persentase]%** |

Persentase keberhasilan dihitung dengan rumus:

\[
\text{Persentase Keberhasilan} = \frac{\text{Jumlah skenario berstatus Sesuai}}{\text{Jumlah seluruh skenario}} \times 100\%
\]

Berdasarkan Tabel 4.x, kelompok Administrator Penuh memperoleh persentase **[persentase]%**, Admin Konten **[persentase]%**, Admin Keuangan **[persentase]%**, Panitia Pembangunan **[persentase]%**, dan jamaah **[persentase]%**. Secara keseluruhan, sebanyak **[jumlah] dari 64 skenario** memperoleh status Sesuai.

Detail seluruh skenario UAT disajikan pada Lampiran [nomor lampiran]. Pada bagian ini hanya ditampilkan rekapitulasi dan skenario yang memerlukan perbaikan.

#### 4.x.3 Temuan dan Perbaikan Sistem

| ID Skenario | Temuan | Perbaikan yang Dilakukan | Hasil Pengujian Ulang |
| ----------- | ------ | ------------------------ | --------------------- |
| [ID] | [Kendala] | [Perbaikan] | Sesuai/Tidak Sesuai |

*Contoh temuan yang dapat dicantumkan jika pernah ditemukan saat pengujian:*

| ID Skenario | Temuan | Perbaikan | Hasil Ulang |
| ----------- | ------ | --------- | ----------- |
| AC-09 / JM-03 | Foto sampul kegiatan tidak berubah saat hanya mengunggah ke galeri dokumentasi | Penyelarasan foto sampul dengan unggahan CMS; foto bawaan disembunyikan jika sudah ada unggahan | Sesuai |
| JM-05 | Tombol salin rekening menyalin nama bank sekaligus | Hanya nomor rekening yang disalin; ditambah notifikasi sukses | Sesuai |
| PB-01 | Akun panitia pembangunan gagal login di production | Akun dibuat melalui Kelola akun; deploy kode role `construction` | Sesuai |

#### 4.x.4 Hasil Kuesioner UAT Pengurus

Kuesioner pengurus terdiri atas **17 pernyataan** (6 kesesuaian fungsi, 4 kemudahan, 3 kejelasan, 4 manfaat).

**Tabel 4.x Rekapitulasi Kuesioner UAT Pengurus**

| Aspek | Jumlah Pernyataan | Skor Diperoleh | Skor Maksimum | Persentase |
| ----- | ----------------: | -------------: | ------------: | ---------: |
| Kesesuaian fungsi | 6 | [skor] | [6 × responden × 5] | [persentase]% |
| Kemudahan penggunaan | 4 | [skor] | [4 × responden × 5] | [persentase]% |
| Kejelasan informasi | 3 | [skor] | [3 × responden × 5] | [persentase]% |
| Manfaat sistem | 4 | [skor] | [4 × responden × 5] | [persentase]% |
| **Total** | **17** | **[total]** | **[17 × responden × 5]** | **[persentase]%** |

\[
\text{Persentase UAT} = \frac{\text{Total skor jawaban}}{\text{Jumlah responden} \times \text{Jumlah pernyataan} \times 5} \times 100\%
\]

Kuesioner pengurus memperoleh persentase **[persentase]%** (kategori **[kategori]**), menunjukkan panel administrasi **[telah diterima/dapat digunakan]** sesuai hak akses masing-masing peran, termasuk pemisahan akses **Panitia Pembangunan** pada modul keuangan pembangunan.

#### 4.x.5 Hasil Kuesioner UAT Jamaah

Kuesioner jamaah terdiri atas **14 pernyataan** (4 kesesuaian fungsi, 4 kemudahan, 3 kejelasan, 3 manfaat).

**Tabel 4.x Rekapitulasi Kuesioner UAT Jamaah**

| Aspek | Jumlah Pernyataan | Skor Diperoleh | Skor Maksimum | Persentase |
| ----- | ----------------: | -------------: | ------------: | ---------: |
| Kesesuaian fungsi | 4 | [skor] | [4 × responden × 5] | [persentase]% |
| Kemudahan penggunaan | 4 | [skor] | [4 × responden × 5] | [persentase]% |
| Kejelasan informasi | 3 | [skor] | [3 × responden × 5] | [persentase]% |
| Manfaat sistem | 3 | [skor] | [3 × responden × 5] | [persentase]% |
| **Total** | **14** | **[total]** | **[14 × responden × 5]** | **[persentase]%** |

Hasil kuesioner jamaah: **[persentase]%** (kategori **[kategori]**).

#### 4.x.6 Masukan Pengguna

| No. | Kelompok | Masukan | Tindak Lanjut |
| --: | -------- | ------- | ------------- |
| 1 | [Pengurus/Jamaah] | [Komentar] | [Perbaikan/rencana] |

#### 4.x.7 Kesimpulan Hasil UAT

Berdasarkan pelaksanaan UAT, sebanyak **[jumlah] dari 64 skenario** memperoleh status Sesuai setelah perbaikan dan pengujian ulang. Kuesioner pengurus **[persentase]%** ([kategori]); kuesioner jamaah **[persentase]%** ([kategori]).

Sistem dinyatakan **[diterima/dapat digunakan]** untuk mendukung pengelolaan konten, keuangan (termasuk pembangunan terpisah per peran), notifikasi, dan penyampaian informasi kepada jamaah.

---

## K. Daftar Pernyataan Kuesioner (referensi)

### K.1 Pengurus (17 pernyataan)

**Kesesuaian fungsi (6):** login sesuai peran; pembatasan akses modul; penyimpanan data konten/keuangan; export laporan; notifikasi; pemisahan data pembangunan untuk panitia.

**Kemudahan penggunaan (4):** navigasi panel; formulir input; upload file; pencarian/filter data.

**Kejelasan informasi (3):** label menu; pesan sukses/error; tampilan ringkasan keuangan.

**Manfaat sistem (4):** efisiensi pengelolaan; transparansi keuangan; kemudahan update website; dukungan informasi jamaah.

### K.2 Jamaah (14 pernyataan)

**Kesesuaian fungsi (4):** informasi masjid lengkap; form donasi & kontak; salin rekening; notifikasi.

**Kemudahan penggunaan (4):** navigasi website; form mudah diisi; tampilan mobile; kecepatan akses.

**Kejelasan informasi (3):** kegiatan & jadwal; metode donasi; kontak masjid.

**Manfaat sistem (3):** kemudahan donasi; akses informasi kapan saja; manfaat notifikasi kegiatan.

---

*Dokumen ini dapat dicetak sebagai Lampiran UAT skripsi. Isi kolom Hasil Aktual & Status saat pengujian lapangan.*

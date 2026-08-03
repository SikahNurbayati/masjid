# LAMPIRAN — SKRIP UAT
## Sistem Informasi Website Masjid Annur

### A. Informasi Umum

| Item | Keterangan |
|------|------------|
| **Tujuan UAT** | Memastikan sistem memenuhi kebutuhan pengguna sesuai peran (Super Admin, Konten Manajemen, Keuangan) |
| **Lingkungan uji** | Browser: Chrome / Safari · Resolusi: desktop (≥1280px) & mobile/tablet (390–1024px) |
| **URL website** | `https://masjid.test` (atau URL deployment) |
| **URL panel admin** | `https://masjid.test/admin` |
| **Akun uji** | Lihat tabel B |

**Keterangan status:** ✅ Lulus · ❌ Tidak lulus · ⏳ Belum diuji

---

### B. Akun Penguji

| Peran | Email | Password | Hak akses |
|-------|-------|----------|-----------|
| Super Admin | `admin@masjid.test` | `password` | Semua modul panel |
| Konten Manajemen | `cms@masjid.test` | `password` | Konten website & notifikasi |
| Keuangan | `keuangan@masjid.test` | `password` | Modul keuangan saja |

---

### C. UAT — Peran Super Admin

| No | ID | Modul | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
|----|-----|-------|-------------|----------|----------------------|--------------|--------|
| SA-01 | Login | Akses panel | 1. Buka `/admin/sign-in` dari beranda<br>2. Masukkan email & password admin<br>3. Klik Sign in | Email: `admin@masjid.test` | Berhasil masuk ke dashboard panel | | |
| SA-02 | Dashboard | Tampilan dashboard | 1. Setelah login, periksa halaman dashboard<br>2. Periksa widget selamat datang & ringkasan area | — | Muncul 4 area: **Konten manajemen**, **Keuangan**, **Notifikasi**, **Kelola akun** | | |
| SA-03 | Kelola akun | Tambah akun panel | 1. Buka **Kelola akun → Akun panel**<br>2. Klik **Buat**<br>3. Isi nama, email, password, pilih peran **Admin keuangan**<br>4. Simpan | Nama: Tester Keuangan<br>Email: `test.finance@...` | Akun baru tersimpan dan muncul di daftar | | |
| SA-04 | Kelola akun | Edit peran akun | 1. Pilih akun uji<br>2. Ubah peran menjadi **Admin konten manajemen**<br>3. Simpan | — | Peran berhasil diperbarui | | |
| SA-05 | Kelola akun | Hapus akun panel | 1. Pilih akun uji (bukan akun sendiri)<br>2. Hapus akun | — | Akun terhapus dari daftar | | |
| SA-06 | Konten manajemen | Kelola beranda | 1. Buka **Konten manajemen → Beranda**<br>2. Ubah teks hero / ajakan donasi<br>3. Simpan | Teks hero diubah | Data tersimpan; perubahan tampil di halaman beranda (`/`) | | |
| SA-07 | Konten manajemen | Kelola profil & sejarah | 1. Buka **Profil & sejarah**<br>2. Ubah ringkasan sejarah atau timeline<br>3. Simpan | Teks sejarah diubah | Perubahan tampil di `/profile` | | |
| SA-08 | Konten manajemen | Kelola halaman donasi | 1. Buka **Donasi**<br>2. Ubah judul intro & kategori donasi<br>3. Tambah/ubah metode pembayaran<br>4. Simpan | Judul & 1 metode bayar baru | Perubahan tampil di `/donation` | | |
| SA-09 | Konten manajemen | Header & navigasi | 1. Buka **Header & navigasi**<br>2. Ubah nama masjid / logo / menu navigasi<br>3. Simpan | Nama masjid diubah | Header & menu di semua halaman publik ikut berubah | | |
| SA-10 | Konten manajemen | Kegiatan & jadwal | 1. Buka **Kegiatan & jadwal**<br>2. Ubah kegiatan rutin atau hari besar<br>3. Simpan | 1 kegiatan diubah | Perubahan tampil di `/activities` | | |
| SA-11 | Keuangan | Ringkasan & grafik | 1. Buka **Keuangan → Ringkasan**<br>2. Periksa statistik, grafik pemasukan/pengeluaran | — | Widget statistik & grafik tampil tanpa error | | |
| SA-12 | Keuangan | Export laporan CSV | 1. Di halaman Ringkasan, klik **Export**<br>2. Pilih periode (mis. 1 bulan terakhir)<br>3. Unduh file | Periode: 1 bulan | File CSV terunduh & berisi data pemasukan/pengeluaran | | |
| SA-13 | Keuangan | Catat pengeluaran | 1. Buka **Pengeluaran → Buat**<br>2. Isi tanggal, keterangan, nominal<br>3. Simpan | Nominal: Rp 500.000 | Data muncul di daftar pengeluaran & mempengaruhi saldo | | |
| SA-14 | Keuangan | Kelola donasi infaq | 1. Buka **Infaq**<br>2. Tambah/edit data donasi manual<br>3. Simpan | Donasi manual Rp 100.000 | Data tersimpan di kategori infaq | | |
| SA-15 | Notifikasi | Kirim push notification | 1. Buka **Notifikasi → Kirim notifikasi**<br>2. Isi judul, isi, halaman tujuan<br>3. Kirim | Judul: "Pengajian malam ini" | Notifikasi tercatat & terkirim (jika FCM aktif) | | |
| SA-16 | Notifikasi | Pengingat rutin | 1. Buka **Pengingat rutin**<br>2. Atur jadwal pengingat<br>3. Simpan | Jadwal diubah | Pengaturan tersimpan | | |
| SA-17 | Notifikasi | Pengaturan notifikasi | 1. Buka **Pengaturan**<br>2. Ubah preferensi push otomatis<br>3. Simpan | — | Pengaturan tersimpan | | |
| SA-18 | Keamanan | Akses lintas modul | 1. Login sebagai Super Admin<br>2. Akses semua menu panel | — | Semua modul dapat diakses tanpa error 403 | | |

---

### D. UAT — Peran Konten Manajemen (CMS)

| No | ID | Modul | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
|----|-----|-------|-------------|----------|----------------------|--------------|--------|
| CM-01 | Login | Akses panel | 1. Buka `/admin/sign-in`<br>2. Login dengan akun CMS | `cms@masjid.test` | Berhasil masuk dashboard | | |
| CM-02 | Dashboard | Tampilan area akses | 1. Periksa area yang muncul di dashboard | — | Hanya muncul **Konten manajemen** dan **Notifikasi** | | |
| CM-03 | Keamanan | Blokir modul keuangan | 1. Coba akses URL `/admin/keuangan` langsung | — | Akses ditolak (403 / tidak dapat masuk) | | |
| CM-04 | Keamanan | Blokir kelola akun | 1. Coba akses `/admin/kelola-akun` | — | Akses ditolak | | |
| CM-05 | Konten | Beranda | 1. Ubah konten section beranda<br>2. Simpan<br>3. Buka `/` di tab baru | Teks diubah | Konten beranda publik ikut berubah | | |
| CM-06 | Konten | Profil | 1. Ubah visi/misi atau struktur organisasi<br>2. Simpan<br>3. Buka `/profile` | 1 field diubah | Tampil di website publik | | |
| CM-07 | Konten | Donasi | 1. Ubah teks intro halaman donasi<br>2. Simpan<br>3. Buka `/donation` | Judul intro diubah | Halaman donasi menampilkan konten baru | | |
| CM-08 | Konten | Header & navigasi | 1. Ubah item menu navigasi<br>2. Simpan<br>3. Periksa menu di website | Label menu diubah | Menu header website berubah | | |
| CM-09 | Konten | Kegiatan | 1. Ubah kegiatan rutin / hari besar<br>2. Simpan<br>3. Buka `/activities` | 1 kegiatan baru/diubah | Tampil di tab Pengajian Rutin / Hari Besar | | |
| CM-10 | Notifikasi | Kirim notifikasi | 1. Buka **Kirim notifikasi**<br>2. Isi & kirim pengumuman kegiatan | Judul & isi diisi | Notifikasi berhasil dikirim/dicatat | | |
| CM-11 | Notifikasi | Pengingat rutin | 1. Atur pengingat jadwal salat/kegiatan<br>2. Simpan | — | Pengaturan tersimpan | | |
| CM-12 | Notifikasi | Pengaturan | 1. Ubah pengaturan push notification<br>2. Simpan | — | Berhasil disimpan | | |
| CM-13 | Responsif | Tampilan mobile | 1. Buka `/donation` & `/profile` di mobile view (390px)<br>2. Periksa header & konten | — | Layout rapi, tidak bisa digeser horizontal, teks masjid center | | |

---

### E. UAT — Peran Keuangan

| No | ID | Modul | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
|----|-----|-------|-------------|----------|----------------------|--------------|--------|
| KU-01 | Login | Akses panel | 1. Buka `/admin/sign-in`<br>2. Login dengan akun keuangan | `keuangan@masjid.test` | Berhasil masuk dashboard | | |
| KU-02 | Dashboard | Tampilan area akses | 1. Periksa area di dashboard | — | Hanya muncul modul **Keuangan** | | |
| KU-03 | Keamanan | Blokir konten manajemen | 1. Coba akses `/admin/konten-manajemen` | — | Akses ditolak | | |
| KU-04 | Keamanan | Blokir notifikasi | 1. Coba akses `/admin/notifikasi` | — | Akses ditolak | | |
| KU-05 | Keamanan | Blokir kelola akun | 1. Coba akses `/admin/kelola-akun` | — | Akses ditolak | | |
| KU-06 | Keuangan | Ringkasan | 1. Buka **Ringkasan keuangan**<br>2. Periksa statistik & grafik | — | Data pemasukan/pengeluaran tampil benar | | |
| KU-07 | Keuangan | Saldo | 1. Buka **Saldo keuangan**<br>2. Bandingkan dengan ringkasan | — | Angka saldo konsisten | | |
| KU-08 | Keuangan | Donasi website → panel | 1. Di website publik, isi form donasi (`/donation`)<br>2. Login panel keuangan<br>3. Buka **Infaq** (atau kategori terkait) | Donasi Rp 50.000 dari website | Data donasi muncul di panel dengan sumber website | | |
| KU-09 | Keuangan | Tambah donasi manual | 1. Buka **Infaq → Buat**<br>2. Isi nama, nominal, sumber<br>3. Simpan | Rp 200.000 | Data tersimpan & mempengaruhi total | | |
| KU-10 | Keuangan | Donasi pembangunan | 1. Buka **Pembangunan**<br>2. Tambah/edit 1 data donasi | — | Data tersimpan di kategori pembangunan | | |
| KU-11 | Keuangan | Donasi santunan yatim | 1. Buka **Santunan yatim**<br>2. Tambah/edit 1 data donasi | — | Data tersimpan | | |
| KU-12 | Keuangan | Pengeluaran | 1. Buka **Pengeluaran → Buat**<br>2. Catat pengeluaran operasional<br>3. Simpan | Rp 300.000 | Pengeluaran tercatat & saldo berkurang | | |
| KU-13 | Keuangan | Export CSV | 1. Buka **Ringkasan**<br>2. Export laporan periode tertentu | 2 bulan terakhir | File CSV terunduh & isinya valid | | |
| KU-14 | Keuangan | Edit & hapus data | 1. Edit 1 donasi<br>2. Hapus 1 pengeluaran uji | — | Perubahan tersimpan; data terhapus sesuai konfirmasi | | |

---

### F. UAT — Peran Jamaah / Website Publik

*Diuji dari sisi pengguna umum atau jamaah tanpa login ke panel administrasi.*

| No | ID | Halaman | Langkah Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
|----|-----|---------|-------------|----------------------|--------------|--------|
| JM-01 | Beranda | Buka `/` | 1. Buka halaman beranda<br>2. Periksa hero, jadwal salat, info donasi, dan kegiatan | — | Informasi utama masjid tampil dengan baik | | |
| JM-02 | Navigasi | Gunakan menu header | 1. Klik menu Beranda, Profil, Kegiatan, Donasi, Kontak<br>2. Periksa perpindahan halaman | — | Setiap menu mengarah ke halaman yang sesuai | | |
| JM-03 | Profil | Buka `/profile` | 1. Buka halaman profil<br>2. Periksa sejarah, visi-misi, dan struktur/identitas masjid | — | Informasi profil masjid tampil lengkap | | |
| JM-04 | Kegiatan | Buka `/activities` | 1. Buka halaman kegiatan<br>2. Periksa tab Pengajian Rutin dan Hari Besar<br>3. Buka salah satu detail kegiatan | — | Daftar dan detail kegiatan tampil sesuai data | | |
| JM-05 | Donasi | Buka `/donation` | 1. Buka halaman donasi<br>2. Periksa kategori donasi dan metode pembayaran | — | Kategori donasi dan metode pembayaran tampil | | |
| JM-06 | Donasi | Kirim donasi valid | 1. Isi nama, nomor telepon/alamat jika ada, kategori, nominal, metode pembayaran<br>2. Unggah bukti pembayaran<br>3. Klik Kirim | Donasi Rp 50.000, bukti JPG/PNG/PDF | Donasi berhasil dikirim dan muncul pesan sukses | | |
| JM-07 | Donasi | Validasi form donasi | 1. Buka halaman donasi<br>2. Kosongkan field wajib atau tidak unggah bukti pembayaran<br>3. Klik Kirim | Data tidak lengkap | Sistem menampilkan pesan kesalahan pada field yang wajib diisi | | |
| JM-08 | Kontak | Kirim pesan valid | 1. Buka `/contact`<br>2. Isi nama, email, dan pesan<br>3. Klik Kirim | Nama, email valid, isi pesan | Pesan berhasil dikirim dan tersimpan | | |
| JM-09 | Kontak | Validasi form kontak | 1. Buka `/contact`<br>2. Kosongkan form atau isi email tidak valid<br>3. Klik Kirim | Email tidak valid / field kosong | Sistem menampilkan pesan kesalahan | | |
| JM-10 | Notifikasi | Izinkan notifikasi web | 1. Buka website pada browser yang mendukung notifikasi<br>2. Izinkan notifikasi saat pop-up muncul atau klik tombol **Izinkan notifikasi** jika diperlukan | Izin notifikasi diberikan | Token perangkat terdaftar dan perangkat dapat menerima notifikasi jika FCM aktif | | |
| JM-11 | Notifikasi | Tolak notifikasi web | 1. Buka website<br>2. Tolak permintaan izin notifikasi dari browser | Izin ditolak | Notifikasi tidak diaktifkan untuk perangkat tersebut | | |
| JM-12 | Responsif | Uji tampilan mobile | 1. Buka beranda, profil, kegiatan, donasi, dan kontak di mobile 390px<br>2. Periksa layout dan form | — | Tampilan rapi, tidak overflow horizontal, dan form dapat digunakan | | |

---

### G. Ringkasan Hasil UAT

| Peran | Jumlah skenario | Lulus | Tidak lulus | Persentase |
|-------|-----------------|-------|-------------|------------|
| Super Admin | 18 | | | |
| Konten Manajemen | 13 | | | |
| Keuangan | 14 | | | |
| Jamaah / Website Publik | 12 | | | |
| **Total** | **57** | | | |

**Kesimpulan UAT:** *(diisi setelah pengujian)*

Contoh: *"Sistem dinyatakan diterima pengguna apabila ≥ 90% skenario lulus tanpa bug kritis."*

---

### H. Catatan untuk Skripsi

1. **Tabel Hasil Aktual & Status** diisi saat pengujian langsung (bisa pakai ✅/❌).
2. **Screenshot** lampirkan untuk skenario penting (login, blokir akses, perubahan CMS di website, export CSV).
3. Jika akun uji berbeda di server skripsi, sesuaikan tabel B saja — skenario tetap sama.
4. Modul **Notifikasi** membutuhkan konfigurasi Firebase/FCM; jika belum aktif, CM-10/SA-15 cukup verifikasi *data tercatat di panel*.

# Diagram UML — Sistem Informasi Masjid Jami Arrahmah

Dokumen ini berisi diagram UML terbaru berdasarkan implementasi project (Laravel 12 + Filament 5), termasuk peran **Panitia Pembangunan**, pemisahan **Keuangan Umum** dan **Keuangan Pembangunan**, serta sinkronisasi foto kegiatan (`ActivityImageSync`).

**Cara render:** salin isi file `.puml` ke [PlantUML Online](https://www.plantuml.com/plantuml/uml) atau ekstensi PlantUML di VS Code/Cursor, lalu export PNG/SVG untuk lampiran skripsi.

---

## Daftar file diagram

| Diagram | File PlantUML |
|---------|---------------|
| Use Case Global | `use-case-global.puml` |
| Sequence — Login Panel | `sequence-login-panel.puml` |
| Sequence — Donasi Online | `sequence-donation-online.puml` |
| Sequence — Export Pembangunan | `sequence-export-pembangunan.puml` |
| Activity — Donasi Online | `activity-donation-online.puml` |
| Activity — Autentikasi Panel | `activity-panel-auth.puml` |
| Activity — CMS Kegiatan | `activity-cms-kegiatan.puml` |
| Class Diagram Global | `class-diagram-global.puml` |
| Class Diagram Lengkap | `class-diagram-full.puml` |
| Class Diagram Overview | `class-diagram-overview.puml` |

Detail class diagram per modul (Gambar 4.1–4.5): lihat `Class-Diagram.md`.

---

## 1. Use Case Diagram Global

### Teks pengantar (contoh skripsi)

> Use case diagram global memodelkan interaksi antara aktor dan sistem informasi masjid. Diagram dibagi menjadi dua area fungsional: **Website Publik** (akses tanpa login) dan **Panel Administrasi** (akses terproteksi). Terdapat lima aktor: **Jamaah** di sisi publik; **Administrator Penuh**, **Admin Konten**, **Admin Keuangan**, dan **Panitia Pembangunan** di sisi panel. Relasi `<<include>>` menggambarkan langkah wajib (misalnya memilih metode pembayaran saat donasi, registrasi token FCM saat mengaktifkan notifikasi). Relasi `<<extend>>` menggambarkan fitur opsional (export laporan setelah melihat ringkasan). Garis putus-putus antar batas sistem menunjukkan alur data: pesan kontak, token FCM, donasi per kategori, konten CMS, serta notifikasi otomatis H-1 dan rekap pembangunan. Pembaruan terbaru memisahkan pengeluaran operasional dan pembangunan, serta ringkasan/export keuangan umum dan pembangunan; peran Panitia Pembangunan hanya terhubung ke use case modul pembangunan.

### Aktor dan hak akses ringkas

| Aktor | Use case utama |
|-------|----------------|
| Jamaah | Mengakses informasi, donasi, notifikasi web, pesan kontak |
| Administrator Penuh | Semua use case panel |
| Admin Konten | Login/logout, kelola informasi publik, pesan kontak, notifikasi push |
| Admin Keuangan | Login/logout, infak, santunan, pembangunan, pengeluaran, saldo, ringkasan & export |
| Panitia Pembangunan | Login/logout, donasi pembangunan, pengeluaran pembangunan, ringkasan & export pembangunan |

### Elemen desain (sesuai diagram referensi)

- Dua sub-sistem: **Website Publik** dan **Panel Administrasi**
- Jamaah di atas; empat peran panel di kanan
- `<<include>>`: Pilih Metode Pembayaran, Izinkan Notifikasi Browser, Registrasi Token, Notifikasi Otomatis
- `<<extend>>`: Export Laporan Keuangan Umum / Pembangunan
- Alur data lintas batas: `pesan`, `token FCM`, `infak`, `santunan yatim`, `pembangunan`, `konten`, `kegiatan H-1 / rekap pembangunan`

---

## 2. Sequence Diagram

### 2.1 Login Panel (`sequence-login-panel.puml`)

Alur masuk panel dimulai dari tombol Sign in di beranda. Middleware `PanelEntry` memberi session akses, kemudian Filament melakukan autentikasi. Kelas `UserRole` memvalidasi apakah peran user diizinkan mengakses panel dan modul tertentu.

### 2.2 Donasi Online (`sequence-donation-online.puml`)

Jamaah mengisi form di `/donation`, mengunggah bukti transfer, dan sistem menyimpan record `Donation` dengan `source = website`. Data yang sama dapat dilihat admin di resource keuangan sesuai kategori (infaq, santunan, pembangunan).

### 2.3 Export Laporan Pembangunan (`sequence-export-pembangunan.puml`)

Admin Keuangan atau Panitia Pembangunan mengekspor laporan melalui halaman Ringkasan Pembangunan. `FinanceScope::construction()` memfilter donasi kategori `construction` dan pengeluaran `scope = construction`, lalu `FinanceMonthlyExport` menghasilkan file unduhan.

---

## 3. Activity Diagram

### 3.1 Donasi Online (`activity-donation-online.puml`)

Memodelkan alur bisnis dari pembukaan halaman donasi hingga konfirmasi sukses, termasuk opsi salin nomor rekening, validasi form, penyimpanan bukti, dan redirect.

### 3.2 Autentikasi Panel (`activity-panel-auth.puml`)

Memodelkan proses login, pengecekan peran (`admin`, `cms`, `finance`, `construction`), dan pembatasan akses modul. Akses URL modul terlarang menghasilkan respons 403.

### 3.3 CMS Kegiatan (`activity-cms-kegiatan.puml`)

Memodelkan pengelolaan program rutin dan hari besar melalui `ActivitiesPageContent`, sinkronisasi foto sampul/galeri via `ActivityImageSync`, serta tampilan di halaman publik `/activities`.

---

## 4. Class Diagram

### Teks pengantar (contoh skripsi)

> Class diagram global memodelkan kelas domain dan kelas pendukung (support) yang digunakan dalam aplikasi. Entitas utama meliputi `User` (dengan atribut `role`), transaksi `Donation` dan `Expense`, konten CMS (`ActivitiesPageContent`, section beranda), serta notifikasi push. Kelas `UserRole` mengenkapsulasi aturan otorisasi per peran. Kelas `FinanceScope` memisahkan query keuangan umum dan pembangunan: donasi pembangunan difilter berdasarkan `category`, pengeluaran pembangunan berdasarkan atribut `scope` pada `Expense`. Kelas `ActivityImageSync` menangani sinkronisasi foto sampul kegiatan dengan galeri dokumentasi CMS.

### Perubahan terbaru dari versi sebelumnya

1. **Peran `construction`** — Panitia Pembangunan pada `UserRole`.
2. **`Expense.scope`** — nilai `masjid` atau `construction` untuk memisahkan pengeluaran.
3. **`FinanceScope` & `FinanceMonthlyExport`** — filter dan ekspor laporan per scope.
4. **`ActivityImageSync`** — foto bawaan `img/kegiatan*.jpg` hanya dipakai jika belum ada unggahan CMS.
5. **`Donation.category`** — nilai `construction` dipetakan ke modul Keuangan Pembangunan.

### Diagram yang disarankan untuk skripsi

| Gambar | Isi | File |
|--------|-----|------|
| Global / ringkas | Overview relasi paket | `class-diagram-global.puml` atau `class-diagram-overview.puml` |
| Detail lengkap | Semua atribut entitas | `class-diagram-full.puml` |
| Per modul (B5) | Autentikasi, transaksi, CMS, beranda | `class-diagram-4-*.puml` |

---

## 5. Keterkaitan dengan UAT

Matriks use case pada `UAT-Masjid-Jami-Arrahmah.md` (bagian C) selaras dengan UC-01 s.d. UC-25 pada diagram global. Setiap skenario UAT dapat dirujuk ke diagram sequence/activity yang sesuai untuk penjelasan alur pada BAB IV skripsi.

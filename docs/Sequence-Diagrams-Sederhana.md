# Sequence Diagram Sederhana Sistem Informasi Masjid Jami Arrahmah

Dokumen ini berisi versi sederhana sequence diagram agar lebih mudah dimasukkan ke Bab IV skripsi. Diagram dibuat dengan lifeline yang lebih sedikit, yaitu aktor, halaman/form, sistem, database, dan halaman hasil.

## 1. Login Admin

```plantuml
@startuml
title Sequence Diagram Login Admin

actor "Admin" as Admin
boundary "Form Login" as Form
control "Sistem" as Sistem
database "Database" as DB
boundary "Dashboard" as Dashboard

Admin -> Form: Membuka halaman login
Form --> Admin: Menampilkan form login
Admin -> Form: Memasukkan email dan password
Admin -> Form: Klik tombol login
Form -> Sistem: Mengirim data login
Sistem -> DB: Memvalidasi email dan password
DB --> Sistem: Mengirim hasil validasi

alt Data login salah
    Sistem --> Form: Mengirim pesan kesalahan
    Form --> Admin: Menampilkan pesan login gagal
else Data login benar
    Sistem -> Dashboard: Mengarahkan ke dashboard
    Dashboard --> Admin: Menampilkan menu sesuai hak akses
end

@enduml
```

## 2. Logout Admin

```plantuml
@startuml
title Sequence Diagram Logout Admin

actor "Admin" as Admin
boundary "Dashboard" as Dashboard
control "Sistem" as Sistem
boundary "Form Login" as Form

Admin -> Dashboard: Klik tombol logout
Dashboard -> Sistem: Mengirim permintaan logout
Sistem -> Sistem: Menghapus sesi login
Sistem -> Form: Mengarahkan ke halaman login
Form --> Admin: Menampilkan form login

@enduml
```

## 3. Mengakses Informasi Publik

```plantuml
@startuml
title Sequence Diagram Mengakses Informasi Publik

actor "Jamaah" as Jamaah
boundary "Halaman Website" as Halaman
control "Sistem" as Sistem
database "Database" as DB

Jamaah -> Halaman: Membuka website
Halaman -> Sistem: Meminta data halaman
Sistem -> DB: Mengambil informasi publik
DB --> Sistem: Mengirim data informasi
Sistem --> Halaman: Mengirim data halaman
Halaman --> Jamaah: Menampilkan informasi publik

@enduml
```

## 4. Mengirim Pesan Kontak

```plantuml
@startuml
title Sequence Diagram Mengirim Pesan Kontak

actor "Jamaah" as Jamaah
boundary "Form Kontak" as Form
control "Sistem" as Sistem
database "Database" as DB

Jamaah -> Form: Membuka halaman kontak
Form --> Jamaah: Menampilkan form kontak
Jamaah -> Form: Mengisi data pesan
Jamaah -> Form: Klik tombol kirim
Form -> Sistem: Mengirim data pesan
Sistem -> Sistem: Memvalidasi data pesan

alt Data tidak valid
    Sistem --> Form: Mengirim pesan kesalahan
    Form --> Jamaah: Menampilkan pesan kesalahan
else Data valid
    Sistem -> DB: Menyimpan pesan kontak
    DB --> Sistem: Pesan berhasil disimpan
    Sistem --> Form: Mengirim status berhasil
    Form --> Jamaah: Menampilkan pesan berhasil
end

@enduml
```

## 5. Mengaktifkan Notifikasi Web

```plantuml
@startuml
title Sequence Diagram Mengaktifkan Notifikasi Web

actor "Jamaah" as Jamaah
boundary "Browser" as Browser
control "Sistem" as Sistem
control "Firebase" as Firebase
database "Database" as DB

Jamaah -> Browser: Membuka website
Browser -> Sistem: Memuat script notifikasi
Sistem -> Browser: Mendaftarkan service worker
Browser -> Browser: Memeriksa secure context dan dukungan Notification API

alt Browser tidak mendukung
    Browser --> Jamaah: Notifikasi tidak dapat diminta
else Browser mendukung
    alt Browser membutuhkan klik pengguna
        Jamaah -> Browser: Klik tombol izinkan notifikasi
    else Prompt otomatis aktif
        Browser -> Browser: Memulai permintaan izin otomatis
    end

    Browser -> Jamaah: Menampilkan pop-up izin notifikasi

    alt Izin ditolak
        Browser --> Jamaah: Menampilkan informasi notifikasi diblokir
    else Izin diberikan
        Browser -> Firebase: Meminta token notifikasi
        Firebase --> Browser: Mengirim token notifikasi
        Browser -> Sistem: Mengirim token notifikasi
        Sistem -> DB: Menyimpan token notifikasi
        DB --> Sistem: Token berhasil disimpan
        Sistem --> Browser: Mengirim status penyimpanan token
    end
end

@enduml
```

## 6. Melakukan Donasi

```plantuml
@startuml
title Sequence Diagram Melakukan Donasi

actor "Jamaah" as Jamaah
boundary "Form Donasi" as Form
control "Sistem" as Sistem
database "Database" as DB

Jamaah -> Form: Membuka halaman donasi
Form --> Jamaah: Menampilkan form donasi
Jamaah -> Form: Mengisi data donasi
Jamaah -> Form: Mengunggah bukti pembayaran
Jamaah -> Form: Klik tombol kirim
Form -> Sistem: Mengirim data donasi
Sistem -> Sistem: Memvalidasi data donasi

alt Data tidak valid
    Sistem --> Form: Mengirim pesan kesalahan
    Form --> Jamaah: Menampilkan pesan kesalahan
else Data valid
    Sistem -> DB: Menyimpan data donasi
    DB --> Sistem: Donasi berhasil disimpan
    Sistem --> Form: Mengirim status berhasil
    Form --> Jamaah: Menampilkan pesan berhasil
end

@enduml
```

## 7. Kelola Konten Website

```plantuml
@startuml
title Sequence Diagram Kelola Konten Website

actor "Admin Konten" as Admin
boundary "Form Konten" as Form
control "Sistem" as Sistem
database "Database" as DB

Admin -> Form: Membuka menu kelola konten
Form -> Sistem: Meminta data konten
Sistem -> DB: Mengambil data konten
DB --> Sistem: Mengirim data konten
Sistem --> Form: Menampilkan data konten
Admin -> Form: Mengubah data konten
Admin -> Form: Klik tombol simpan
Form -> Sistem: Mengirim perubahan data
Sistem -> Sistem: Memvalidasi data

alt Data tidak valid
    Sistem --> Form: Mengirim pesan kesalahan
    Form --> Admin: Menampilkan pesan kesalahan
else Data valid
    Sistem -> DB: Menyimpan perubahan konten
    DB --> Sistem: Konten berhasil disimpan
    Sistem --> Form: Mengirim status berhasil
    Form --> Admin: Menampilkan pesan berhasil
end

@enduml
```

## 8. Melihat Pesan Kontak

```plantuml
@startuml
title Sequence Diagram Melihat Pesan Kontak

actor "Admin Konten" as Admin
boundary "Halaman Pesan Kontak" as Halaman
control "Sistem" as Sistem
database "Database" as DB

Admin -> Halaman: Membuka menu pesan kontak
Halaman -> Sistem: Meminta data pesan kontak
Sistem -> DB: Mengambil data pesan kontak
DB --> Sistem: Mengirim data pesan
Sistem --> Halaman: Menampilkan daftar pesan
Admin -> Halaman: Memilih pesan
Halaman -> Sistem: Meminta detail pesan
Sistem -> DB: Mengambil detail pesan
DB --> Sistem: Mengirim detail pesan
Sistem --> Halaman: Menampilkan detail pesan
Halaman --> Admin: Menampilkan pesan kontak

@enduml
```

## 9. Kelola dan Kirim Notifikasi Push

```plantuml
@startuml
title Sequence Diagram Kelola dan Kirim Notifikasi Push

actor "Admin Konten" as Admin
boundary "Form Notifikasi" as Form
control "Sistem" as Sistem
database "Database" as DB
control "Firebase" as Firebase
boundary "Browser Jamaah" as Browser

Admin -> Form: Membuka menu notifikasi
Form --> Admin: Menampilkan form notifikasi
Admin -> Form: Mengisi data notifikasi
Admin -> Form: Klik tombol kirim
Form -> Sistem: Mengirim data notifikasi
Sistem -> Sistem: Memvalidasi data notifikasi

alt Data tidak valid
    Sistem --> Form: Mengirim pesan kesalahan
    Form --> Admin: Menampilkan pesan kesalahan
else Data valid
    Sistem -> DB: Menyimpan notifikasi
    DB --> Sistem: Notifikasi tersimpan
    Sistem --> Form: Mengirim status notifikasi dijadwalkan
    Form --> Admin: Menampilkan pesan berhasil dijadwalkan

    Sistem -> DB: Mengambil token perangkat jamaah
    DB --> Sistem: Mengirim token perangkat

    alt Token tidak tersedia
        Sistem -> DB: Memperbarui status menjadi gagal
    else Token tersedia
        Sistem -> Firebase: Mengirim notifikasi
        Firebase ->> Browser: Mengirim notifikasi ke jamaah
        Firebase --> Sistem: Mengirim hasil pengiriman
        Sistem -> DB: Memperbarui status pengiriman
    end
end

@enduml
```

## 10. Pengiriman Notifikasi Terjadwal

```plantuml
@startuml
title Sequence Diagram Pengiriman Notifikasi Terjadwal

actor "Admin Konten" as Admin
boundary "Form Jadwal Notifikasi" as Form
control "Sistem" as Sistem
control "Scheduler" as Scheduler
database "Database" as DB
control "Firebase" as Firebase
boundary "Browser Jamaah" as Browser

Admin -> Form: Mengatur jadwal notifikasi
Form -> Sistem: Mengirim data jadwal
Sistem -> Sistem: Memvalidasi data jadwal

alt Data tidak valid
    Sistem --> Form: Mengirim pesan kesalahan
    Form --> Admin: Menampilkan pesan kesalahan
else Data valid
    Sistem -> DB: Menyimpan notifikasi dengan status terjadwal
    DB --> Sistem: Jadwal notifikasi tersimpan
    Sistem --> Form: Mengirim status berhasil
    Form --> Admin: Menampilkan pesan berhasil
end

Scheduler -> Sistem: Memeriksa notifikasi terjadwal
Sistem -> DB: Mengambil notifikasi yang sudah jatuh tempo
DB --> Sistem: Mengirim data notifikasi

alt Tidak ada notifikasi jatuh tempo
    Sistem --> Scheduler: Tidak ada notifikasi dikirim
else Ada notifikasi jatuh tempo
    Sistem -> DB: Mengubah status menjadi antre
    Sistem -> DB: Mengambil token perangkat jamaah
    DB --> Sistem: Mengirim token perangkat

    alt Token tidak tersedia
        Sistem -> DB: Memperbarui status menjadi gagal
    else Token tersedia
        Sistem -> Firebase: Mengirim notifikasi
        Firebase ->> Browser: Mengirim notifikasi ke jamaah
        Firebase --> Sistem: Mengirim hasil pengiriman
        Sistem -> DB: Memperbarui status pengiriman
    end
end

@enduml
```

## 11. Kelola Data Keuangan

Diagram ini dapat digunakan untuk proses kelola infak, santunan yatim, donasi pembangunan, dan pengeluaran.

```plantuml
@startuml
title Sequence Diagram Kelola Data Keuangan

actor "Admin Keuangan" as Admin
boundary "Form Keuangan" as Form
control "Sistem" as Sistem
database "Database" as DB

Admin -> Form: Membuka menu keuangan
Form -> Sistem: Meminta data keuangan
Sistem -> DB: Mengambil data keuangan
DB --> Sistem: Mengirim data keuangan
Sistem --> Form: Menampilkan data keuangan
Admin -> Form: Tambah, ubah, atau hapus data
Form -> Sistem: Mengirim data keuangan
Sistem -> Sistem: Memvalidasi data

alt Data tidak valid
    Sistem --> Form: Mengirim pesan kesalahan
    Form --> Admin: Menampilkan pesan kesalahan
else Data valid
    Sistem -> DB: Menyimpan perubahan data
    DB --> Sistem: Data berhasil disimpan
    Sistem --> Form: Mengirim status berhasil
    Form --> Admin: Menampilkan pesan berhasil
end

@enduml
```

## 12. Melihat Ringkasan Keuangan

```plantuml
@startuml
title Sequence Diagram Melihat Ringkasan Keuangan

actor "Admin Keuangan" as Admin
boundary "Halaman Ringkasan" as Halaman
control "Sistem" as Sistem
database "Database" as DB

Admin -> Halaman: Membuka menu ringkasan keuangan
Halaman -> Sistem: Meminta data ringkasan
Sistem -> DB: Mengambil data pemasukan dan pengeluaran
DB --> Sistem: Mengirim data keuangan
Sistem -> Sistem: Menghitung total dan saldo
Sistem --> Halaman: Mengirim hasil ringkasan
Halaman --> Admin: Menampilkan ringkasan keuangan

@enduml
```

## 13. Export Laporan Keuangan

```plantuml
@startuml
title Sequence Diagram Export Laporan Keuangan

actor "Admin Keuangan" as Admin
boundary "Halaman Ringkasan" as Halaman
control "Sistem" as Sistem
database "Database" as DB
boundary "Browser" as Browser

Admin -> Halaman: Membuka menu ringkasan keuangan
Halaman --> Admin: Menampilkan form export laporan
Admin -> Halaman: Memilih rentang waktu
Admin -> Halaman: Klik tombol unduh Excel
Halaman -> Sistem: Mengirim permintaan unduh laporan
Sistem -> Sistem: Menentukan rentang periode laporan
Sistem -> DB: Mengambil data laporan sesuai periode
DB --> Sistem: Mengirim data laporan
Sistem -> Sistem: Membuat file Excel
Sistem --> Browser: Mengirim file Excel
Browser --> Admin: Mengunduh file Excel

@enduml
```

## 14. Kelola Akun Panel

```plantuml
@startuml
title Sequence Diagram Kelola Akun Panel

actor "Super Admin" as Admin
boundary "Form Akun Panel" as Form
control "Sistem" as Sistem
database "Database" as DB

Admin -> Form: Membuka menu kelola akun
Form -> Sistem: Meminta data akun panel
Sistem -> DB: Mengambil data akun
DB --> Sistem: Mengirim data akun
Sistem --> Form: Menampilkan daftar akun
Admin -> Form: Tambah atau ubah akun
Form -> Sistem: Mengirim data akun
Sistem -> Sistem: Memvalidasi data akun

alt Data tidak valid
    Sistem --> Form: Mengirim pesan kesalahan
    Form --> Admin: Menampilkan pesan kesalahan
else Data valid
    Sistem -> DB: Menyimpan data akun
    DB --> Sistem: Akun berhasil disimpan
    Sistem --> Form: Mengirim status berhasil
    Form --> Admin: Menampilkan pesan berhasil
end

@enduml
```

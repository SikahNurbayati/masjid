# Sequence Diagram Sistem Informasi Masjid Jami Arrahmah

Dokumen ini berisi rancangan sequence diagram berdasarkan use case dan activity diagram yang diberikan, serta disesuaikan dengan struktur project Laravel dan Filament pada aplikasi Masjid Jami Arrahmah.

## 1. Login Panel Admin

Sequence ini mencakup login Super Admin, Admin Konten, Admin Keuangan, dan Admin Pembangunan. Perbedaan keluaran berada pada menu yang ditampilkan sesuai role pengguna.

```plantuml
@startuml
title Sequence Diagram Login Panel Admin

actor "Admin/Super Admin" as Admin
boundary "Halaman Sign-in" as SignIn
boundary "Login Filament" as Login
control "Laravel Auth" as Auth
control "EnsurePanelAccess" as Access
control "UserRole" as Role
database "users" as Users
boundary "Dashboard Admin" as Dashboard

Admin -> SignIn: Membuka /admin/sign-in
SignIn -> SignIn: PanelEntry::grant()
SignIn --> Login: Redirect ke halaman login
Admin -> Login: Mengisi email dan kata sandi
Login -> Auth: Validasi kredensial
Auth -> Users: Cari user berdasarkan email
Users --> Auth: Data user

alt Kredensial tidak valid
    Auth --> Login: Autentikasi gagal
    Login --> Admin: Tampilkan pesan kesalahan
else Kredensial valid
    Auth --> Login: Autentikasi berhasil
    Login -> Access: Periksa akses panel
    Access -> Role: canAccessPanel(user)
    Role --> Access: true / false

    alt Role tidak diizinkan
        Access --> Login: Tolak akses
        Login --> Admin: Tampilkan pesan akses ditolak
    else Role diizinkan
        Access --> Dashboard: Masuk dashboard
        Dashboard -> Role: Tentukan menu berdasarkan role
        Role --> Dashboard: Menu CMS, Notifikasi, Keuangan, Pembangunan, atau Akun
        Dashboard --> Admin: Tampilkan dashboard sesuai hak akses
    end
end

@enduml
```

## 2. Logout Admin

```plantuml
@startuml
title Sequence Diagram Logout Admin

actor "Admin/Super Admin" as Admin
boundary "Panel Filament" as Panel
control "LogoutController" as Logout
control "Laravel Auth" as Auth
collections "Session" as Session
boundary "Login Filament" as Login

Admin -> Panel: Klik Logout
Panel -> Logout: POST /admin/logout
Logout -> Auth: logout()
Auth -> Session: Hapus sesi autentikasi
Session --> Auth: Sesi berakhir
Logout --> Login: Redirect ke halaman login
Login --> Admin: Tampilkan halaman login

@enduml
```

## 3. Mengakses Informasi Publik

Sequence ini mencakup halaman beranda, profil, kegiatan, arisma, donasi, dan jadwal salat.

```plantuml
@startuml
title Sequence Diagram Mengakses Informasi Publik

actor "Jamaah" as Jamaah
boundary "Browser" as Browser
control "Laravel Route" as Route
control "Controller Publik" as Controller
control "ViewModel/Support" as Support
database "Database CMS" as DB
boundary "Blade View" as View

Jamaah -> Browser: Membuka halaman publik
Browser -> Route: GET /, /profile, /activities, /arisma, /donation
Route -> Controller: Teruskan request sesuai route
Controller -> Support: Siapkan data publik
Support -> DB: Ambil konten CMS dan data terkait
DB --> Support: Data halaman
Support --> Controller: Data siap tampil
Controller -> View: Render Blade
View --> Browser: HTML halaman publik
Browser --> Jamaah: Tampilkan informasi masjid

@enduml
```

## 4. Mengirim Pesan Kontak

```plantuml
@startuml
title Sequence Diagram Mengirim Pesan Kontak

actor "Jamaah" as Jamaah
boundary "Halaman Kontak" as ContactPage
control "ContactController" as Controller
control "Validator" as Validator
entity "ContactMessage" as ContactMessage
database "contact_messages" as DB

Jamaah -> ContactPage: Membuka halaman kontak
ContactPage -> Controller: GET /contact
Controller --> ContactPage: Tampilkan form kontak
Jamaah -> ContactPage: Isi nama, email, pesan
ContactPage -> Controller: POST /contact
Controller -> Validator: Validasi input

alt Data tidak valid
    Validator --> Controller: Error validasi
    Controller --> ContactPage: Redirect dengan pesan error
    ContactPage --> Jamaah: Tampilkan kesalahan
else Data valid
    Validator --> Controller: Data valid
    Controller -> ContactMessage: create(data)
    ContactMessage -> DB: Simpan pesan
    DB --> ContactMessage: Pesan tersimpan
    Controller --> ContactPage: Redirect dengan contact_sent
    ContactPage --> Jamaah: Tampilkan notifikasi berhasil
end

@enduml
```

## 5. Mengaktifkan Notifikasi Web

Sequence ini mengikuti implementasi `resources/views/partials/firebase.blade.php`, `FcmController`, dan model `FcmToken`.

```plantuml
@startuml
title Sequence Diagram Mengaktifkan Notifikasi Web

actor "Jamaah" as Jamaah
boundary "Browser/PWA" as Browser
control "Firebase Script" as Script
control "Service Worker" as SW
control "Firebase Messaging" as FCM
control "FcmController" as Controller
entity "FcmToken" as TokenModel
database "fcm_tokens" as DB

Jamaah -> Browser: Klik Izinkan notifikasi
Browser -> Script: Jalankan requestBrowserNotificationPermission()
Script -> Browser: Cek secure context, dukungan Notification, mode PWA iOS

alt Browser tidak mendukung atau iOS belum dibuka dari Home Screen
    Script --> Browser: Tampilkan informasi fitur tidak dapat digunakan
    Browser --> Jamaah: Tampilkan pesan arahan
else Browser mendukung
    Script -> Browser: Notification.requestPermission()

    alt Izin ditolak
        Browser --> Script: permission = denied
        Script --> Browser: Tampilkan pemberitahuan notifikasi diblokir
    else Izin diberikan
        Browser --> Script: permission = granted
        Script -> SW: Register firebase-messaging-sw.js
        SW --> Script: Service worker aktif
        Script -> FCM: getToken(vapidKey, serviceWorker)
        FCM --> Script: Token FCM
        Script -> Controller: POST /fcm/register {token}
        Controller -> Controller: Validasi token
        Controller -> TokenModel: updateOrCreate(token_hash)
        TokenModel -> DB: Simpan/perbarui token, platform, user_agent
        DB --> TokenModel: Token tersimpan
        Controller --> Script: {ok: true}
        Script --> Browser: Notifikasi berhasil diaktifkan
    end
end

@enduml
```

## 6. Melakukan Donasi Online

```plantuml
@startuml
title Sequence Diagram Melakukan Donasi Online

actor "Jamaah" as Jamaah
boundary "Halaman Donasi" as DonationPage
control "DonationController" as Controller
control "DonationPageContent" as Content
control "DonationTotals" as Totals
control "Validator" as Validator
control "Storage Public" as Storage
entity "Donation" as Donation
database "donations" as DB

Jamaah -> DonationPage: Membuka halaman donasi
DonationPage -> Controller: GET /donation
Controller -> Content: instance()
Content --> Controller: Kategori dan metode pembayaran
Controller -> Totals: progressByCategory()
Totals -> DB: Hitung total donasi per kategori
DB --> Totals: Total donasi
Controller --> DonationPage: Render form donasi dan progres

Jamaah -> DonationPage: Isi data, pilih kategori, metode, unggah bukti
DonationPage -> Controller: POST /donation
Controller -> Content: Ambil kategori dan metode valid
Controller -> Validator: Validasi data donasi dan bukti transfer

alt Data tidak valid
    Validator --> Controller: Error validasi
    Controller --> DonationPage: Kembali dengan pesan error
    DonationPage --> Jamaah: Tampilkan kesalahan
else Data valid
    Validator --> Controller: Data valid
    Controller -> Storage: Simpan file receipt ke disk public
    Storage --> Controller: receipt_path
    Controller -> Donation: create(data, source=website)
    Donation -> DB: Simpan donasi
    DB --> Donation: Donasi tersimpan
    Donation -> Totals: Hapus cache statistik donasi
    Controller --> DonationPage: Redirect dengan status berhasil
    DonationPage --> Jamaah: Tampilkan pesan terima kasih
end

@enduml
```

## 7. Kelola Konten Website

Sequence ini mencakup menu CMS seperti Beranda, Profil/Sejarah, Donasi, Header Navigasi, dan Kegiatan/Jadwal.

```plantuml
@startuml
title Sequence Diagram Kelola Konten Website

actor "Admin Konten/Super Admin" as Admin
boundary "Panel CMS Filament" as Panel
control "Middleware Akses CMS" as Middleware
control "Form CMS" as Form
control "Validator" as Validator
entity "Model Konten CMS" as Model
database "Database CMS" as DB
control "PublicPageCache" as Cache

Admin -> Panel: Membuka menu Kelola Konten Website
Panel -> Middleware: Periksa role CMS/Admin

alt Tidak memiliki akses
    Middleware --> Panel: Tolak akses
    Panel --> Admin: Tampilkan akses ditolak
else Memiliki akses
    Middleware --> Panel: Akses diterima
    Panel -> Model: Ambil data konten
    Model -> DB: Query data halaman
    DB --> Model: Data konten
    Panel --> Admin: Tampilkan form konten
    Admin -> Panel: Ubah data konten dan klik Simpan
    Panel -> Form: Kirim state form
    Form -> Validator: Validasi data

    alt Data tidak valid
        Validator --> Form: Error validasi
        Panel --> Admin: Tampilkan pesan kesalahan
    else Data valid
        Validator --> Form: Data valid
        Form -> Model: Simpan perubahan
        Model -> DB: Insert/update data CMS
        DB --> Model: Perubahan tersimpan
        Model -> Cache: Hapus cache halaman publik
        Panel --> Admin: Tampilkan notifikasi berhasil
    end
end

@enduml
```

## 8. Melihat Pesan Kontak

```plantuml
@startuml
title Sequence Diagram Melihat Pesan Kontak

actor "Admin Konten/Super Admin" as Admin
boundary "Panel CMS Filament" as Panel
control "ContactMessageResource" as Resource
entity "ContactMessage" as ContactMessage
database "contact_messages" as DB

Admin -> Panel: Membuka menu Pesan Kontak
Panel -> Resource: Request daftar pesan
Resource -> ContactMessage: Query pesan kontak
ContactMessage -> DB: Ambil data pesan
DB --> ContactMessage: Daftar pesan
ContactMessage --> Resource: Collection pesan

alt Pesan belum tersedia
    Resource --> Panel: Data kosong
    Panel --> Admin: Tampilkan informasi belum ada pesan
else Pesan tersedia
    Resource --> Panel: Tampilkan daftar pesan
    Admin -> Panel: Pilih salah satu pesan
    Panel -> Resource: Request detail pesan
    Resource -> ContactMessage: Ambil record
    ContactMessage -> DB: Query detail pesan
    DB --> ContactMessage: Detail pesan
    Resource --> Panel: Detail pesan
    Panel --> Admin: Tampilkan isi pesan kontak
end

@enduml
```

## 9. Kelola dan Kirim Notifikasi Push

```plantuml
@startuml
title Sequence Diagram Kelola dan Kirim Notifikasi Push

actor "Admin Konten/Super Admin" as Admin
boundary "Panel Notifikasi" as Panel
control "Notification Controller" as Controller
entity "PushNotification" as Notification
database "Basis Data" as DB
control "SendPushNotificationJob" as Job
control "FcmNotificationService" as Service
control "Firebase Cloud Messaging" as FCM
boundary "Browser Jamaah" as Browser

Admin -> Panel: Membuka menu Kirim Notifikasi
Panel --> Admin: Tampilkan form notifikasi
Admin -> Panel: Isi judul, pesan, target, halaman tujuan
Panel -> Controller: Mengirim data notifikasi
Controller -> Controller: Memvalidasi data notifikasi

alt Data tidak valid
    Controller --> Panel: Mengembalikan pesan kesalahan
    Panel --> Admin: Tampilkan pesan kesalahan
else Data valid
    Controller -> Notification: Menyiapkan data notifikasi
    Notification -> DB: Menyimpan notifikasi dengan status antre
    DB --> Notification: Notifikasi tersimpan
    Controller -> Job: Menjalankan job pengiriman
    Controller --> Panel: Notifikasi berhasil dijadwalkan
    Panel --> Admin: Tampilkan pemberitahuan antrean pengiriman

    note over Job
        Job berjalan di latar belakang.
        Hasil akhir pengiriman disimpan
        sebagai status notifikasi.
    end note

    Job -> Service: Memproses pengiriman notifikasi
    Service -> DB: Mengambil token aktif sesuai target
    DB --> Service: Daftar token aktif

    alt Token tidak tersedia
        Service --> Job: Tidak ada perangkat aktif
        Job -> DB: Memperbarui status menjadi gagal
    else Token tersedia
        Service -> FCM: Mengirim pesan ke token perangkat
        FCM ->> Browser: Mengirim notifikasi ke perangkat jamaah
        FCM --> Service: Mengembalikan hasil pengiriman
        Service -> DB: Menonaktifkan token tidak valid jika ada
        Service --> Job: Statistik berhasil dan gagal
        Job -> DB: Memperbarui status terkirim, sebagian, atau gagal
    end

    opt Admin melihat riwayat notifikasi
        Admin -> Panel: Membuka riwayat notifikasi
        Panel -> Controller: Meminta status pengiriman
        Controller -> DB: Mengambil data notifikasi
        DB --> Controller: Status dan statistik pengiriman
        Controller --> Panel: Menampilkan riwayat notifikasi
        Panel --> Admin: Tampilkan hasil pengiriman
    end
end

@enduml
```

## 10. Kelola Infak, Santunan Yatim, Donasi Pembangunan, dan Pengeluaran

Sequence ini mencakup activity Kelola Infak, Kelola Santunan Yatim, Kelola Donasi Pembangunan, dan Kelola Pengeluaran. Perbedaan utamanya berada pada model dan scope data yang dikelola.

```plantuml
@startuml
title Sequence Diagram Kelola Transaksi Keuangan

actor "Admin Keuangan/Admin Pembangunan/Super Admin" as Admin
boundary "Panel Keuangan Filament" as Panel
control "Middleware Akses Keuangan" as Middleware
control "Resource/Form Keuangan" as Resource
control "Validator" as Validator
entity "Donation/Expense" as Model
database "donations / expenses" as DB
control "FinanceSummary" as Summary
control "DonationTotals" as DonationTotals

Admin -> Panel: Membuka menu Infak/Santunan/Pembangunan/Pengeluaran
Panel -> Middleware: Periksa role dan scope akses

alt Tidak memiliki akses
    Middleware --> Panel: Tolak akses
    Panel --> Admin: Tampilkan akses ditolak
else Memiliki akses
    Middleware --> Panel: Akses diterima
    Panel -> Resource: Tampilkan daftar/form data
    Resource -> Model: Query data sesuai scope
    Model -> DB: Ambil data transaksi
    DB --> Model: Data transaksi
    Resource --> Panel: Tampilkan data
    Admin -> Panel: Tambah/ubah/hapus data
    Panel -> Resource: Submit aksi
    Resource -> Validator: Validasi input

    alt Data tidak valid
        Validator --> Resource: Error validasi
        Panel --> Admin: Tampilkan pesan kesalahan
    else Data valid
        Validator --> Resource: Data valid
        Resource -> Model: Simpan atau hapus data
        Model -> DB: Insert/update/delete
        DB --> Model: Perubahan tersimpan
        Model -> Summary: Hitung ulang ringkasan saat dibutuhkan
        Model -> DonationTotals: Hapus cache progres donasi jika donation berubah
        Panel --> Admin: Tampilkan notifikasi berhasil
    end
end

@enduml
```

## 11. Melihat Ringkasan Keuangan

```plantuml
@startuml
title Sequence Diagram Melihat Ringkasan Keuangan

actor "Admin Keuangan/Super Admin" as Admin
boundary "Halaman Ringkasan Keuangan" as Page
control "FinanceScope" as Scope
control "FinanceSummary" as Summary
database "donations" as Donations
database "expenses" as Expenses

Admin -> Page: Membuka ringkasan keuangan
Page -> Scope: Tentukan scope masjid/pembangunan
Scope --> Page: Query scope
Page -> Summary: totalIncome(scope)
Summary -> Donations: SUM(amount)
Donations --> Summary: Total pemasukan
Page -> Summary: totalExpenses(scope)
Summary -> Expenses: SUM(amount)
Expenses --> Summary: Total pengeluaran
Page -> Summary: balance(scope)
Summary --> Page: Saldo akhir
Page -> Summary: incomeByCategory(scope), lastMonthsTotals()
Summary -> Donations: Ambil agregasi pemasukan
Summary -> Expenses: Ambil agregasi pengeluaran
Donations --> Summary: Data pemasukan
Expenses --> Summary: Data pengeluaran
Summary --> Page: Ringkasan, grafik, dan kategori
Page --> Admin: Tampilkan ringkasan keuangan

@enduml
```

## 12. Export Laporan Keuangan

```plantuml
@startuml
title Sequence Diagram Export Laporan Keuangan

actor "Admin Keuangan/Super Admin" as Admin
boundary "Form Export Keuangan" as Form
control "FinanceExportForm" as ExportForm
control "FinanceMonthlyExport" as Export
control "FinanceScope" as Scope
database "donations" as Donations
database "expenses" as Expenses
boundary "File XLSX/CSV" as File

Admin -> Form: Pilih periode laporan
Form -> ExportForm: Submit export
ExportForm -> ExportForm: Validasi periode

alt Periode tidak valid
    ExportForm --> Form: Error validasi
    Form --> Admin: Tampilkan pesan kesalahan
else Periode valid
    ExportForm -> Scope: Tentukan scope laporan
    Scope --> ExportForm: Scope masjid/pembangunan
    ExportForm -> Export: resolvePeriod(period)
    Export --> ExportForm: Tanggal awal, akhir, label
    ExportForm -> Export: monthlySummaryRows(range, scope)
    Export -> Donations: Ambil pemasukan periode
    Export -> Expenses: Ambil pengeluaran periode
    Donations --> Export: Data donasi
    Expenses --> Export: Data pengeluaran
    Export -> File: Buat file laporan
    File --> ExportForm: Stream download
    ExportForm --> Admin: Unduh laporan keuangan
end

@enduml
```

## 13. Kelola Akun Panel

```plantuml
@startuml
title Sequence Diagram Kelola Akun Panel

actor "Super Admin" as SuperAdmin
boundary "Panel Kelola Akun" as Panel
control "PanelUserResource" as Resource
control "PanelUserAccess" as Access
control "PanelUserForm" as Form
entity "User" as User
database "users" as DB

SuperAdmin -> Panel: Membuka menu Kelola Akun Panel
Panel -> Access: Pastikan role Administrator penuh

alt Bukan Super Admin
    Access --> Panel: Tolak akses
    Panel --> SuperAdmin: Tampilkan akses ditolak
else Super Admin
    Access --> Panel: Akses diterima
    Panel -> Resource: Tampilkan daftar akun panel
    Resource -> User: Query akun panel
    User -> DB: Ambil user dengan role panel
    DB --> User: Data akun
    Resource --> Panel: Daftar akun
    SuperAdmin -> Panel: Tambah/ubah akun dan role
    Panel -> Form: Submit data akun
    Form -> Access: Validasi role yang boleh diberikan
    Form -> Form: Validasi nama, email, password, role

    alt Data tidak valid
        Form --> Panel: Error validasi
        Panel --> SuperAdmin: Tampilkan pesan kesalahan
    else Data valid
        Form -> User: Simpan akun panel
        User -> DB: Insert/update user
        DB --> User: Akun tersimpan
        Panel --> SuperAdmin: Tampilkan notifikasi berhasil
    end
end

@enduml
```

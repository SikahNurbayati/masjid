# Diagram Sistem Informasi Masjid

Diagram dibuat dari struktur kelas aplikasi, model Eloquent, migrasi, dan skema PostgreSQL lokal pada project terbaru.

## Berkas siap pakai

- `class-diagram-masjid.png` dan `class-diagram-masjid.pdf`
- `erd-masjid.png` dan `erd-masjid.pdf`
- `generate_classic_diagrams.py` sebagai sumber diagram yang dapat diregenerasi

## Ruang lingkup

Class diagram memuat seluruh 23 model Eloquent aktif dan menggunakan tampilan UML klasik monokrom: kotak siku-siku dengan header abu-abu, tiga kompartemen (nama kelas, atribut, dan operasi), stereotype, composition, association, serta multiplicity. Service dan queued job tidak dicampur ke diagram domain utama agar ERD dapat diturunkan secara konsisten dari kelas persisten.

ERD memuat 23 tabel domain yang diturunkan dari kelas persisten pada class diagram dan menggunakan bentuk tabel klasik: header abu-abu, kolom PK/FK, nama atribut, tipe data, garis orthogonal, dan simbol Crow's Foot tepat di ujung relasi. Lima foreign key aktual membentuk relasi; tabel lainnya tetap ditampilkan tanpa garis agar tidak menciptakan relasi asumtif.

## Caption yang disarankan

**Gambar X.X Class Diagram Sistem Informasi Masjid Jami Ar-Rahmah**

Class diagram menggambarkan pembagian tanggung jawab sistem ke dalam lapisan presentation, application, queue, dan domain model. Controller menangani permintaan pengguna, layanan aplikasi menjalankan proses bisnis keuangan dan notifikasi, sedangkan model merepresentasikan data yang disimpan dalam basis data. Pengiriman push notification dipisahkan ke dalam `SendPushNotificationJob` agar diproses melalui antrean.

**Gambar X.X Entity Relationship Diagram Sistem Informasi Masjid Jami Ar-Rahmah**

ERD menggambarkan struktur data yang diturunkan dari model persisten. Relasi utama terdapat antara `users` dengan `fcm_tokens` dan `push_notifications`, serta antara tabel induk dan tabel detail pada konten beranda. Foreign key pada data notifikasi bersifat opsional dan menggunakan aturan `SET NULL`, sedangkan detail konten beranda menggunakan aturan `CASCADE`.

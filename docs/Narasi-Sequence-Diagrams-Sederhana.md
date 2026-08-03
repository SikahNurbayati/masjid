# Narasi Sequence Diagram Sistem Informasi Masjid Jami Arrahmah

## 1. Sequence Diagram Login Admin

Berdasarkan Gambar 4.21, proses login dimulai ketika admin membuka halaman login dan memasukkan email serta password. Sistem memvalidasi data tersebut ke database. Apabila data tidak sesuai, sistem menampilkan pesan kesalahan. Apabila data valid, admin diarahkan ke dashboard sesuai hak aksesnya.

## 2. Sequence Diagram Logout Admin

Berdasarkan Gambar 4.22, proses logout dimulai ketika admin menekan tombol logout pada dashboard. Sistem menghapus sesi login yang sedang aktif, kemudian mengarahkan admin kembali ke halaman login.

## 3. Sequence Diagram Mengakses Informasi Publik

Berdasarkan Gambar 4.23, jamaah membuka website dan memilih informasi publik yang ingin dilihat. Sistem mengambil data dari database sesuai halaman yang dibuka, kemudian menampilkannya kepada jamaah melalui halaman website.

## 4. Sequence Diagram Mengirim Pesan Kontak

Berdasarkan Gambar 4.24, jamaah membuka form kontak, mengisi data pesan, lalu menekan tombol kirim. Sistem memvalidasi data yang dikirim. Jika data valid, pesan disimpan ke database dan sistem menampilkan pesan berhasil. Jika tidak valid, sistem menampilkan pesan kesalahan.

## 5. Sequence Diagram Mengaktifkan Notifikasi Web

Berdasarkan Gambar 4.25, proses notifikasi web dimulai ketika jamaah membuka website. Sistem memuat script notifikasi dan mendaftarkan service worker. Jika browser mendukung notifikasi, browser dapat menampilkan permintaan izin secara otomatis, sedangkan Safari memerlukan klik tombol izinkan notifikasi. Jika izin diberikan, browser mengambil token dari Firebase dan sistem menyimpannya ke database.

## 6. Sequence Diagram Melakukan Donasi

Berdasarkan Gambar 4.26, jamaah membuka halaman donasi, mengisi data donatur, memilih kategori dan metode pembayaran, serta mengunggah bukti pembayaran. Sistem memvalidasi data donasi. Apabila data valid, donasi disimpan ke database dan sistem menampilkan pesan berhasil.

## 7. Sequence Diagram Kelola Konten Website

Berdasarkan Gambar 4.27, admin konten membuka menu kelola konten dan sistem menampilkan data konten dari database. Admin melakukan perubahan data, kemudian menyimpannya. Sistem memvalidasi data dan menyimpan perubahan ke database apabila data valid.

## 8. Sequence Diagram Melihat Pesan Kontak

Berdasarkan Gambar 4.28, admin konten membuka menu pesan kontak. Sistem mengambil daftar pesan dari database dan menampilkannya pada halaman pesan kontak. Admin dapat memilih salah satu pesan untuk melihat detail pesan yang dikirim oleh jamaah.

## 9. Sequence Diagram Kelola dan Kirim Notifikasi Push

Berdasarkan Gambar 4.29, admin konten mengisi form notifikasi dan menekan tombol kirim. Sistem memvalidasi data, menyimpan notifikasi ke database, lalu mengambil token perangkat jamaah. Jika token tersedia, sistem mengirim notifikasi melalui Firebase dan memperbarui status pengiriman pada database.

## 10. Sequence Diagram Pengiriman Notifikasi Terjadwal

Berdasarkan Gambar 4.30, admin konten mengatur jadwal notifikasi dan sistem menyimpannya dengan status terjadwal. Scheduler kemudian memeriksa notifikasi yang sudah jatuh tempo. Jika terdapat notifikasi yang harus dikirim, sistem mengambil token perangkat, mengirim notifikasi melalui Firebase, dan memperbarui status pengiriman.

## 11. Sequence Diagram Kelola Data Keuangan

Berdasarkan Gambar 4.31, admin keuangan membuka menu keuangan dan sistem menampilkan data dari database. Admin dapat menambah, mengubah, atau menghapus data keuangan. Sistem memvalidasi data tersebut dan menyimpan perubahan apabila data valid.

## 12. Sequence Diagram Melihat Ringkasan Keuangan

Berdasarkan Gambar 4.32, admin keuangan membuka menu ringkasan keuangan. Sistem mengambil data pemasukan dan pengeluaran dari database, menghitung total serta saldo akhir, kemudian menampilkan hasil ringkasan kepada admin.

## 13. Sequence Diagram Export Laporan Keuangan

Berdasarkan Gambar 4.33, admin keuangan membuka menu ringkasan keuangan, memilih rentang waktu, lalu menekan tombol unduh Excel. Sistem mengambil data laporan sesuai periode, membuat file Excel, dan mengirimkannya ke browser untuk diunduh oleh admin.

## 14. Sequence Diagram Kelola Akun Panel

Berdasarkan Gambar 4.34, super admin membuka menu kelola akun panel dan sistem menampilkan data akun dari database. Super admin dapat menambah atau mengubah data akun. Sistem memvalidasi data tersebut dan menyimpannya ke database apabila data valid.

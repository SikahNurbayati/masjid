<?php

return [

    /*
     * Livewire memakai kunci ini saat unggah sementara gagal (bukan validasi form).
     * Jangan pakai :attribute — isinya sering path teknis seperti data.hero_image.<uuid>.
     */
    /*
     * Hanya dipakai jika respons unggah bukan 422 + JSON errors (jaringan, 419, batas proxy, dll.).
     * Satu kalimat — tanpa daftar “kemungkinan”.
     */
    'uploaded' => 'Unggah putus sebelum Laravel memproses file. Paling sering: batas PHP (upload_max_filesize / post_max_size) atau Nginx (client_max_body_size) masih di bawah ukuran file — cek dengan `php -i | grep size`, naikkan ke 32M. Lokal: `composer run dev` atau `php -d upload_max_filesize=32M -d post_max_size=32M artisan serve`. Jika baru mengubah .env: `php artisan config:clear`.',

    'upload_post_too_large' => 'Body unggahan melebihi post_max_size (PHP) atau batas proxy. Naikkan upload_max_filesize & post_max_size (mis. 32M), lalu coba lagi.',

    'mimetypes' => 'Format file tidak sesuai. Hanya :values yang diperbolehkan (lihat petunjuk di atas).',

    'max' => [
        'file' => 'File terlalu besar. Maksimal :max kilobyte — kompres atau pilih file lebih kecil, lalu unggah ulang.',
        'array' => 'Jumlah berkas melebihi batas (:max item).',
    ],

    'min' => [
        'file' => 'File terlalu kecil (minimal :min kilobyte).',
    ],

    /*
     * Nama field untuk pesan validasi (tanpa UUID Livewire).
     */
    'attributes' => [
        'data.hero_image' => 'gambar latar hero',
        'data.about_images' => 'galeri gambar',
        'data.support_image' => 'gambar blok dukungan',
        'data.events_image' => 'gambar blok kegiatan',
        'data.logo_path' => 'logo',
        'data.background_image' => 'gambar latar header',
        'data.receipt_path' => 'bukti pembayaran',
        'receipt' => 'bukti pembayaran',
        'data.video_file' => 'file video',
    ],

];

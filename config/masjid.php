<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Path panel Filament (bukan /admin baku)
    |--------------------------------------------------------------------------
    |
    | Ganti di production, mis. panel-mra-9f2a. Pengunjung yang mengetik /admin
    | tidak akan menemukan halaman login jika path ini bukan "admin".
    |
    */
    'admin_panel_path' => env('ADMIN_PANEL_PATH', 'admin'),

    /*
    | Tampilkan tautan "Sign in" di beranda. Default true — login boleh terlihat;
    | akses tetap dilindungi username/password dan peran panel.
    */
    'show_admin_sign_in_link' => (bool) env('SHOW_ADMIN_SIGN_IN_LINK', true),

    /*
    | Wajib lewat tombol Sign in (session gate). Mengetik /admin di URL diblokir.
    */
    'require_sign_in_gate' => (bool) env('PANEL_REQUIRE_SIGN_IN_GATE', true),

    /*
    | Lapisan HTTP Basic Auth sebelum form login Filament (opsional).
    | Aktifkan hanya jika ADMIN_USER dan ADMIN_PASS diisi.
    */
    'admin_basic_auth' => [
        'enabled' => (bool) env('ADMIN_BASIC_AUTH_ENABLED', false),
        'user' => env('ADMIN_USER'),
        'pass' => env('ADMIN_PASS'),
    ],

];

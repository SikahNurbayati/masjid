<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Metode perhitungan (Aladhan API)
    |--------------------------------------------------------------------------
    | Lihat: https://aladhan.com/calculation-methods
    | 11 = Umm al-Qura (umum dipakai di kawasan Asia Tenggara)
    */
    'aladhan_method' => (int) env('PRAYER_CALC_METHOD', 11),

    'timezone' => env('PRAYER_TIMEZONE', 'Asia/Jakarta'),

    'cache_seconds' => (int) env('PRAYER_CACHE_SECONDS', 3600),
];

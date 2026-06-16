<?php

namespace App\Support;

final class Rupiah
{
    /**
     * Tampilan ribuan Indonesia (titik), tanpa prefiks "Rp".
     */
    public static function format(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        // String selalu lewat parse(): titik = pemisah ribuan ID. Jangan pakai is_numeric()
        // pada string — PHP menganggap "1.0000" sebagai float 1.0 sehingga digit "lenyap".
        if (is_string($value)) {
            $n = self::parse($value);
        } elseif (is_int($value) || is_float($value)) {
            $n = (int) round($value);
        } elseif (is_numeric($value)) {
            $n = (int) round((float) $value);
        } else {
            $n = self::parse((string) $value);
        }

        return number_format(max(0, $n), 0, ',', '.');
    }

    /**
     * Ambil nilai integer dari string berformat (titik/koma/spasi diabaikan).
     */
    public static function parse(?string $value): int
    {
        if ($value === null || $value === '') {
            return 0;
        }

        return (int) preg_replace('/\D/', '', $value);
    }

    public static function toDecimal(mixed $value): float
    {
        return (float) self::parse((string) $value);
    }
}

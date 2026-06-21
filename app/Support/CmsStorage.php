<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

final class CmsStorage
{
    /**
     * Path web root-relative (mis. /img/hero1.jpg, /storage/cms/...).
     * Tidak memakai APP_URL sehingga aman di production walau .env host salah.
     */
    public static function publicWebPath(string $path): string
    {
        $normalized = ltrim(str_replace('\\', '/', trim($path)), '/');
        if ($normalized === '') {
            return '/';
        }

        return '/'.$normalized;
    }

    /**
     * Cek apakah path konten manajemen mengarah ke berkas yang benar-benar ada (storage public, img/, atau URL absolut).
     */
    public static function storedPublicMediaExists(string $path): bool
    {
        $path = trim($path);
        if ($path === '') {
            return false;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return true;
        }

        if (str_starts_with($path, 'img/')) {
            return is_file(public_path($path));
        }

        return Storage::disk('public')->exists($path);
    }

    /**
     * URL background hero.
     */
    public static function publicHeroBackgroundUrl(?string $stored): string
    {
        $path = is_string($stored) ? trim($stored) : '';
        if ($path === '') {
            return self::publicWebPath('img/hero1.jpg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'img/')) {
            return self::publicWebPath($path);
        }

        if (str_starts_with($path, '/')) {
            return $path;
        }

        return self::publicWebPath('storage/'.ltrim(str_replace('\\', '/', $path), '/'));
    }

    public static function publicUrl(string $path): string
    {
        $path = trim($path);
        if ($path === '') {
            return self::publicWebPath('img/kegiatan1.jpg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, '/')) {
            return $path;
        }

        if (str_starts_with($path, 'img/')) {
            return self::publicWebPath($path);
        }

        return self::publicWebPath('storage/'.ltrim(str_replace('\\', '/', $path), '/'));
    }
}

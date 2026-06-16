<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

final class CmsStorage
{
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
     * URL background hero. Untuk file di disk `public` memakai path root-relative `/storage/...`
     * agar tetap load walau APP_URL beda dengan host di browser (localhost vs 127.0.0.1, dsb).
     */
    public static function publicHeroBackgroundUrl(?string $stored): string
    {
        $path = is_string($stored) ? trim($stored) : '';
        if ($path === '') {
            return asset('img/hero1.jpg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'img/')) {
            return asset($path);
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        return '/storage/'.$normalized;
    }

    public static function publicUrl(string $path): string
    {
        $path = trim($path);
        if ($path === '') {
            return asset('img/kegiatan1.jpg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, '/')) {
            return $path;
        }

        if (str_starts_with($path, 'img/')) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }
}

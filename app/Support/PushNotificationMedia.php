<?php

namespace App\Support;

use App\Models\NotificationSetting;
use App\Models\SiteSettings;

final class PushNotificationMedia
{
    /** Path relatif di `public/` bila konten manajemen belum mengunggah logo push. */
    public const BUILTIN_FALLBACK_PATH = 'img/push-default-icon.jpg';

    public static function normalizeUploadPath(mixed $value): ?string
    {
        $path = CmsMediaPath::normalizeStoredPath($value);

        return $path !== null && $path !== '' ? $path : null;
    }

    /**
     * Ambil path unggahan dari state form (getState + fallback Livewire `$data`).
     */
    public static function extractFormUploadPath(mixed ...$candidates): ?string
    {
        foreach ($candidates as $candidate) {
            $path = self::normalizeUploadPath($candidate);
            if ($path !== null && self::isUsableMediaPath($path)) {
                return $path;
            }
        }

        return null;
    }

    public static function resolveDefaultIconPath(?NotificationSetting $settings = null): string
    {
        $settings ??= NotificationSetting::instance();

        $configured = self::normalizeUploadPath($settings->default_icon_url);
        if ($configured !== null && self::isUsableMediaPath($configured)) {
            return $configured;
        }

        $siteLogo = trim((string) (SiteSettings::instance()->logo_path ?? ''));
        if ($siteLogo !== '' && self::isUsableMediaPath($siteLogo)) {
            return $siteLogo;
        }

        return self::BUILTIN_FALLBACK_PATH;
    }

    public static function resolveNotificationImagePath(
        ?string $notificationImagePath,
        ?NotificationSetting $settings = null,
    ): string {
        $uploaded = self::normalizeUploadPath($notificationImagePath);
        if ($uploaded !== null && self::isUsableMediaPath($uploaded)) {
            return $uploaded;
        }

        return self::resolveDefaultIconPath($settings);
    }

    /**
     * Ikon notifikasi: pakai unggahan per-kirim bila ada, selain itu logo default konten manajemen.
     */
    public static function resolveNotificationIconPath(
        ?string $notificationImagePath,
        ?NotificationSetting $settings = null,
    ): string {
        $uploaded = self::normalizeUploadPath($notificationImagePath);
        if ($uploaded !== null && self::isUsableMediaPath($uploaded)) {
            return $uploaded;
        }

        return self::resolveDefaultIconPath($settings);
    }

    public static function isUsableMediaPath(string $path): bool
    {
        $path = trim(str_replace('\\', '/', $path));
        if ($path === '') {
            return false;
        }

        $basename = strtolower(basename($path));
        if ($basename === 'favicon.ico') {
            return false;
        }

        return CmsStorage::storedPublicMediaExists($path);
    }

    public static function publicRelativeUrl(string $path): string
    {
        $path = trim(str_replace('\\', '/', $path));

        if ($path === '') {
            return '/'.self::BUILTIN_FALLBACK_PATH;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, '/')) {
            return $path;
        }

        if (str_starts_with($path, 'img/')) {
            return '/'.$path;
        }

        return '/storage/'.ltrim($path, '/');
    }

    public static function publicAbsoluteUrl(string $path): string
    {
        $path = trim($path);

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $relative = self::publicRelativeUrl($path);

        if (str_starts_with($relative, 'http://') || str_starts_with($relative, 'https://')) {
            return $relative;
        }

        return rtrim((string) config('app.url'), '/').$relative;
    }
}

<?php

namespace App\Support;

use App\Models\SiteSettings;
use Illuminate\Support\Facades\Route;

final class PushNotificationPageOptions
{
    /**
     * Route publik yang bisa dituju saat notifikasi diklik (sama set navigasi konten manajemen).
     *
     * @return array<string, string>
     */
    public static function baseRouteLabels(): array
    {
        return [
            'home' => 'Beranda',
            'profile' => 'Tentang masjid',
            'activities' => 'Kegiatan',
            'contact' => 'Kontak',
            'donation' => 'Donasi',
            'arisma' => 'ARISMA',
        ];
    }

    /**
     * @return array<string, string> route => label (untuk Filament Select)
     */
    public static function selectOptions(): array
    {
        $labels = self::baseRouteLabels();

        foreach (SiteSettings::instance()->mainNavigationItems() as $item) {
            $route = (string) ($item['route'] ?? '');
            $label = trim((string) ($item['label'] ?? ''));
            if ($route !== '' && $label !== '' && array_key_exists($route, $labels)) {
                $labels[$route] = $label;
            }
        }

        $options = ['' => '— Pakai default pengaturan —'];
        foreach ($labels as $route => $label) {
            if (! Route::has($route)) {
                continue;
            }
            $options[$route] = $label;
        }

        return $options;
    }

    public static function normalizeStoredRoute(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $route = trim($value);
        if ($route === '') {
            return null;
        }

        if (array_key_exists($route, self::baseRouteLabels()) && Route::has($route)) {
            return $route;
        }

        $fromLegacy = self::routeKeyFromStored($route);
        if ($fromLegacy !== null) {
            return $fromLegacy;
        }

        return null;
    }

    public static function routeKeyFromStored(?string $stored): ?string
    {
        $stored = trim((string) $stored);
        if ($stored === '') {
            return null;
        }

        if (array_key_exists($stored, self::baseRouteLabels()) && Route::has($stored)) {
            return $stored;
        }

        if (str_starts_with($stored, 'http://') || str_starts_with($stored, 'https://')) {
            $path = parse_url($stored, PHP_URL_PATH) ?: '/';
            $stored = $path;
        }

        $path = '/'.ltrim($stored, '/');

        foreach (self::baseRouteLabels() as $route => $_label) {
            if (! Route::has($route)) {
                continue;
            }
            $routePath = parse_url(route($route), PHP_URL_PATH) ?: '/';
            if ($routePath === $path || rtrim($routePath, '/') === rtrim($path, '/')) {
                return $route;
            }
        }

        return null;
    }

    public static function donationWithCategoryPath(string $category): string
    {
        $allowed = ['infaq', 'construction', 'orphans'];
        $category = in_array($category, $allowed, true) ? $category : 'infaq';

        return '/donation?category='.$category;
    }

    public static function routineActivityPath(string $routineId): string
    {
        $routineId = trim($routineId);
        if ($routineId === '' || ! Route::has('activities.show')) {
            return self::resolveClickPath('activities');
        }

        $path = parse_url(route('activities.show', ['type' => 'routine', 'id' => $routineId]), PHP_URL_PATH) ?: '/activities';

        return $path === '' ? '/activities' : $path;
    }

    /**
     * Path relatif untuk klik notifikasi (cocok semua origin: localhost, 127.0.0.1, masjid.test).
     */
    public static function resolveClickPath(?string $stored): string
    {
        $route = self::normalizeStoredRoute($stored);
        if ($route !== null && Route::has($route)) {
            $path = parse_url(route($route), PHP_URL_PATH) ?: '/';

            return $path === '' ? '/' : $path;
        }

        $stored = trim((string) $stored);
        if ($stored === '') {
            return '/';
        }

        if (str_starts_with($stored, 'http://') || str_starts_with($stored, 'https://')) {
            $path = parse_url($stored, PHP_URL_PATH) ?: '/';

            return $path === '' ? '/' : $path;
        }

        return '/'.ltrim($stored, '/');
    }
}

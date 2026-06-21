<?php

namespace App\Models;

use App\Support\CmsMediaPath;
use App\Support\CmsStorage;
use App\Support\PublicPageCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

class SiteSettings extends Model
{
    protected $table = 'site_settings';

    protected $fillable = [
        'brand_primary',
        'brand_secondary',
        'logo_path',
        'phone',
        'email',
        'address_short',
        'address_full',
        'map_url',
        'prayer_latitude',
        'prayer_longitude',
        'footer_tagline',
        'main_navigation',
        'arisma_whatsapp',
        'arisma_email',
        'page_headers',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'page_headers' => 'array',
            'main_navigation' => 'array',
            'prayer_latitude' => 'float',
            'prayer_longitude' => 'float',
        ];
    }

    private static ?self $resolvedInstance = null;

    public static function instance(): self
    {
        if (self::$resolvedInstance instanceof self) {
            return self::$resolvedInstance;
        }

        self::$resolvedInstance = Cache::remember(
            PublicPageCache::siteSettingsKey(),
            PublicPageCache::SITE_SETTINGS_SECONDS,
            function (): self {
                $row = static::query()->first();
                if ($row) {
                    return $row;
                }

                return static::query()->create(self::defaultAttributes());
            }
        );

        return self::$resolvedInstance;
    }

    public static function flushCachedInstance(): void
    {
        Cache::forget(PublicPageCache::siteSettingsKey());
        self::$resolvedInstance = null;
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultAttributes(): array
    {
        return [
            'brand_primary' => 'Masjid',
            'brand_secondary' => 'Jami Arrahmah',
            'logo_path' => null,
            'phone' => '+62 812-3456-7890',
            'email' => 'info@masjid.local',
            'address_short' => 'Jakarta, Indonesia',
            'address_full' => 'Jl. Mawar No. 10, Jakarta',
            'map_url' => 'https://maps.google.com/maps?q=-6.200000,106.816666&z=15&output=embed',
            'footer_tagline' => 'Informasi kegiatan, donasi, dan layanan jamaah—dengan tampilan yang ringan dan mudah dibaca.',
            'main_navigation' => self::defaultMainNavigation(),
            'arisma_whatsapp' => null,
            'arisma_email' => null,
            'page_headers' => [
                [
                    'route' => 'home',
                    'title' => 'Beranda',
                    'background_image' => 'img/hero1.jpg',
                ],
                [
                    'route' => 'profile',
                    'title' => 'Tentang masjid',
                    'background_image' => 'img/hero1.jpg',
                ],
                [
                    'route' => 'activities',
                    'title' => 'Kegiatan',
                    'background_image' => 'img/hero1.jpg',
                ],
                [
                    'route' => 'donation',
                    'title' => 'Donasi',
                    'background_image' => 'img/hero1.jpg',
                ],
                [
                    'route' => 'contact',
                    'title' => 'Kontak',
                    'background_image' => 'img/hero1.jpg',
                ],
                [
                    'route' => 'arisma',
                    'title' => 'Arisma',
                    'background_image' => 'img/hero1.jpg',
                ],
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function mainNavigationRouteOptions(): array
    {
        return [
            'home' => 'Beranda',
            'profile' => 'Tentang masjid',
            'activities' => 'Kegiatan',
            'contact' => 'Kontak',
            'donation' => 'Donasi',
        ];
    }

    /**
     * @return list<array{route: string, label: string}>
     */
    public static function defaultMainNavigation(): array
    {
        return [
            ['route' => 'home', 'label' => 'Beranda'],
            ['route' => 'profile', 'label' => 'Tentang masjid'],
            ['route' => 'activities', 'label' => 'Kegiatan'],
            ['route' => 'contact', 'label' => 'Kontak'],
            ['route' => 'donation', 'label' => 'Donasi'],
        ];
    }

    /**
     * Bersihkan menu navigasi: hanya halaman yang diizinkan, tanpa duplikat, tanpa menambah baris baru.
     *
     * @param  array<int, mixed>  $items
     * @return list<array{route: string, label: string}>
     */
    public static function sanitizeMainNavigation(array $items): array
    {
        $defaults = collect(self::defaultMainNavigation())->keyBy('route');
        $allowedRoutes = $defaults->keys()->all();
        $normalized = [];
        $seen = [];

        foreach ($items as $row) {
            if (! is_array($row)) {
                continue;
            }

            $route = trim((string) ($row['route'] ?? ''));
            if ($route === '' || ! in_array($route, $allowedRoutes, true) || in_array($route, $seen, true)) {
                continue;
            }

            $seen[] = $route;
            $defaultLabel = (string) ($defaults[$route]['label'] ?? ucfirst($route));
            $label = trim((string) ($row['label'] ?? ''));

            $normalized[] = [
                'route' => $route,
                'label' => $label !== '' ? $label : $defaultLabel,
            ];
        }

        return $normalized;
    }

    /**
     * @param  array<int, mixed>  $items
     * @return list<array{route: string, label: string}>
     */
    public static function navigationForForm(array $items): array
    {
        $sanitized = self::sanitizeMainNavigation($items);

        return $sanitized !== [] ? $sanitized : self::defaultMainNavigation();
    }

    /**
     * @return list<array{route: string, label: string, url: string, active: bool}>
     */
    public function mainNavigationItems(): array
    {
        $rows = self::sanitizeMainNavigation(is_array($this->main_navigation) ? $this->main_navigation : []);

        if ($rows === []) {
            $rows = self::defaultMainNavigation();
        }
        $out = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $route = trim((string) ($row['route'] ?? ''));
            $label = trim((string) ($row['label'] ?? ''));

            if ($route === '' || ! Route::has($route)) {
                continue;
            }

            $out[] = [
                'route' => $route,
                'label' => $label,
                'url' => route($route),
                'active' => request()->routeIs($route),
            ];
        }

        return $out;
    }

    public function mosqueDisplayName(): string
    {
        $name = trim(trim((string) ($this->brand_primary ?? '')).' '.trim((string) ($this->brand_secondary ?? '')));

        return $name !== '' ? $name : 'Masjid';
    }

    /**
     * @return array{title: string, backgroundUrl: string}
     */
    public function headerForRoute(string $routeName, string $fallbackTitle): array
    {
        $rows = is_array($this->page_headers) ? $this->page_headers : [];
        $match = collect($rows)->first(fn ($r): bool => is_array($r) && (string) ($r['route'] ?? '') === $routeName);

        $title = trim((string) Arr::get($match ?? [], 'title', ''));
        $bgPath = CmsMediaPath::normalizeStoredPath(Arr::get($match ?? [], 'background_image'));

        return [
            'title' => $title !== '' ? $title : $fallbackTitle,
            'backgroundUrl' => CmsStorage::publicHeroBackgroundUrl($bgPath),
        ];
    }

    /**
     * @param  array<int, mixed>  $items
     * @return list<array{route: string, title: string, background_image: string|null}>
     */
    public static function sanitizePageHeaders(array $items): array
    {
        $out = [];

        foreach ($items as $row) {
            if (! is_array($row)) {
                continue;
            }

            $route = trim((string) ($row['route'] ?? ''));
            if ($route === '') {
                continue;
            }

            $out[] = [
                'route' => $route,
                'title' => trim((string) ($row['title'] ?? '')),
                'background_image' => CmsMediaPath::normalizeStoredPath($row['background_image'] ?? null),
            ];
        }

        return $out;
    }
}

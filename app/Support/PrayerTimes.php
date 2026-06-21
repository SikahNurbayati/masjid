<?php

namespace App\Support;

use App\Models\SiteSettings;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

final class PrayerTimes
{
    /**
     * Koordinat: kolom khusus, lalu parse dari URL peta Google (q=lat,lng / @lat,lng / !3d !4d).
     *
     * @return array{lat: float, lng: float}|null
     */
    public static function resolveCoordinates(SiteSettings $site, ?string $additionalMapUrl = null): ?array
    {
        $lat = $site->prayer_latitude;
        $lng = $site->prayer_longitude;
        if ($lat !== null && $lng !== null && $lat !== '' && $lng !== '') {
            return [(float) $lat, (float) $lng];
        }

        foreach (array_values(array_unique(array_filter(array_map('trim', [
            (string) $additionalMapUrl,
            (string) $site->map_url,
        ])))) as $u) {
            if ($u === '') {
                continue;
            }
            $found = self::tryExtractCoordinatesFromUrl($u);
            if ($found !== null) {
                return $found;
            }
        }

        return null;
    }

    /**
     * @deprecated Gunakan tryExtractCoordinatesFromUrl
     */
    public static function parseLatLngFromMapUrl(?string $url): ?array
    {
        return self::tryExtractCoordinatesFromUrl($url);
    }

    /**
     * Rapikan input konten manajemen: ambil URL dari atribut src bila yang ditempel markup iframe.
     */
    public static function normalizeMapUrlInput(?string $input): string
    {
        if ($input === null) {
            return '';
        }
        $s = trim($input);
        if ($s === '') {
            return '';
        }
        if (str_starts_with($s, '<')) {
            if (preg_match('/\bsrc\s*=\s*["\']([^"\']+)["\']/i', $s, $m)) {
                $s = html_entity_decode(trim($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
        }

        return trim($s);
    }

    /**
     * Hanya pola di string URL (tanpa HTTP) — ringan untuk tiap request.
     *
     * @return array{lat: float, lng: float}|null
     */
    public static function tryExtractCoordinatesFromUrl(?string $url): ?array
    {
        $url = self::normalizeMapUrlInput($url ?? '');
        if ($url === '') {
            return null;
        }

        foreach (array_values(array_unique(array_filter([
            $url,
            rawurldecode($url),
            urldecode($url),
        ]))) as $candidate) {
            $found = self::extractLatLngFromUrl($candidate);
            if ($found !== null) {
                return $found;
            }
        }

        return null;
    }

    /**
     * @return array{lat: float, lng: float}|null
     */
    private static function extractLatLngFromUrl(string $url): ?array
    {
        $sep = '(?:%2C|,|\s)+';

        if (preg_match('/[?&]q=(-?\d+\.?\d*)'.$sep.'(-?\d+\.?\d*)/i', $url, $m)) {
            return [(float) $m[1], (float) $m[2]];
        }

        if (preg_match('/@(-?\d+\.?\d+),(-?\d+\.?\d+)/', $url, $m)) {
            return [(float) $m[1], (float) $m[2]];
        }

        if (preg_match('/[?&]query=(-?\d+\.?\d*)'.$sep.'(-?\d+\.?\d*)/i', $url, $m)) {
            return [(float) $m[1], (float) $m[2]];
        }

        if (preg_match('/[?&]ll=(-?\d+\.?\d*)'.$sep.'(-?\d+\.?\d*)/i', $url, $m)) {
            return [(float) $m[1], (float) $m[2]];
        }

        if (preg_match('/[?&]center=(-?\d+\.?\d*)'.$sep.'(-?\d+\.?\d*)/i', $url, $m)) {
            return [(float) $m[1], (float) $m[2]];
        }

        if (preg_match('/[?&]latlng=(-?\d+\.?\d*)'.$sep.'(-?\d+\.?\d*)/i', $url, $m)) {
            return [(float) $m[1], (float) $m[2]];
        }

        if (preg_match('/!3d(-?\d+\.?\d*)!2d(-?\d+\.?\d*)/', $url, $m)) {
            return [(float) $m[1], (float) $m[2]];
        }

        if (preg_match('/!2d(-?\d+\.?\d*)!3d(-?\d+\.?\d*)/', $url, $m)) {
            return [(float) $m[2], (float) $m[1]];
        }

        if (preg_match('/!3d(-?\d+\.?\d*).*!4d(-?\d+\.?\d*)/', $url, $m)) {
            return [(float) $m[1], (float) $m[2]];
        }

        return null;
    }

    /**
     * @return array{
     *   date:string,
     *   timezone:string,
     *   items:list<array{key:string,label:string,time:string,iso:string}>
     * }|null
     */
    public static function todayForSite(SiteSettings $site, ?string $additionalMapUrl = null): ?array
    {
        $coords = self::resolveCoordinates($site, $additionalMapUrl);
        if ($coords === null) {
            return null;
        }

        return self::fetchToday($coords[0], $coords[1]);
    }

    /**
     * @return array{
     *   date:string,
     *   timezone:string,
     *   items:list<array{key:string,label:string,time:string,iso:string}>
     * }|null
     */
    public static function fetchToday(float $latitude, float $longitude): ?array
    {
        $tz = (string) config('prayer.timezone', 'Asia/Jakarta');
        $date = Carbon::now($tz)->format('d-m-Y');
        $method = (int) config('prayer.aladhan_method', 11);
        $cacheTtl = max(60, (int) config('prayer.cache_seconds', 3600));

        $cacheKey = sprintf('prayer_aladhan_v2_%s_%s_%s_%d', $date, round($latitude, 5), round($longitude, 5), $method);

        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $response = Http::timeout(8)
                ->acceptJson()
                ->get('https://api.aladhan.com/v1/timings/'.$date, [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'method' => $method,
                ]);
        } catch (\Throwable) {
            return self::fetchTodayFromEquran($tz, $cacheTtl);
        }

        if (! $response->successful()) {
            return self::fetchTodayFromEquran($tz, $cacheTtl);
        }

        $timings = $response->json('data.timings');
        if (! is_array($timings)) {
            return self::fetchTodayFromEquran($tz, $cacheTtl);
        }

        $map = [
            'Fajr' => 'Subuh',
            'Sunrise' => 'Terbit',
            'Dhuhr' => 'Dzuhur',
            'Asr' => 'Ashar',
            'Maghrib' => 'Maghrib',
            'Isha' => 'Isya',
        ];

        $ymd = Carbon::createFromFormat('d-m-Y', $date, $tz)->format('Y-m-d');
        $items = [];

        foreach ($map as $apiKey => $label) {
            $raw = $timings[$apiKey] ?? null;

            if (! is_string($raw) || trim($raw) === '') {
                continue;
            }

            $time = self::normalizeTimeString($raw);

            try {
                $dt = Carbon::parse($ymd.' '.$time, $tz);
            } catch (\Throwable) {
                continue;
            }

            $items[] = [
                'key' => strtolower($apiKey),
                'label' => $label,
                'time' => $time,
                'iso' => $dt->format('Y-m-d\TH:i:sP'),
            ];
        }

        if ($items === []) {
            return self::fetchTodayFromEquran($tz, $cacheTtl);
        }

        $payload = [
            'date' => $ymd,
            'timezone' => $tz,
            'items' => $items,
        ];

        Cache::put($cacheKey, $payload, $cacheTtl);

        return $payload;
    }

    /**
     * @return array{
     *   date:string,
     *   timezone:string,
     *   items:list<array{key:string,label:string,time:string,iso:string}>
     * }|null
     */
    private static function fetchTodayFromEquran(string $tz, int $cacheTtl): ?array
    {
        $now = Carbon::now($tz);
        $ymd = $now->format('Y-m-d');

        $cacheKey = 'prayer_equran_kota_depok_'.$ymd;

        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $response = Http::timeout(8)
                ->acceptJson()
                ->asJson()
                ->post('https://equran.id/api/v2/shalat', [
                    'provinsi' => 'Jawa Barat',
                    'kabkota' => 'Kota Depok',
                    'bulan' => (int) $now->format('n'),
                    'tahun' => (int) $now->format('Y'),
                ]);
        } catch (\Throwable) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $rows = $response->json('data.jadwal');

        if (! is_array($rows)) {
            return null;
        }

        $today = collect($rows)->first(function ($row) use ($ymd, $now) {
            return ($row['tanggal_lengkap'] ?? null) === $ymd
                || (int) ($row['tanggal'] ?? 0) === (int) $now->format('j');
        });

        if (! is_array($today)) {
            return null;
        }

        $map = [
            'subuh' => 'Subuh',
            'terbit' => 'Terbit',
            'dzuhur' => 'Dzuhur',
            'ashar' => 'Ashar',
            'maghrib' => 'Maghrib',
            'isya' => 'Isya',
        ];

        $items = [];

        foreach ($map as $key => $label) {
            $raw = $today[$key] ?? null;

            if (! is_string($raw) || trim($raw) === '') {
                continue;
            }

            $time = self::normalizeTimeString($raw);

            try {
                $dt = Carbon::parse($ymd.' '.$time, $tz);
            } catch (\Throwable) {
                continue;
            }

            $items[] = [
                'key' => $key,
                'label' => $label,
                'time' => $time,
                'iso' => $dt->format('Y-m-d\TH:i:sP'),
            ];
        }

        if ($items === []) {
            return null;
        }

        $payload = [
            'date' => $ymd,
            'timezone' => $tz,
            'items' => $items,
        ];

        Cache::put($cacheKey, $payload, $cacheTtl);

        return $payload;
    }

    private static function normalizeTimeString(string $raw): string
    {
        $t = trim($raw);
        if (preg_match('/(\d{1,2}):(\d{2})/', $t, $m)) {
            return sprintf('%02d:%02d', (int) $m[1], (int) $m[2]);
        }

        return $t;
    }
}

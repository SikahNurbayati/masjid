<?php

namespace App\Support;

use App\Models\SiteSettings;

/**
 * URL embed Google Maps tanpa request HTTP (cepat): koordinat konten manajemen atau pola lat/lng di URL.
 */
final class MapEmbedUrl
{
    public static function forIframe(SiteSettings $site, ?string $mapEmbedFromBeranda = null): string
    {
        $default = 'https://www.google.com/maps?q=-6.200000,106.816666&z=15&output=embed&iwloc=near';

        $lat = $site->prayer_latitude;
        $lng = $site->prayer_longitude;
        if ($lat !== null && $lng !== null && $lat !== '' && $lng !== '') {
            return sprintf(
                'https://www.google.com/maps?q=%s,%s&z=17&output=embed&iwloc=near',
                rawurlencode((string) (float) $lat),
                rawurlencode((string) (float) $lng)
            );
        }

        foreach (array_values(array_unique(array_filter(array_map('trim', [
            (string) $mapEmbedFromBeranda,
            (string) $site->map_url,
        ])))) as $raw) {
            $raw = PrayerTimes::normalizeMapUrlInput($raw);
            if ($raw === '') {
                continue;
            }

            $coords = PrayerTimes::tryExtractCoordinatesFromUrl($raw);
            if ($coords !== null) {
                return sprintf(
                    'https://www.google.com/maps?q=%s,%s&z=17&output=embed&iwloc=near',
                    rawurlencode((string) $coords[0]),
                    rawurlencode((string) $coords[1])
                );
            }

            $lower = strtolower($raw);
            if (str_contains($lower, 'output=embed') || str_contains($lower, '/maps/embed')) {
                return $raw;
            }
        }

        return $default;
    }
}

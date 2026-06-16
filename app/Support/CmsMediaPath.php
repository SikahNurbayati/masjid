<?php

namespace App\Support;

/**
 * Normalisasi nilai FileUpload Filament / legacy agar path ke file publik konsisten.
 */
final class CmsMediaPath
{
    public static function normalizeStoredPath(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_array($value)) {
            $first = reset($value);

            return self::normalizeStoredPath($first);
        }

        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);
        if ($value === '' || $value === '[]') {
            return null;
        }

        if (str_starts_with($value, '[')) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                $first = $decoded[0] ?? $decoded['path'] ?? null;

                return self::normalizeStoredPath($first);
            }
        }

        return $value;
    }

    public static function hasEmbedHtml(?string $html): bool
    {
        return trim((string) $html) !== '';
    }
}

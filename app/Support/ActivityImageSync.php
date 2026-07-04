<?php

namespace App\Support;

/**
 * Menyelaraskan foto sampul kegiatan dengan galeri dokumentasi.
 */
final class ActivityImageSync
{
    /**
     * @param  list<string>  $uploaded
     * @param  list<string>  $legacyBundled
     * @param  list<string>  $previousImages
     * @return array{cover: ?string, images: list<string>}
     */
    public static function resolveHolidayImages(
        array $uploaded,
        array $legacyBundled,
        ?string $explicitCover,
        array $previousImages,
    ): array {
        $uploaded = array_values(array_unique(array_filter($uploaded, fn (string $path): bool => $path !== '')));
        $previousCms = self::cmsPaths($previousImages);

        if ($explicitCover !== null) {
            $uploaded = self::prependPath($explicitCover, $uploaded);
        } else {
            $newOnly = array_values(array_diff($uploaded, $previousCms));
            if ($newOnly !== []) {
                $uploaded = self::prependPath((string) end($newOnly), $uploaded);
            }
        }

        $images = self::mergeSavedImages($legacyBundled, $uploaded);
        $cover = self::coverStoredPath($explicitCover, $images);

        return [
            'cover' => $cover,
            'images' => $images,
        ];
    }

    /**
     * @param  list<string>  $uploaded
     * @param  list<string>  $legacyBundled
     * @param  list<string>  $previousImages
     * @return list<string>
     */
    public static function resolveRoutineImages(
        array $uploaded,
        array $legacyBundled,
        array $previousImages,
    ): array {
        $uploaded = array_values(array_unique(array_filter($uploaded, fn (string $path): bool => $path !== '')));
        $previousCms = self::cmsPaths($previousImages);

        $newOnly = array_values(array_diff($uploaded, $previousCms));
        if ($newOnly !== []) {
            $uploaded = self::prependPath((string) end($newOnly), $uploaded);
        }

        return self::mergeSavedImages($legacyBundled, $uploaded);
    }

    /**
     * Foto sampul: field khusus, lalu foto CMS pertama (abaikan img/ bawaan jika sudah ada unggahan).
     *
     * @param  list<string>  $paths
     */
    public static function coverStoredPath(?string $explicitCover, array $paths): ?string
    {
        $explicitCover = is_string($explicitCover) ? trim($explicitCover) : '';
        if ($explicitCover !== '') {
            return $explicitCover;
        }

        foreach ($paths as $path) {
            if (! is_string($path)) {
                continue;
            }

            $path = trim($path);
            if ($path !== '' && ! str_starts_with($path, 'img/')) {
                return $path;
            }
        }

        foreach ($paths as $path) {
            if (is_string($path) && trim($path) !== '') {
                return trim($path);
            }
        }

        return null;
    }

    /**
     * @param  list<string>  $legacyBundled
     * @param  list<string>  $uploaded
     * @return list<string>
     */
    public static function mergeSavedImages(array $legacyBundled, array $uploaded): array
    {
        if ($uploaded !== []) {
            return array_values(array_unique($uploaded));
        }

        return array_values(array_unique($legacyBundled));
    }

    /**
     * Galeri tampilan: jika sudah ada unggahan CMS, abaikan foto bawaan img/kegiatan*.
     *
     * @param  list<mixed>  $paths
     * @return list<string>
     */
    public static function displayStoredPaths(array $paths): array
    {
        $normalized = array_values(array_filter(array_map(function (mixed $path): string {
            return is_string($path) ? trim($path) : '';
        }, $paths), fn (string $path): bool => $path !== ''));

        $cms = self::cmsPaths($normalized);
        if ($cms !== []) {
            return $cms;
        }

        return $normalized;
    }

    /**
     * @param  list<string>  $paths
     * @return list<string>
     */
    public static function legacyBundledPaths(array $paths): array
    {
        return array_values(array_filter($paths, function (mixed $path): bool {
            return is_string($path) && str_starts_with(trim($path), 'img/');
        }));
    }

    /**
     * @param  list<string>  $paths
     * @return list<string>
     */
    private static function cmsPaths(array $paths): array
    {
        return array_values(array_filter(array_map(function (mixed $path): string {
            return is_string($path) ? trim($path) : '';
        }, $paths), function (string $path): bool {
            return $path !== '' && ! str_starts_with($path, 'img/');
        }));
    }

    /**
     * @param  list<string>  $paths
     * @return list<string>
     */
    private static function prependPath(string $path, array $paths): array
    {
        $path = trim($path);
        if ($path === '') {
            return $paths;
        }

        return array_values(array_unique(array_merge(
            [$path],
            array_values(array_filter($paths, fn (string $item): bool => $item !== $path)),
        )));
    }
}

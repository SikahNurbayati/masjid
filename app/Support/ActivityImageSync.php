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

        $images = array_values(array_unique(array_merge($legacyBundled, $uploaded)));
        $cover = $images[0] ?? $explicitCover;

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

        return array_values(array_unique(array_merge($legacyBundled, $uploaded)));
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

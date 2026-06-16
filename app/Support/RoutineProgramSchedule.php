<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Jadwal tampilan program rutin: hari dari day_of_week + jam dari time picker.
 */
final class RoutineProgramSchedule
{
    /**
     * @return array{start: ?string, end: ?string}
     */
    public static function parseTimesFromSchedule(string $schedule): array
    {
        $schedule = trim($schedule);
        if ($schedule === '') {
            return ['start' => null, 'end' => null];
        }

        if (preg_match('/(\d{1,2}:\d{2})\s*[-–]\s*(\d{1,2}:\d{2})/u', $schedule, $m)) {
            return [
                'start' => self::normalizeTimeString($m[1]),
                'end' => self::normalizeTimeString($m[2]),
            ];
        }

        if (preg_match('/(\d{1,2}:\d{2})/u', $schedule, $m)) {
            return [
                'start' => self::normalizeTimeString($m[1]),
                'end' => null,
            ];
        }

        return ['start' => null, 'end' => null];
    }

    public static function shortDayLabel(?int $dayOfWeek): string
    {
        if ($dayOfWeek === null || $dayOfWeek < 0 || $dayOfWeek > 6) {
            return '';
        }

        $full = RoutineSchedule::DAY_OPTIONS[$dayOfWeek] ?? '';

        return trim(explode('/', $full)[0]);
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    public static function hydrateFormRow(array $row): array
    {
        $times = self::parseTimesFromSchedule((string) ($row['schedule'] ?? ''));
        $row['schedule_start'] = $times['start'];
        $row['schedule_end'] = $times['end'];
        $row['gallery_uploads'] = self::storagePathsForFileUpload($row['images'] ?? []);

        return $row;
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  list<string>  $existingIds
     * @return array<string, mixed>
     */
    public static function normalizeForSave(array $row, array $existingIds = [], ?array $previousRow = null): array
    {
        $title = trim((string) ($row['title'] ?? ''));
        $id = trim((string) ($row['id'] ?? ''));

        if ($id === '' && $title !== '') {
            $id = self::uniqueSlugFromTitle($title, $existingIds);
        }

        $row['id'] = $id;
        $row['title'] = $title;

        $day = isset($row['day_of_week']) && $row['day_of_week'] !== '' && $row['day_of_week'] !== null
            ? (int) $row['day_of_week']
            : null;

        $row['schedule'] = self::buildDisplaySchedule(
            $day,
            self::normalizeTimeString($row['schedule_start'] ?? null),
            self::normalizeTimeString($row['schedule_end'] ?? null),
            (string) ($previousRow['schedule'] ?? ''),
        );

        unset($row['schedule_start'], $row['schedule_end']);

        $uploaded = self::normalizeGalleryPaths($row['gallery_uploads'] ?? []);
        unset($row['gallery_uploads']);

        $legacyImages = collect(is_array($previousRow['images'] ?? null) ? $previousRow['images'] : [])
            ->filter(fn (mixed $path): bool => is_string($path) && str_starts_with(trim($path), 'img/'))
            ->map(fn (string $path): string => trim($path))
            ->values()
            ->all();

        $row['images'] = array_values(array_unique(array_merge($legacyImages, $uploaded)));

        return $row;
    }

    public static function uniqueSlugFromTitle(string $title, array $existingIds, ?string $exceptId = null): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'kegiatan';
        }

        $slug = $base;
        $n = 2;
        while (in_array($slug, $existingIds, true) && $slug !== $exceptId) {
            $slug = $base.'-'.$n;
            $n++;
        }

        return $slug;
    }

    public static function buildDisplaySchedule(
        ?int $dayOfWeek,
        ?string $start,
        ?string $end,
        string $fallback = '',
    ): string {
        $dayLabel = self::shortDayLabel($dayOfWeek);
        $parts = [];

        if ($dayLabel !== '') {
            $parts[] = $dayLabel;
        }

        if ($start !== null && $end !== null) {
            $parts[] = "{$start} - {$end}";
        } elseif ($start !== null) {
            $parts[] = $start;
        } elseif ($end !== null) {
            $parts[] = $end;
        }

        if ($parts === []) {
            return trim($fallback);
        }

        return implode(' • ', $parts);
    }

    /**
     * @return list<string>
     */
    public static function storagePathsForFileUpload(mixed $images): array
    {
        if (! is_array($images)) {
            return [];
        }

        return array_values(array_filter(array_map(function (mixed $item): string {
            if (is_array($item)) {
                $item = $item['src'] ?? '';
            }

            return is_string($item) ? trim($item) : '';
        }, $images), function (string $path): bool {
            if ($path === '' || str_starts_with($path, 'img/')) {
                return false;
            }

            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return false;
            }

            return CmsStorage::storedPublicMediaExists($path);
        }));
    }

    /**
     * @return list<string>
     */
    public static function normalizeGalleryPaths(mixed $value): array
    {
        if ($value === null || $value === '') {
            return [];
        }

        $paths = is_array($value) ? $value : [$value];

        return array_values(array_filter(array_map(function (mixed $item): string {
            $normalized = CmsMediaPath::normalizeStoredPath($item);

            return is_string($normalized) ? trim($normalized) : '';
        }, $paths), fn (string $path): bool => $path !== '' && ! str_starts_with($path, 'livewire-tmp/')));
    }

    public static function normalizeTimeString(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('H:i');
        }

        $value = trim((string) $value);

        if (preg_match('/^(\d{1,2}):(\d{2})/', $value, $m)) {
            return sprintf('%02d:%s', (int) $m[1], $m[2]);
        }

        return null;
    }
}

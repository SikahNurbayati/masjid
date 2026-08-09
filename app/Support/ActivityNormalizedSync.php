<?php

namespace App\Support;

use App\Models\ActivitiesPageContent;
use App\Models\HolidayEvent;
use App\Models\RoutineActivity;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

final class ActivityNormalizedSync
{
    /**
     * Sinkronkan JSON lama ke tabel relasional. Pemanggil bertanggung jawab
     * membungkus penyimpanan JSON dan pemanggilan ini dalam satu transaksi.
     */
    public static function sync(ActivitiesPageContent $page): void
    {
        if (Schema::hasTable('routine_activities')) {
            self::syncRoutines($page);
        }

        if (Schema::hasTable('holiday_events')) {
            self::syncHolidays($page);
        }
    }

    private static function syncRoutines(ActivitiesPageContent $page): void
    {
        $activeLegacyIds = [];

        foreach ($page->rawRoutinePrograms() as $sortOrder => $row) {
            if (! is_array($row)) {
                continue;
            }

            $legacyId = trim((string) ($row['id'] ?? ''));
            $title = trim((string) ($row['title'] ?? ''));
            if ($legacyId === '' || $title === '') {
                continue;
            }

            $activeLegacyIds[] = $legacyId;
            $schedule = trim((string) ($row['schedule'] ?? ''));
            $times = RoutineProgramSchedule::parseTimesFromSchedule($schedule);
            $images = self::images($row['images'] ?? []);

            RoutineActivity::query()->updateOrCreate(
                ['legacy_id' => $legacyId],
                [
                    'activities_page_content_id' => $page->getKey(),
                    'slug' => self::slug($row, $legacyId),
                    'title' => $title,
                    'day_of_week' => RoutineSchedule::resolveDayOfWeek($row),
                    'start_time' => $times['start'],
                    'end_time' => $times['end'],
                    'schedule_label' => $schedule !== '' ? $schedule : null,
                    'speaker' => self::nullableString($row['speaker'] ?? null),
                    'description' => self::nullableString($row['desc'] ?? $row['description'] ?? null),
                    'cover_image' => $images[0] ?? null,
                    'images' => $images,
                    'show_on_homepage' => (bool) ($row['show_on_homepage'] ?? false),
                    'push_reminder_enabled' => (bool) ($row['push_reminder_enabled'] ?? false),
                    'sort_order' => $sortOrder,
                    'is_active' => true,
                    'legacy_payload' => $row,
                ],
            );
        }

        self::deactivateMissing(
            RoutineActivity::query()->where('activities_page_content_id', $page->getKey()),
            $activeLegacyIds,
        );
    }

    private static function syncHolidays(ActivitiesPageContent $page): void
    {
        $activeLegacyIds = [];

        foreach ($page->rawHolidayEvents() as $sortOrder => $row) {
            if (! is_array($row)) {
                continue;
            }

            $legacyId = trim((string) ($row['id'] ?? ''));
            $title = trim((string) ($row['title'] ?? ''));
            if ($legacyId === '' || $title === '') {
                continue;
            }

            $activeLegacyIds[] = $legacyId;
            $date = self::nullableString($row['date'] ?? $row['event_date'] ?? null);
            $images = self::images($row['images'] ?? []);
            $cover = CmsMediaPath::normalizeStoredPath($row['image'] ?? null) ?? ($images[0] ?? null);
            if ($cover !== null && ! in_array($cover, $images, true)) {
                array_unshift($images, $cover);
            }

            HolidayEvent::query()->updateOrCreate(
                ['legacy_id' => $legacyId],
                [
                    'activities_page_content_id' => $page->getKey(),
                    'slug' => self::slug($row, $legacyId),
                    'title' => $title,
                    'event_date' => $date,
                    'event_year' => $date !== null
                        ? (int) substr($date, 0, 4)
                        : ((int) ($row['year'] ?? 0) ?: null),
                    'summary' => self::nullableString($row['summary'] ?? null),
                    'cover_image' => $cover,
                    'images' => $images,
                    'show_on_homepage' => (bool) ($row['show_on_homepage'] ?? false),
                    'push_reminder_enabled' => (bool) ($row['push_reminder_enabled'] ?? false),
                    'sort_order' => $sortOrder,
                    'is_active' => true,
                    'legacy_payload' => $row,
                ],
            );
        }

        self::deactivateMissing(
            HolidayEvent::query()->where('activities_page_content_id', $page->getKey()),
            $activeLegacyIds,
        );
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<*>  $query
     * @param  list<string>  $activeLegacyIds
     */
    private static function deactivateMissing($query, array $activeLegacyIds): void
    {
        if ($activeLegacyIds !== []) {
            $query->whereNotIn('legacy_id', $activeLegacyIds);
        }

        $query->update(['is_active' => false]);
    }

    /**
     * @return list<string>
     */
    private static function images(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return collect($value)
            ->map(fn (mixed $item): ?string => CmsMediaPath::normalizeStoredPath($item))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private static function slug(array $row, string $legacyId): string
    {
        return Str::slug((string) ($row['slug'] ?? $legacyId));
    }

    private static function nullableString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value !== '' ? $value : null;
    }
}

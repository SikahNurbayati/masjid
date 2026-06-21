<?php

namespace App\Support;

use App\Models\ActivitiesPageContent;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

/**
 * Kegiatan beranda & agenda terdekat diambil dari ActivitiesPageContent (bukan CMS Beranda).
 */
final class HomepageActivityCatalog
{
    public const MIN_FEATURED = 4;

    public const MAX_UPCOMING = 5;

    /**
     * @return list<array{image: string, title: string, desc: string, type: string, typeLabel: string, link: string}>
     */
    public static function featuredCards(?ActivitiesPageContent $page = null): array
    {
        $page ??= ActivitiesPageContent::instance();
        $cards = [];

        foreach ($page->rawRoutinePrograms() as $program) {
            if (! is_array($program) || ! self::isFeatured($program)) {
                continue;
            }

            $cards[] = self::cardFromRoutine($program);
        }

        foreach ($page->rawHolidayEvents() as $event) {
            if (! is_array($event) || ! self::isFeatured($event)) {
                continue;
            }

            $cards[] = self::cardFromHoliday($event);
        }

        return $cards;
    }

    /**
     * @return list<array{title: string, date: string, summary: string, day: string, month: string}>
     */
    public static function upcomingEvents(?ActivitiesPageContent $page = null, ?Carbon $reference = null): array
    {
        $page ??= ActivitiesPageContent::instance();
        $reference ??= now(NotificationSchedule::TIMEZONE);

        $occurrences = [];

        foreach ($page->rawRoutinePrograms() as $program) {
            if (! is_array($program)) {
                continue;
            }

            $next = self::nextRoutineOccurrence($program, $reference);
            if ($next === null) {
                continue;
            }

            $occurrences[] = [
                'sort_at' => $next,
                'title' => (string) ($program['title'] ?? ''),
                'summary' => (string) ($program['desc'] ?? ''),
                'schedule' => (string) ($program['schedule'] ?? ''),
            ];
        }

        foreach ($page->rawHolidayEvents() as $event) {
            if (! is_array($event)) {
                continue;
            }

            $next = self::nextHolidayOccurrence($event, $reference);
            if ($next === null) {
                continue;
            }

            $occurrences[] = [
                'sort_at' => $next,
                'title' => (string) ($event['title'] ?? ''),
                'summary' => (string) ($event['summary'] ?? ''),
                'schedule' => null,
            ];
        }

        usort($occurrences, fn (array $a, array $b): int => $a['sort_at']->getTimestamp() <=> $b['sort_at']->getTimestamp());

        $occurrences = array_slice($occurrences, 0, self::MAX_UPCOMING);

        return array_map(function (array $row): array {
            /** @var Carbon $dt */
            $dt = $row['sort_at'];
            $localized = $dt->copy()->locale('id');

            if ($row['schedule'] !== null && trim((string) $row['schedule']) !== '') {
                $label = $localized->translatedFormat('l, d M Y').', '.$row['schedule'];
            } else {
                $label = $localized->translatedFormat('l, d M Y');
            }

            return [
                'title' => (string) $row['title'],
                'date' => $label,
                'summary' => (string) $row['summary'],
                'day' => $localized->format('d'),
                'month' => strtoupper($localized->translatedFormat('M')),
            ];
        }, $occurrences);
    }

    /**
     * @param  list<array<string, mixed>>  $routinePrograms
     * @param  list<array<string, mixed>>  $holidayEvents
     */
    public static function countFeatured(array $routinePrograms, array $holidayEvents): int
    {
        $count = 0;

        foreach ($routinePrograms as $row) {
            if (is_array($row) && self::isFeatured($row)) {
                $count++;
            }
        }

        foreach ($holidayEvents as $row) {
            if (is_array($row) && self::isFeatured($row)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * @param  array<string, mixed>  $program
     */
    public static function nextRoutineOccurrence(array $program, Carbon $reference): ?Carbon
    {
        $day = RoutineSchedule::resolveDayOfWeek($program);
        if ($day === null) {
            return null;
        }

        $times = RoutineProgramSchedule::parseTimesFromSchedule((string) ($program['schedule'] ?? ''));
        $start = $times['start'] ?? '08:00';

        $ref = $reference->copy()->timezone(NotificationSchedule::TIMEZONE)->seconds(0);
        $currentDay = (int) $ref->format('w');
        $daysUntil = ($day - $currentDay + 7) % 7;

        $candidate = $ref->copy()->addDays($daysUntil);
        self::applyTime($candidate, $start);

        if ($daysUntil === 0 && $candidate->lte($ref)) {
            $candidate->addWeek();
        }

        return $candidate;
    }

    /**
     * @param  array<string, mixed>  $event
     */
    public static function nextHolidayOccurrence(array $event, Carbon $reference): ?Carbon
    {
        $dateStr = trim((string) ($event['date'] ?? ''));
        if ($dateStr === '') {
            return null;
        }

        try {
            $dt = Carbon::parse($dateStr, NotificationSchedule::TIMEZONE)->startOfDay();
        } catch (\Throwable) {
            return null;
        }

        if ($dt->lt($reference->copy()->timezone(NotificationSchedule::TIMEZONE)->startOfDay())) {
            return null;
        }

        return $dt;
    }

    /**
     * @param  array<string, mixed>  $program
     * @return array{image: string, title: string, desc: string, type: string, typeLabel: string, link: string}
     */
    protected static function cardFromRoutine(array $program): array
    {
        $id = (string) ($program['id'] ?? '');

        return [
            'image' => self::resolveCoverImage($program['images'] ?? [], $program['image'] ?? null),
            'title' => (string) ($program['title'] ?? ''),
            'desc' => (string) ($program['desc'] ?? ''),
            'type' => 'routine',
            'typeLabel' => 'Pengajian rutin',
            'link' => self::detailLink('routine', $id),
        ];
    }

    /**
     * @param  array<string, mixed>  $event
     * @return array{image: string, title: string, desc: string, type: string, typeLabel: string, link: string}
     */
    protected static function cardFromHoliday(array $event): array
    {
        $id = (string) ($event['id'] ?? '');

        return [
            'image' => self::resolveCoverImage($event['images'] ?? [], $event['image'] ?? null),
            'title' => (string) ($event['title'] ?? ''),
            'desc' => (string) ($event['summary'] ?? ''),
            'type' => 'holiday',
            'typeLabel' => 'Hari besar',
            'link' => self::detailLink('holiday', $id),
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     */
    protected static function isFeatured(array $row): bool
    {
        return (bool) ($row['show_on_homepage'] ?? false);
    }

    protected static function detailLink(string $type, string $id): string
    {
        if ($id === '' || ! Route::has('activities.show')) {
            return Route::has('activities') ? route('activities') : url('/');
        }

        return route('activities.show', ['type' => $type, 'id' => $id]);
    }

    /**
     * @param  mixed  $images
     */
    protected static function resolveCoverImage(mixed $images, mixed $cover = null): string
    {
        $coverPath = is_string($cover) ? trim($cover) : '';
        if ($coverPath !== '') {
            return CmsStorage::publicUrl($coverPath);
        }

        if (is_array($images)) {
            foreach ($images as $path) {
                if (is_string($path) && trim($path) !== '') {
                    return CmsStorage::publicUrl(trim($path));
                }
            }
        }

        return CmsStorage::publicUrl('img/kegiatan1.jpg');
    }

    protected static function applyTime(Carbon $date, string $time): void
    {
        if (preg_match('/^(\d{1,2}):(\d{2})/', $time, $m)) {
            $date->setTime((int) $m[1], (int) $m[2], 0);

            return;
        }

        $date->setTime(8, 0, 0);
    }
}

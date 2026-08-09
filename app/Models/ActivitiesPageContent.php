<?php

namespace App\Models;

use App\Support\ActivityImageSync;
use App\Support\ActivityNormalizedSync;
use App\Support\CmsStorage;
use App\Support\RoutineProgramSchedule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ActivitiesPageContent extends Model
{
    protected $table = 'activities_page_contents';

    protected $fillable = [
        'page_kicker',
        'page_title',
        'routine_description',
        'routine_tab_label',
        'holiday_tab_label',
        'routine_programs',
        'holiday_events',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'routine_programs' => 'array',
            'holiday_events' => 'array',
        ];
    }

    public function routineActivityRecords(): HasMany
    {
        return $this->hasMany(
            RoutineActivity::class,
            'activities_page_content_id',
        );
    }

    public function holidayEventRecords(): HasMany
    {
        return $this->hasMany(
            HolidayEvent::class,
            'activities_page_content_id',
        );
    }

    public static function instance(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create(self::defaultAttributes());
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultAttributes(): array
    {
        $y = (int) date('Y');

        return [
            'page_kicker' => 'Activities',
            'page_title' => 'Kegiatan',
            'routine_description' => 'Pengajian rutin setiap pekan membahas tafsir, hadits, dan fiqih.',
            'routine_tab_label' => 'Pengajian Rutin',
            'holiday_tab_label' => 'Hari Besar',
            'routine_programs' => [
                [
                    'id' => 'tafsir-pagi',
                    'title' => 'Kajian Tafsir (Pagi)',
                    'schedule' => 'Ahad • 07:00 - 08:30',
                    'speaker' => 'Ust. Ahmad',
                    'desc' => 'Kajian tafsir tematik untuk memperkuat pemahaman Al-Qur\'an dalam kehidupan sehari-hari.',
                    'images' => [
                        'img/kegiatan1.jpg',
                        'img/kegiatan2.jpg',
                        'img/kegiatan3.jpg',
                    ],
                ],
                [
                    'id' => 'hadits-malam',
                    'title' => 'Kajian Hadits (Malam)',
                    'schedule' => 'Jumat • 20:00 - 21:30',
                    'speaker' => 'Ust. Yusuf',
                    'desc' => 'Pembahasan hadits pilihan, akhlak, dan adab dalam bermasyarakat.',
                    'images' => [
                        'img/kegiatan2.jpg',
                        'img/kegiatan3.jpg',
                        'img/kegiatan1.jpg',
                    ],
                ],
                [
                    'id' => 'tahsin',
                    'title' => 'Kelas Tahsin Al-Qur\'an',
                    'schedule' => 'Sabtu • 09:00 - 10:30',
                    'speaker' => 'Tim Pengajar',
                    'desc' => 'Perbaikan bacaan, makharijul huruf, dan tajwid untuk semua usia.',
                    'images' => [
                        'img/kegiatan3.jpg',
                        'img/kegiatan1.jpg',
                    ],
                ],
                [
                    'id' => 'muslimah',
                    'title' => 'Pengajian Muslimah',
                    'schedule' => 'Rabu • 10:00 - 11:30',
                    'speaker' => 'Ustadzah Aisyah',
                    'desc' => 'Majelis ilmu untuk muslimah: fiqih, adab, keluarga, dan pembinaan ruhiyah.',
                    'images' => [
                        'img/kegiatan1.jpg',
                        'img/kegiatan2.jpg',
                    ],
                ],
            ],
            'holiday_events' => [
                [
                    'id' => 'idul-fitri',
                    'year' => $y,
                    'title' => 'Idul Fitri',
                    'date' => $y.'-04-10',
                    'summary' => 'Shalat Ied dan silaturahmi jamaah.',
                    'image' => 'img/kegiatan1.jpg',
                    'images' => [
                        'img/kegiatan1.jpg',
                        'img/kegiatan2.jpg',
                    ],
                ],
                [
                    'id' => 'idul-adha',
                    'year' => $y - 1,
                    'title' => 'Idul Adha',
                    'date' => ($y - 1).'-06-17',
                    'summary' => 'Shalat Ied dan penyembelihan qurban.',
                    'image' => 'img/kegiatan2.jpg',
                    'images' => [
                        'img/kegiatan2.jpg',
                        'img/kegiatan3.jpg',
                    ],
                ],
                [
                    'id' => 'maulid-nabi',
                    'year' => $y - 2,
                    'title' => 'Maulid Nabi',
                    'date' => ($y - 2).'-09-28',
                    'summary' => 'Peringatan maulid dengan kajian dan shalawat.',
                    'image' => 'img/kegiatan3.jpg',
                    'images' => [
                        'img/kegiatan3.jpg',
                        'img/kegiatan1.jpg',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toIndexViewArray(): array
    {
        $d = self::defaultAttributes();

        return [
            'pageKicker' => $this->page_kicker ?: $d['page_kicker'],
            'pageTitle' => $this->page_title ?: $d['page_title'],
            'routineDescription' => $this->routine_description ?: $d['routine_description'],
            'routineTabLabel' => $this->routine_tab_label ?: $d['routine_tab_label'],
            'holidayTabLabel' => $this->holiday_tab_label ?: $d['holiday_tab_label'],
            'routinePrograms' => array_map(fn (array $p): array => $this->normalizeRoutineForList($p), $this->resolvedRoutinePrograms()),
            'holidayEvents' => array_map(fn (array $e): array => $this->normalizeHolidayForList($e), $this->resolvedHolidayEvents()),
            'years' => $this->resolvedYears(),
        ];
    }

    /**
     * @return list<int>
     */
    public function resolvedYears(): array
    {
        $years = collect($this->resolvedHolidayEvents())
            ->pluck('year')
            ->filter(fn ($y) => $y !== null && $y !== '')
            ->map(fn ($y): int => (int) $y)
            ->unique()
            ->sortDesc()
            ->values()
            ->all();

        if ($years !== []) {
            return $years;
        }

        $y = (int) date('Y');

        return range($y, $y - 5);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function rawRoutinePrograms(): array
    {
        $rows = is_array($this->routine_programs) ? $this->routine_programs : [];

        return $rows !== [] ? $rows : self::defaultAttributes()['routine_programs'];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function rawHolidayEvents(): array
    {
        $rows = is_array($this->holiday_events) ? $this->holiday_events : [];

        return $rows !== [] ? $rows : self::defaultAttributes()['holiday_events'];
    }

    /**
     * Data untuk pembacaan publik. JSON lama menjadi fallback sampai hasil
     * backfill tersedia lengkap di tabel relasional.
     *
     * @return list<array<string, mixed>>
     */
    public function resolvedRoutinePrograms(): array
    {
        $fallback = $this->rawRoutinePrograms();
        if (! Schema::hasTable('routine_activities')) {
            return $fallback;
        }

        $records = $this->routineActivityRecords()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if (! $this->hasCompleteBackfill($fallback, $records->pluck('legacy_id')->all())) {
            return $fallback;
        }

        return $records
            ->where('is_active', true)
            ->map(function (RoutineActivity $activity): array {
                $images = is_array($activity->images) ? $activity->images : [];
                if ($activity->cover_image && ! in_array($activity->cover_image, $images, true)) {
                    array_unshift($images, $activity->cover_image);
                }

                $schedule = trim((string) $activity->schedule_label);
                if ($schedule === '') {
                    $schedule = RoutineProgramSchedule::buildDisplaySchedule(
                        $activity->day_of_week,
                        RoutineProgramSchedule::normalizeTimeString($activity->start_time),
                        RoutineProgramSchedule::normalizeTimeString($activity->end_time),
                    );
                }

                return array_merge(
                    is_array($activity->legacy_payload) ? $activity->legacy_payload : [],
                    [
                        'id' => $activity->legacy_id,
                        'title' => $activity->title,
                        'day_of_week' => $activity->day_of_week,
                        'schedule' => $schedule,
                        'speaker' => $activity->speaker,
                        'desc' => $activity->description,
                        'images' => $images,
                        'show_on_homepage' => $activity->show_on_homepage,
                        'push_reminder_enabled' => $activity->push_reminder_enabled,
                    ],
                );
            })
            ->values()
            ->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function resolvedHolidayEvents(): array
    {
        $fallback = $this->rawHolidayEvents();
        if (! Schema::hasTable('holiday_events')) {
            return $fallback;
        }

        $records = $this->holidayEventRecords()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if (! $this->hasCompleteBackfill($fallback, $records->pluck('legacy_id')->all())) {
            return $fallback;
        }

        return $records
            ->where('is_active', true)
            ->map(function (HolidayEvent $event): array {
                $images = is_array($event->images) ? $event->images : [];
                if ($event->cover_image && ! in_array($event->cover_image, $images, true)) {
                    array_unshift($images, $event->cover_image);
                }

                return array_merge(
                    is_array($event->legacy_payload) ? $event->legacy_payload : [],
                    [
                        'id' => $event->legacy_id,
                        'year' => $event->event_year,
                        'title' => $event->title,
                        'date' => $event->event_date?->format('Y-m-d') ?? '',
                        'summary' => $event->summary,
                        'image' => $event->cover_image,
                        'images' => $images,
                        'show_on_homepage' => $event->show_on_homepage,
                        'push_reminder_enabled' => $event->push_reminder_enabled,
                    ],
                );
            })
            ->values()
            ->all();
    }

    /**
     * Program rutin yang admin aktifkan untuk pengingat push H-1.
     *
     * @return list<array<string, mixed>>
     */
    public function routineProgramsWithPushReminder(): array
    {
        return array_values(array_filter(
            $this->resolvedRoutinePrograms(),
            fn (mixed $program): bool => is_array($program) && ($program['push_reminder_enabled'] ?? false),
        ));
    }

    /**
     * Simpan konfigurasi pengingat H-1 dari halaman Notifikasi (gabung dengan konten manajemen yang ada).
     *
     * @param  list<array<string, mixed>>  $rows
     */
    public function mergeRoutinePushReminders(array $rows): void
    {
        $byId = collect($this->rawRoutinePrograms())
            ->filter(fn (mixed $p): bool => is_array($p) && filled($p['id'] ?? null))
            ->keyBy(fn (array $p): string => (string) $p['id']);

        $usedIds = $byId->keys()->all();
        $touchedIds = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            if (trim((string) ($row['title'] ?? '')) === '') {
                continue;
            }

            $rawId = trim((string) ($row['id'] ?? ''));
            $previous = $rawId !== '' && $byId->has($rawId) ? $byId->get($rawId) : null;

            $normalized = RoutineProgramSchedule::normalizeForSave($row, $usedIds, $previous);
            $id = (string) $normalized['id'];

            if (! in_array($id, $usedIds, true)) {
                $usedIds[] = $id;
            }

            $touchedIds[] = $id;
            $byId[$id] = array_merge($previous ?? ['id' => $id, 'images' => [], 'desc' => ''], $normalized);
        }

        foreach ($byId as $id => $program) {
            if (! in_array($id, $touchedIds, true)) {
                $byId[$id]['push_reminder_enabled'] = false;
            }
        }

        DB::transaction(function () use ($byId): void {
            $this->routine_programs = $byId->values()->all();
            $this->save();

            ActivityNormalizedSync::sync($this);
        });
    }

    public function findItem(string $type, string $id): ?array
    {
        $rows = $type === 'holiday' ? $this->resolvedHolidayEvents() : $this->resolvedRoutinePrograms();
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            if ((string) ($row['id'] ?? '') === $id) {
                return $type === 'holiday'
                    ? $this->normalizeHolidayForDetail($row)
                    : $this->normalizeRoutineForDetail($row);
            }
        }

        return null;
    }

    /**
     * @param  list<array<string, mixed>>  $fallback
     * @param  list<mixed>  $storedLegacyIds
     */
    protected function hasCompleteBackfill(array $fallback, array $storedLegacyIds): bool
    {
        if ($storedLegacyIds === []) {
            return false;
        }

        $expectedIds = collect($fallback)
            ->map(fn (array $row): string => trim((string) ($row['id'] ?? $row['legacy_id'] ?? '')))
            ->filter()
            ->unique()
            ->values();

        if ($expectedIds->count() !== count($fallback)) {
            return false;
        }

        return $expectedIds->diff(array_map('strval', $storedLegacyIds))->isEmpty();
    }

    /**
     * @param  array<string, mixed>  $p
     * @return array<string, mixed>
     */
    protected function normalizeRoutineForList(array $p): array
    {
        $rawImages = is_array($p['images'] ?? null) ? $p['images'] : [];
        $displayImages = ActivityImageSync::displayStoredPaths($rawImages);
        $images = $this->resolveImageList($displayImages);
        $coverPath = ActivityImageSync::coverStoredPath(null, $rawImages);
        $coverUrl = $coverPath !== null
            ? CmsStorage::publicUrl($coverPath)
            : ($images[0] ?? CmsStorage::publicUrl('img/kegiatan1.jpg'));

        return [
            'id' => (string) ($p['id'] ?? ''),
            'title' => (string) ($p['title'] ?? ''),
            'schedule' => (string) ($p['schedule'] ?? ''),
            'speaker' => (string) ($p['speaker'] ?? ''),
            'desc' => (string) ($p['desc'] ?? ''),
            'cover' => $coverUrl,
            'image' => $coverUrl,
            'images' => $images,
        ];
    }

    /**
     * @param  array<string, mixed>  $p
     * @return array<string, mixed>
     */
    protected function normalizeRoutineForDetail(array $p): array
    {
        $base = $this->normalizeRoutineForList($p);

        return array_merge($p, $base);
    }

    /**
     * @param  array<string, mixed>  $e
     * @return array<string, mixed>
     */
    protected function normalizeHolidayForList(array $e): array
    {
        $rawImages = is_array($e['images'] ?? null) ? $e['images'] : [];
        $displayImages = ActivityImageSync::displayStoredPaths(array_values(array_filter([
            is_string($e['image'] ?? null) ? trim((string) $e['image']) : '',
            ...$rawImages,
        ], fn (string $path): bool => $path !== '')));
        $images = $this->resolveImageList($displayImages);
        $coverPath = ActivityImageSync::coverStoredPath(
            is_string($e['image'] ?? null) ? $e['image'] : null,
            array_values(array_filter([
                is_string($e['image'] ?? null) ? trim((string) $e['image']) : '',
                ...$rawImages,
            ], fn (string $path): bool => $path !== '')),
        );
        $imageUrl = $coverPath !== null
            ? CmsStorage::publicUrl($coverPath)
            : ($images[0] ?? CmsStorage::publicUrl('img/kegiatan1.jpg'));

        return [
            'id' => (string) ($e['id'] ?? ''),
            'year' => (int) ($e['year'] ?? 0),
            'title' => (string) ($e['title'] ?? ''),
            'date' => (string) ($e['date'] ?? ''),
            'summary' => (string) ($e['summary'] ?? ''),
            'cover' => $imageUrl,
            'image' => $imageUrl,
            'images' => $images,
        ];
    }

    /**
     * @param  array<string, mixed>  $e
     * @return array<string, mixed>
     */
    protected function normalizeHolidayForDetail(array $e): array
    {
        $base = $this->normalizeHolidayForList($e);

        return array_merge($e, $base);
    }

    /**
     * @return list<string>
     */
    protected function resolveImageList(mixed $list): array
    {
        if (! is_array($list)) {
            return [];
        }

        return array_values(array_filter(array_map(
            fn (mixed $u): string => is_string($u) ? CmsStorage::publicUrl($u) : '',
            $list
        )));
    }
}

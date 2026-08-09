<?php

namespace App\Console\Commands;

use App\Models\ActivitiesPageContent;
use App\Models\HolidayEvent;
use App\Models\RoutineActivity;
use App\Support\CmsMediaPath;
use App\Support\CmsStorage;
use App\Support\RoutineProgramSchedule;
use App\Support\RoutineSchedule;
use DateTimeImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class BackfillActivitiesFromJson extends Command
{
    protected $signature = 'activities:backfill-from-json
                            {--dry-run : Validasi dan tampilkan rencana tanpa menulis data}';

    protected $description = 'Salin kegiatan dari JSON lama ke tabel relasional secara aman dan idempoten';

    public function handle(): int
    {
        $page = ActivitiesPageContent::query()->first();

        if (! $page) {
            $this->error('ActivitiesPageContent tidak ditemukan. Tidak ada data yang diubah.');

            return self::FAILURE;
        }

        [$routines, $routineErrors, $routineWarnings] = $this->prepareRoutines(
            $page,
            $page->rawRoutinePrograms(),
        );
        [$holidays, $holidayErrors, $holidayWarnings] = $this->prepareHolidays(
            $page,
            $page->rawHolidayEvents(),
        );

        $errors = [...$routineErrors, ...$holidayErrors];
        $warnings = [...$routineWarnings, ...$holidayWarnings];

        $this->table(
            ['Jenis', 'Input JSON', 'Valid', 'Tersimpan saat ini'],
            [
                ['Kegiatan rutin', count($page->rawRoutinePrograms()), count($routines), RoutineActivity::count()],
                ['Hari besar', count($page->rawHolidayEvents()), count($holidays), HolidayEvent::count()],
            ],
        );

        foreach ($warnings as $warning) {
            $this->warn($warning);
        }

        if ($errors !== []) {
            $this->newLine();
            $this->error('Backfill dihentikan karena ditemukan data tidak valid:');
            foreach ($errors as $error) {
                $this->line('  - '.$error);
            }
            $this->line('Tidak ada data yang diubah.');

            return self::FAILURE;
        }

        if ($this->option('dry-run')) {
            $this->newLine();
            $this->info('DRY RUN berhasil. Tidak ada data yang diubah.');

            return self::SUCCESS;
        }

        try {
            DB::transaction(function () use ($routines, $holidays): void {
                foreach ($routines as $record) {
                    RoutineActivity::query()->updateOrCreate(
                        ['legacy_id' => $record['legacy_id']],
                        $record,
                    );
                }

                foreach ($holidays as $record) {
                    HolidayEvent::query()->updateOrCreate(
                        ['legacy_id' => $record['legacy_id']],
                        $record,
                    );
                }
            });
        } catch (Throwable $throwable) {
            report($throwable);
            $this->error('Backfill gagal dan seluruh perubahan dibatalkan: '.$throwable->getMessage());

            return self::FAILURE;
        }

        $this->newLine();
        $this->info(sprintf(
            'Backfill berhasil: %d kegiatan rutin dan %d hari besar disinkronkan.',
            count($routines),
            count($holidays),
        ));
        $this->line('Data JSON lama tetap dipertahankan.');

        return self::SUCCESS;
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return array{list<array<string, mixed>>, list<string>, list<string>}
     */
    private function prepareRoutines(ActivitiesPageContent $page, array $rows): array
    {
        $records = [];
        $errors = [];
        $warnings = [];
        $legacyIds = [];
        $slugs = [];

        foreach ($rows as $index => $row) {
            $label = 'Kegiatan rutin baris '.($index + 1);
            if (! is_array($row)) {
                $errors[] = $label.' bukan objek JSON.';

                continue;
            }

            $legacyId = trim((string) ($row['id'] ?? $row['legacy_id'] ?? ''));
            $title = trim((string) ($row['title'] ?? ''));
            $slug = Str::slug((string) ($row['slug'] ?? $legacyId));

            $this->validateIdentity($label, $legacyId, $title, $slug, $legacyIds, $slugs, $errors);
            if ($legacyId === '' || $title === '' || $slug === '') {
                continue;
            }

            if (isset($row['day_of_week']) && $row['day_of_week'] !== null && $row['day_of_week'] !== '') {
                $rawDay = filter_var($row['day_of_week'], FILTER_VALIDATE_INT);
                if ($rawDay === false || $rawDay < 0 || $rawDay > 6) {
                    $errors[] = $label.' memiliki day_of_week yang tidak valid (harus 0–6).';

                    continue;
                }
            }

            $schedule = trim((string) ($row['schedule'] ?? $row['schedule_label'] ?? ''));
            $day = RoutineSchedule::resolveDayOfWeek($row);
            $times = RoutineProgramSchedule::parseTimesFromSchedule($schedule);
            if ($schedule !== '' && $day === null) {
                $warnings[] = $label.': hari tidak dapat diuraikan; schedule_label tetap disimpan.';
            }
            if ($schedule !== '' && $times['start'] === null) {
                $warnings[] = $label.': jam tidak dapat diuraikan; schedule_label tetap disimpan.';
            }

            [$images, $imageErrors, $imageWarnings] = $this->normalizeImages($row['images'] ?? [], $label);
            $errors = [...$errors, ...$imageErrors];
            $warnings = [...$warnings, ...$imageWarnings];

            $showOnHomepage = $this->booleanValue($row['show_on_homepage'] ?? false, $label, 'show_on_homepage', $errors);
            $pushReminder = $this->booleanValue($row['push_reminder_enabled'] ?? false, $label, 'push_reminder_enabled', $errors);

            if (RoutineActivity::query()->where('slug', $slug)->where('legacy_id', '!=', $legacyId)->exists()) {
                $errors[] = $label.": slug '{$slug}' sudah digunakan record lain.";
            }

            $records[] = [
                'activities_page_content_id' => $page->getKey(),
                'legacy_id' => $legacyId,
                'slug' => $slug,
                'title' => $title,
                'day_of_week' => $day,
                'start_time' => $times['start'],
                'end_time' => $times['end'],
                'schedule_label' => $schedule !== '' ? $schedule : null,
                'speaker' => $this->nullableString($row['speaker'] ?? null),
                'description' => $this->nullableString($row['description'] ?? $row['desc'] ?? null),
                'cover_image' => $images[0] ?? null,
                'images' => $images,
                'show_on_homepage' => $showOnHomepage,
                'push_reminder_enabled' => $pushReminder,
                'sort_order' => $index,
                'is_active' => true,
                'legacy_payload' => $row,
            ];
        }

        return [$records, $errors, $warnings];
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return array{list<array<string, mixed>>, list<string>, list<string>}
     */
    private function prepareHolidays(ActivitiesPageContent $page, array $rows): array
    {
        $records = [];
        $errors = [];
        $warnings = [];
        $legacyIds = [];
        $slugs = [];

        foreach ($rows as $index => $row) {
            $label = 'Hari besar baris '.($index + 1);
            if (! is_array($row)) {
                $errors[] = $label.' bukan objek JSON.';

                continue;
            }

            $legacyId = trim((string) ($row['id'] ?? $row['legacy_id'] ?? ''));
            $title = trim((string) ($row['title'] ?? ''));
            $slug = Str::slug((string) ($row['slug'] ?? $legacyId));
            $this->validateIdentity($label, $legacyId, $title, $slug, $legacyIds, $slugs, $errors);
            if ($legacyId === '' || $title === '' || $slug === '') {
                continue;
            }

            $date = trim((string) ($row['date'] ?? $row['event_date'] ?? ''));
            if (! $this->isValidDate($date)) {
                $errors[] = $label.' memiliki tanggal yang tidak valid (format wajib YYYY-MM-DD).';

                continue;
            }

            [$images, $imageErrors, $imageWarnings] = $this->normalizeImages($row['images'] ?? [], $label);
            $errors = [...$errors, ...$imageErrors];
            $warnings = [...$warnings, ...$imageWarnings];

            $cover = CmsMediaPath::normalizeStoredPath($row['image'] ?? null);
            if ($cover !== null && ! in_array($cover, $images, true)) {
                array_unshift($images, $cover);
                if (! CmsStorage::storedPublicMediaExists($cover)) {
                    $warnings[] = $label.": file cover tidak ditemukan: {$cover}";
                }
            }

            $showOnHomepage = $this->booleanValue($row['show_on_homepage'] ?? false, $label, 'show_on_homepage', $errors);
            $pushReminder = $this->booleanValue($row['push_reminder_enabled'] ?? false, $label, 'push_reminder_enabled', $errors);

            if (HolidayEvent::query()->where('slug', $slug)->where('legacy_id', '!=', $legacyId)->exists()) {
                $errors[] = $label.": slug '{$slug}' sudah digunakan record lain.";
            }

            $records[] = [
                'activities_page_content_id' => $page->getKey(),
                'legacy_id' => $legacyId,
                'slug' => $slug,
                'title' => $title,
                'event_date' => $date,
                'event_year' => (int) substr($date, 0, 4),
                'summary' => $this->nullableString($row['summary'] ?? null),
                'cover_image' => $cover ?? ($images[0] ?? null),
                'images' => $images,
                'show_on_homepage' => $showOnHomepage,
                'push_reminder_enabled' => $pushReminder,
                'sort_order' => $index,
                'is_active' => true,
                'legacy_payload' => $row,
            ];
        }

        return [$records, $errors, $warnings];
    }

    /**
     * @param  list<string>  $legacyIds
     * @param  list<string>  $slugs
     * @param  list<string>  $errors
     */
    private function validateIdentity(
        string $label,
        string $legacyId,
        string $title,
        string $slug,
        array &$legacyIds,
        array &$slugs,
        array &$errors,
    ): void {
        if ($legacyId === '') {
            $errors[] = $label.' tidak memiliki id/legacy_id.';
        } elseif (in_array($legacyId, $legacyIds, true)) {
            $errors[] = $label.": legacy_id '{$legacyId}' duplikat.";
        } else {
            $legacyIds[] = $legacyId;
        }

        if ($title === '') {
            $errors[] = $label.' tidak memiliki title.';
        }

        if ($slug === '') {
            $errors[] = $label.' tidak menghasilkan slug yang valid.';
        } elseif (in_array($slug, $slugs, true)) {
            $errors[] = $label.": slug '{$slug}' duplikat.";
        } else {
            $slugs[] = $slug;
        }
    }

    /**
     * @return array{list<string>, list<string>, list<string>}
     */
    private function normalizeImages(mixed $value, string $label): array
    {
        if (! is_array($value)) {
            return [[], [$label.': images harus berupa array.'], []];
        }

        $images = [];
        $errors = [];
        $warnings = [];
        foreach ($value as $index => $item) {
            $path = CmsMediaPath::normalizeStoredPath($item);
            if ($path === null) {
                $errors[] = $label.': gambar ke-'.($index + 1).' tidak memiliki path valid.';

                continue;
            }

            if (! in_array($path, $images, true)) {
                $images[] = $path;
            }
            if (! CmsStorage::storedPublicMediaExists($path)) {
                $warnings[] = $label.": file gambar tidak ditemukan: {$path}";
            }
        }

        return [$images, $errors, $warnings];
    }

    /**
     * @param  list<string>  $errors
     */
    private function booleanValue(mixed $value, string $label, string $field, array &$errors): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if ($value === 0 || $value === 1 || $value === '0' || $value === '1') {
            return (bool) $value;
        }

        $errors[] = "{$label}: {$field} harus berupa boolean.";

        return false;
    }

    private function nullableString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value !== '' ? $value : null;
    }

    private function isValidDate(string $date): bool
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }
}

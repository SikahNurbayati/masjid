<?php

namespace Tests\Feature;

use App\Models\ActivitiesPageContent;
use App\Models\HolidayEvent;
use App\Models\RoutineActivity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivitiesNormalizedReadTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_falls_back_to_json_when_normalized_tables_are_empty(): void
    {
        $page = $this->page();

        $this->assertSame('routine-json', $page->resolvedRoutinePrograms()[0]['id']);
        $this->assertSame('holiday-json', $page->resolvedHolidayEvents()[0]['id']);
    }

    public function test_it_falls_back_to_json_when_backfill_is_incomplete(): void
    {
        $page = $this->pageWithTwoRoutines();
        $this->routine($page, 'routine-json', 'Hanya satu record', 0);

        $this->assertSame(
            ['routine-json', 'routine-json-2'],
            array_column($page->resolvedRoutinePrograms(), 'id'),
        );
    }

    public function test_it_reads_complete_normalized_data_in_sort_order_and_hides_inactive_rows(): void
    {
        $page = $this->page();
        $this->routine($page, 'routine-json', 'Judul dari tabel', 20);
        $this->routine($page, 'routine-table', 'Urutan pertama', 10);
        $this->routine($page, 'routine-hidden', 'Tidak aktif', 0, false);

        HolidayEvent::query()->create([
            'activities_page_content_id' => $page->id,
            'legacy_id' => 'holiday-json',
            'slug' => 'holiday-json',
            'title' => 'Hari besar dari tabel',
            'event_date' => '2030-01-01',
            'event_year' => 2030,
            'images' => [],
            'show_on_homepage' => true,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $routines = $page->resolvedRoutinePrograms();
        $holidays = $page->resolvedHolidayEvents();

        $this->assertSame(['routine-table', 'routine-json'], array_column($routines, 'id'));
        $this->assertSame('Judul dari tabel', $routines[1]['title']);
        $this->assertSame(['holiday-json'], array_column($holidays, 'id'));
        $this->assertSame('Hari besar dari tabel', $holidays[0]['title']);
        $this->assertTrue($holidays[0]['show_on_homepage']);
    }

    public function test_routine_reminders_fall_back_to_json_when_table_is_empty(): void
    {
        $page = $this->page();
        $programs = $page->routine_programs;
        $programs[0]['push_reminder_enabled'] = true;
        $page->routine_programs = $programs;
        $page->save();

        $this->assertSame(
            ['routine-json'],
            array_column($page->routineProgramsWithPushReminder(), 'id'),
        );
    }

    public function test_routine_reminders_use_only_active_enabled_normalized_rows(): void
    {
        $page = $this->page();
        $programs = $page->routine_programs;
        $programs[0]['push_reminder_enabled'] = true;
        $page->routine_programs = $programs;
        $page->save();

        $sourceRecord = $this->routine($page, 'routine-json', 'Sumber tabel nonaktif', 0, false);
        $sourceRecord->push_reminder_enabled = true;
        $sourceRecord->save();

        $enabled = $this->routine($page, 'routine-enabled', 'Pengingat aktif', 1);
        $enabled->push_reminder_enabled = true;
        $enabled->save();

        $this->routine($page, 'routine-disabled', 'Pengingat nonaktif', 2);

        $this->assertSame(
            ['routine-enabled'],
            array_column($page->routineProgramsWithPushReminder(), 'id'),
        );
    }

    private function page(): ActivitiesPageContent
    {
        return ActivitiesPageContent::query()->create([
            'page_kicker' => 'Kegiatan',
            'page_title' => 'Kegiatan',
            'routine_description' => 'Deskripsi',
            'routine_tab_label' => 'Rutin',
            'holiday_tab_label' => 'Hari Besar',
            'routine_programs' => [[
                'id' => 'routine-json',
                'title' => 'Judul JSON',
                'schedule' => 'Ahad • 08:00 - 09:00',
                'images' => [],
            ]],
            'holiday_events' => [[
                'id' => 'holiday-json',
                'year' => 2030,
                'title' => 'Hari besar JSON',
                'date' => '2030-01-01',
                'images' => [],
            ]],
        ]);
    }

    private function pageWithTwoRoutines(): ActivitiesPageContent
    {
        $page = $this->page();
        $page->routine_programs = [
            ...$page->routine_programs,
            [
                'id' => 'routine-json-2',
                'title' => 'Judul JSON kedua',
                'schedule' => 'Senin • 08:00 - 09:00',
                'images' => [],
            ],
        ];
        $page->save();

        return $page;
    }

    private function routine(
        ActivitiesPageContent $page,
        string $legacyId,
        string $title,
        int $sortOrder,
        bool $active = true,
    ): RoutineActivity {
        return RoutineActivity::query()->create([
            'activities_page_content_id' => $page->id,
            'legacy_id' => $legacyId,
            'slug' => $legacyId,
            'title' => $title,
            'day_of_week' => 0,
            'start_time' => '08:00',
            'end_time' => '09:00',
            'schedule_label' => 'Ahad • 08:00 - 09:00',
            'images' => [],
            'sort_order' => $sortOrder,
            'is_active' => $active,
        ]);
    }
}

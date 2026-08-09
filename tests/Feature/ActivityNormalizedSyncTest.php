<?php

namespace Tests\Feature;

use App\Models\ActivitiesPageContent;
use App\Models\HolidayEvent;
use App\Models\RoutineActivity;
use App\Support\ActivityNormalizedSync;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityNormalizedSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_dual_writes_json_to_normalized_tables(): void
    {
        $page = $this->page();

        ActivityNormalizedSync::sync($page);

        $this->assertDatabaseHas('routine_activities', [
            'legacy_id' => 'routine-one',
            'title' => 'Kajian pertama',
            'day_of_week' => 3,
            'show_on_homepage' => true,
            'push_reminder_enabled' => true,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('holiday_events', [
            'legacy_id' => 'holiday-one',
            'title' => 'Hari besar pertama',
            'is_active' => true,
        ]);
        $this->assertSame(
            '2030-01-01',
            HolidayEvent::query()->firstOrFail()->event_date->format('Y-m-d'),
        );
    }

    public function test_it_updates_existing_rows_without_duplicates(): void
    {
        $page = $this->page();
        ActivityNormalizedSync::sync($page);

        $programs = $page->routine_programs;
        $programs[0]['title'] = 'Judul diperbarui';
        $page->routine_programs = $programs;
        $page->save();
        ActivityNormalizedSync::sync($page);

        $this->assertSame(1, RoutineActivity::query()->count());
        $this->assertSame('Judul diperbarui', RoutineActivity::query()->firstOrFail()->title);
        $this->assertSame(1, HolidayEvent::query()->count());
    }

    public function test_it_deactivates_items_removed_from_json_without_deleting_them(): void
    {
        $page = $this->page();
        ActivityNormalizedSync::sync($page);

        $page->routine_programs = [[
            'id' => 'routine-two',
            'title' => 'Kajian pengganti',
            'schedule' => 'Jumat • 20:00 - 21:00',
            'images' => [],
        ]];
        $page->holiday_events = [[
            'id' => 'holiday-two',
            'title' => 'Hari besar pengganti',
            'date' => '2031-01-01',
            'year' => 2031,
            'images' => [],
        ]];
        $page->save();

        ActivityNormalizedSync::sync($page);

        $this->assertDatabaseHas('routine_activities', [
            'legacy_id' => 'routine-one',
            'is_active' => false,
        ]);
        $this->assertDatabaseHas('routine_activities', [
            'legacy_id' => 'routine-two',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('holiday_events', [
            'legacy_id' => 'holiday-one',
            'is_active' => false,
        ]);
        $this->assertDatabaseHas('holiday_events', [
            'legacy_id' => 'holiday-two',
            'is_active' => true,
        ]);
    }

    public function test_reminder_settings_dual_write_to_json_and_normalized_table(): void
    {
        $page = $this->page();
        ActivityNormalizedSync::sync($page);

        $page->mergeRoutinePushReminders([[
            'id' => 'routine-one',
            'title' => 'Kajian pertama',
            'day_of_week' => 5,
            'schedule_start' => '20:00',
            'schedule_end' => '21:00',
            'speaker' => 'Ustaz baru',
            'push_reminder_enabled' => false,
        ]]);

        $page->refresh();
        $this->assertFalse($page->routine_programs[0]['push_reminder_enabled']);
        $this->assertDatabaseHas('routine_activities', [
            'legacy_id' => 'routine-one',
            'day_of_week' => 5,
            'push_reminder_enabled' => false,
        ]);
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
                'id' => 'routine-one',
                'title' => 'Kajian pertama',
                'schedule' => 'Rabu • 08:00 - 09:00',
                'day_of_week' => 3,
                'speaker' => 'Ustaz',
                'desc' => 'Deskripsi kajian',
                'images' => ['img/kegiatan1.jpg'],
                'show_on_homepage' => true,
                'push_reminder_enabled' => true,
            ]],
            'holiday_events' => [[
                'id' => 'holiday-one',
                'title' => 'Hari besar pertama',
                'date' => '2030-01-01',
                'year' => 2030,
                'summary' => 'Ringkasan',
                'image' => 'img/kegiatan2.jpg',
                'images' => ['img/kegiatan2.jpg'],
                'show_on_homepage' => false,
            ]],
        ]);
    }
}

<?php

namespace Tests\Unit;

use App\Models\ActivitiesPageContent;
use App\Support\HomepageActivityCatalog;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class HomepageActivityCatalogTest extends TestCase
{
    public function test_featured_cards_only_includes_flagged_activities(): void
    {
        $page = new ActivitiesPageContent([
            'routine_programs' => [
                [
                    'id' => 'a',
                    'title' => 'Kajian A',
                    'desc' => 'Desk A',
                    'schedule' => 'Ahad • 07:00 - 08:30',
                    'day_of_week' => 0,
                    'images' => ['img/kegiatan1.jpg'],
                    'show_on_homepage' => true,
                ],
                [
                    'id' => 'b',
                    'title' => 'Kajian B',
                    'desc' => 'Desk B',
                    'schedule' => 'Jumat • 20:00 - 21:30',
                    'day_of_week' => 5,
                    'images' => ['img/kegiatan2.jpg'],
                    'show_on_homepage' => false,
                ],
            ],
            'holiday_events' => [
                [
                    'id' => 'idul-fitri',
                    'title' => 'Idul Fitri',
                    'summary' => 'Shalat Ied',
                    'date' => '2030-04-10',
                    'year' => 2030,
                    'image' => 'img/kegiatan3.jpg',
                    'show_on_homepage' => true,
                ],
            ],
        ]);

        $cards = HomepageActivityCatalog::featuredCards($page);

        $this->assertCount(2, $cards);
        $this->assertSame('Kajian A', $cards[0]['title']);
        $this->assertSame('routine', $cards[0]['type']);
        $this->assertSame('Idul Fitri', $cards[1]['title']);
        $this->assertSame('holiday', $cards[1]['type']);
    }

    public function test_upcoming_events_sorts_routine_and_holiday_by_nearest_date(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-20 10:00:00', 'Asia/Jakarta'));

        $page = new ActivitiesPageContent([
            'routine_programs' => [
                [
                    'id' => 'jumat',
                    'title' => 'Kajian Jumat',
                    'desc' => 'Malam',
                    'schedule' => 'Jumat • 20:00 - 21:30',
                    'day_of_week' => 5,
                ],
            ],
            'holiday_events' => [
                [
                    'id' => 'idul-adha',
                    'title' => 'Idul Adha',
                    'summary' => 'Shalat Ied',
                    'date' => '2026-06-22',
                    'year' => 2026,
                ],
            ],
        ]);

        $events = HomepageActivityCatalog::upcomingEvents($page);

        $this->assertNotEmpty($events);
        $this->assertSame('Idul Adha', $events[0]['title']);
        $this->assertSame('Kajian Jumat', $events[1]['title'] ?? null);

        Carbon::setTestNow();
    }

    public function test_count_featured_requires_minimum_selection(): void
    {
        $this->assertSame(2, HomepageActivityCatalog::countFeatured(
            [
                ['show_on_homepage' => true],
                ['show_on_homepage' => false],
            ],
            [
                ['show_on_homepage' => true],
            ],
        ));

        $this->assertLessThan(
            HomepageActivityCatalog::MIN_FEATURED,
            HomepageActivityCatalog::countFeatured(
                [['show_on_homepage' => true]],
                [],
            ),
        );
    }
}

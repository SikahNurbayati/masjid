<?php

namespace Tests\Unit;

use App\Support\RoutineProgramSchedule;
use PHPUnit\Framework\TestCase;

class RoutineProgramScheduleTest extends TestCase
{
    public function test_builds_display_schedule_from_day_and_times(): void
    {
        $this->assertSame(
            'Ahad • 07:00 - 08:30',
            RoutineProgramSchedule::buildDisplaySchedule(0, '07:00', '08:30'),
        );
    }

    public function test_parses_times_from_legacy_schedule_text(): void
    {
        $parsed = RoutineProgramSchedule::parseTimesFromSchedule('Ahad • 07:00 - 08:30');

        $this->assertSame('07:00', $parsed['start']);
        $this->assertSame('08:30', $parsed['end']);
    }

    public function test_generates_unique_slug_from_title(): void
    {
        $this->assertSame('kajian-tafsir', RoutineProgramSchedule::uniqueSlugFromTitle('Kajian Tafsir', []));
        $this->assertSame(
            'kajian-tafsir-2',
            RoutineProgramSchedule::uniqueSlugFromTitle('Kajian Tafsir', ['kajian-tafsir']),
        );
    }
}

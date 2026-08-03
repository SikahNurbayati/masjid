<?php

namespace Tests\Unit;

use App\Models\NotificationSetting;
use App\Support\NotificationSchedule;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class NotificationScheduleTest extends TestCase
{
    #[Test]
    public function it_normalizes_time_values(): void
    {
        $this->assertSame('09:00', NotificationSchedule::normalizeSendTime('9:00'));
        $this->assertSame('08:30', NotificationSchedule::normalizeSendTime('08:30'));
        $this->assertSame('09:00', NotificationSchedule::normalizeSendTime('invalid', '09:00'));
    }

    #[Test]
    public function it_matches_configured_minute_in_wib(): void
    {
        $now = Carbon::parse('2026-05-23 08:00:00', NotificationSchedule::TIMEZONE);

        $this->assertTrue(NotificationSchedule::isDueAtConfiguredTime('08:00', $now));
        $this->assertFalse(NotificationSchedule::isDueAtConfiguredTime('09:00', $now));
    }

    #[Test]
    public function it_opens_send_window_after_configured_time(): void
    {
        $before = Carbon::parse('2026-05-23 07:59:00', NotificationSchedule::TIMEZONE);
        $after = Carbon::parse('2026-05-23 17:40:00', NotificationSchedule::TIMEZONE);

        $this->assertFalse(NotificationSchedule::isSendWindowOpen('08:00', $before));
        $this->assertTrue(NotificationSchedule::isSendWindowOpen('08:00', $after));
        $this->assertTrue(NotificationSchedule::isSendWindowOpen('17:35', $after));
    }

    #[Test]
    public function it_snaps_times_to_five_minute_steps(): void
    {
        $this->assertSame('08:00', NotificationSchedule::snapToFiveMinuteStep('08:02'));
        $this->assertSame('09:00', NotificationSchedule::snapToFiveMinuteStep('08:58'));
    }

    #[Test]
    public function it_converts_picker_state_to_stored_time(): void
    {
        $picked = Carbon::parse('2026-05-23 09:15:00', NotificationSchedule::TIMEZONE);

        $this->assertSame('09:15', NotificationSchedule::normalizeFromPickerState($picked, '08:00'));
        $this->assertSame(
            '09:00',
            NotificationSchedule::normalizeFromPickerState(
                NotificationSchedule::timeForPicker('09:00', '08:00'),
                '08:00',
            ),
        );
    }

    #[Test]
    public function it_matches_the_configured_weekly_pembangunan_day(): void
    {
        $settings = new NotificationSetting(['auto_weekly_pembangunan_day' => 2]);
        $tuesday = Carbon::parse('2026-05-19 09:00:00', NotificationSchedule::TIMEZONE);
        $friday = Carbon::parse('2026-05-22 09:00:00', NotificationSchedule::TIMEZONE);

        $this->assertTrue(NotificationSchedule::isWeeklyPembangunanDay($settings, $tuesday));
        $this->assertFalse(NotificationSchedule::isWeeklyPembangunanDay($settings, $friday));
        $this->assertSame(5, NotificationSchedule::normalizeDay('invalid'));
    }
}

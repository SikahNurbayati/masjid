<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Teks notifikasi otomatis (satu sumber untuk kirim & pratinjau admin).
 */
final class AutomatedPushNotificationContent
{
    public const WEEKLY_TITLE = 'Laporan donasi pembangunan mingguan';

    public const ROUTINE_TITLE = "Assalamu'alaikum! Yuk Hadir Kajian Besok 🕌";

    public static function weeklyPembangunanBody(): string
    {
        $weekly = DonationTotals::constructionAmountThisWeekInt();
        $total = DonationTotals::constructionAmountInt();

        return sprintf(
            "Donasi pembangunan minggu ini: %s.\nTotal keseluruhan: %s.\nTerima kasih atas partisipasi jamaah.",
            DonationTotals::formattedRupiahFromInt($weekly),
            DonationTotals::formattedRupiahFromInt($total),
        );
    }

    /**
     * @param  array<string, mixed>  $program
     */
    public static function routineH1Body(array $program, ?Carbon $referenceDate = null): string
    {
        $referenceDate ??= now();
        $activityDay = RoutineSchedule::resolveDayOfWeek($program);
        $tomorrowLabel = $activityDay !== null
            ? RoutineProgramSchedule::shortDayLabel($activityDay)
            : RoutineSchedule::labelForDay((int) $referenceDate->copy()->addDay()->format('w'));

        $title = trim((string) ($program['title'] ?? ''));
        $scheduleText = trim((string) ($program['schedule'] ?? ''));
        $speaker = trim((string) ($program['speaker'] ?? ''));

        $body = "Besok ({$tomorrowLabel}) ada {$title}.";
        if ($scheduleText !== '') {
            $body .= "\nJadwal: {$scheduleText}.";
        }
        if ($speaker !== '') {
            $body .= "\nPemateri: {$speaker}.";
        }
        $body .= "\nSampai jumpa di masjid!";

        return $body;
    }

    /**
     * @param  array<string, mixed>  $program
     */
    public static function routineH1BodyForReminderDay(array $program): string
    {
        $activityDay = RoutineSchedule::resolveDayOfWeek($program);
        if ($activityDay === null) {
            return self::routineH1Body($program);
        }

        $referenceDate = now();
        while ((int) $referenceDate->copy()->addDay()->format('w') !== $activityDay) {
            $referenceDate->addDay();
            if ($referenceDate->diffInDays(now()) > 14) {
                break;
            }
        }

        return self::routineH1Body($program, $referenceDate);
    }

    public static function routineH1ScheduleLabel(?int $activityDayOfWeek): string
    {
        if ($activityDayOfWeek === null || $activityDayOfWeek < 0 || $activityDayOfWeek > 6) {
            return 'Isi hari kegiatan untuk melihat jadwal kirim.';
        }

        $activityLabel = RoutineSchedule::DAY_OPTIONS[$activityDayOfWeek] ?? '—';
        $reminderDay = ($activityDayOfWeek + 6) % 7;
        $reminderShort = RoutineProgramSchedule::shortDayLabel($reminderDay);

        $sendTime = NotificationSchedule::formatWib(NotificationSchedule::routineReminderTime());

        return "Setiap hari {$reminderShort} pukul {$sendTime} (H-1 sebelum hari {$activityLabel})";
    }

    /**
     * @param  array<string, mixed>  $formState
     * @return array{title: string, body: string, schedule: string, click: string}
     */
    public static function routineH1FromReminderFormState(array $formState): array
    {
        $day = isset($formState['day_of_week']) && $formState['day_of_week'] !== '' && $formState['day_of_week'] !== null
            ? (int) $formState['day_of_week']
            : null;

        $program = [
            'title' => trim((string) ($formState['title'] ?? '')),
            'day_of_week' => $day,
            'schedule' => RoutineProgramSchedule::buildDisplaySchedule(
                $day,
                RoutineProgramSchedule::normalizeTimeString($formState['schedule_start'] ?? null),
                RoutineProgramSchedule::normalizeTimeString($formState['schedule_end'] ?? null),
            ),
            'speaker' => trim((string) ($formState['speaker'] ?? '')),
        ];

        return [
            'title' => self::ROUTINE_TITLE,
            'body' => $program['title'] !== ''
                ? self::routineH1BodyForReminderDay($program)
                : 'Isi nama kegiatan untuk melihat pratinjau isi notifikasi.',
            'schedule' => self::routineH1ScheduleLabel($day),
            'click' => 'Kegiatan',
        ];
    }

    /**
     * @return array{title: string, body: string, schedule: string, click: string}
     */
    public static function weeklyPembangunan(): array
    {
        return [
            'title' => self::WEEKLY_TITLE,
            'body' => self::weeklyPembangunanBody(),
            'schedule' => NotificationSchedule::weeklyPembangunanLabel(),
            'click' => 'Donasi',
        ];
    }
}

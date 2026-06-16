<?php

namespace App\Support;

use Illuminate\Support\Carbon;

final class RoutineSchedule
{
    /** PHP date('w'): 0 = Ahad/Minggu … 6 = Sabtu */
    public const DAY_OPTIONS = [
        0 => 'Ahad / Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    /**
     * @param  array<string, mixed>  $program
     */
    public static function resolveDayOfWeek(array $program): ?int
    {
        if (isset($program['day_of_week']) && $program['day_of_week'] !== '' && $program['day_of_week'] !== null) {
            $day = (int) $program['day_of_week'];
            if ($day >= 0 && $day <= 6) {
                return $day;
            }
        }

        return self::parseDayFromScheduleText((string) ($program['schedule'] ?? ''));
    }

    public static function parseDayFromScheduleText(string $schedule): ?int
    {
        $schedule = mb_strtolower(trim($schedule));
        if ($schedule === '') {
            return null;
        }

        $map = [
            'ahad' => 0,
            'minggu' => 0,
            'senin' => 1,
            'selasa' => 2,
            'rabu' => 3,
            'kamis' => 4,
            'jumat' => 5,
            'jum\'at' => 5,
            'sabtu' => 6,
        ];

        foreach ($map as $needle => $day) {
            if (str_contains($schedule, $needle)) {
                return $day;
            }
        }

        return null;
    }

    public static function labelForDay(int $day): string
    {
        return self::DAY_OPTIONS[$day] ?? '—';
    }

    /**
     * Apakah besok hari-H kegiatan ini (notifikasi H-1 dikirim hari ini).
     */
    public static function isReminderDayToday(int $activityDayOfWeek, ?Carbon $reference = null): bool
    {
        $reference ??= now(NotificationSchedule::TIMEZONE);
        $tomorrow = (int) $reference->copy()->addDay()->format('w');

        return $tomorrow === $activityDayOfWeek;
    }
}

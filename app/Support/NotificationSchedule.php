<?php

namespace App\Support;

use App\Models\NotificationSetting;
use DateTimeInterface;
use Illuminate\Support\Carbon;

/**
 * Normalisasi & pencocokan jam kirim notifikasi otomatis (WIB).
 */
final class NotificationSchedule
{
    public const TIMEZONE = 'Asia/Jakarta';

    public const DEFAULT_WEEKLY_PEMBANGUNAN_TIME = '09:00';

    public const DEFAULT_WEEKLY_PEMBANGUNAN_DAY = 5;

    public const DEFAULT_ROUTINE_REMINDER_TIME = '08:00';

    public static function normalizeSendTime(mixed $value, ?string $fallback = null): string
    {
        $normalized = RoutineProgramSchedule::normalizeTimeString($value);

        if ($normalized !== null) {
            return $normalized;
        }

        $fallbackNormalized = $fallback !== null
            ? RoutineProgramSchedule::normalizeTimeString($fallback)
            : null;

        return $fallbackNormalized ?? self::DEFAULT_ROUTINE_REMINDER_TIME;
    }

    public static function weeklyPembangunanTime(?NotificationSetting $settings = null): string
    {
        $settings ??= NotificationSetting::instance();

        return self::snapToFiveMinuteStep(self::normalizeSendTime(
            $settings->auto_weekly_pembangunan_time,
            self::DEFAULT_WEEKLY_PEMBANGUNAN_TIME,
        ));
    }

    public static function normalizeDay(mixed $value, int $fallback = self::DEFAULT_WEEKLY_PEMBANGUNAN_DAY): int
    {
        $day = filter_var($value, FILTER_VALIDATE_INT);

        return $day !== false && $day >= 0 && $day <= 6 ? $day : $fallback;
    }

    public static function weeklyPembangunanDay(?NotificationSetting $settings = null): int
    {
        $settings ??= NotificationSetting::instance();

        return self::normalizeDay($settings->auto_weekly_pembangunan_day);
    }

    public static function isWeeklyPembangunanDay(?NotificationSetting $settings = null, ?Carbon $now = null): bool
    {
        $now ??= now(self::TIMEZONE);

        return (int) $now->copy()->timezone(self::TIMEZONE)->format('w') === self::weeklyPembangunanDay($settings);
    }

    public static function routineReminderTime(?NotificationSetting $settings = null): string
    {
        $settings ??= NotificationSetting::instance();

        return self::snapToFiveMinuteStep(self::normalizeSendTime(
            $settings->auto_routine_reminder_time,
            self::DEFAULT_ROUTINE_REMINDER_TIME,
        ));
    }

    public static function snapToFiveMinuteStep(string $time): string
    {
        if (! preg_match('/^(\d{2}):(\d{2})$/', $time, $matches)) {
            return self::DEFAULT_ROUTINE_REMINDER_TIME;
        }

        $hour = (int) $matches[1];
        $minute = (int) $matches[2];
        $totalMinutes = ($hour * 60) + $minute;
        $snapped = (int) (round($totalMinutes / 5) * 5);

        if ($snapped >= 24 * 60) {
            $snapped = 23 * 60 + 55;
        }

        return sprintf('%02d:%02d', intdiv($snapped, 60), $snapped % 60);
    }

    public static function isDueAtConfiguredTime(string $configuredTime, ?Carbon $now = null): bool
    {
        $now ??= now(self::TIMEZONE);
        $configured = self::normalizeSendTime($configuredTime);

        return $now->format('H:i') === $configured;
    }

    /**
     * Sudah melewati jam kirim hari ini (WIB)? Dipakai agar tidak gagal jika schedule:work terlewat 1 menit.
     */
    public static function isSendWindowOpen(string $configuredTime, ?Carbon $now = null): bool
    {
        $now ??= now(self::TIMEZONE);
        $configured = self::normalizeSendTime($configuredTime);
        [$hour, $minute] = array_map('intval', explode(':', $configured));

        $sendAt = $now->copy()->startOfDay()->setTime($hour, $minute, 0);

        return $now->greaterThanOrEqualTo($sendAt);
    }

    public static function formatWib(string $time): string
    {
        return self::normalizeSendTime($time).' WIB';
    }

    public static function weeklyPembangunanLabel(?NotificationSetting $settings = null): string
    {
        $settings ??= NotificationSetting::instance();

        return 'Setiap '.RoutineSchedule::labelForDay(self::weeklyPembangunanDay($settings))
            .' pukul '.self::formatWib(self::weeklyPembangunanTime($settings));
    }

    public static function routineReminderLabel(?NotificationSetting $settings = null): string
    {
        return 'Setiap hari pukul '.self::formatWib(self::routineReminderTime($settings));
    }

    public static function timeForPicker(?string $stored, string $fallback): Carbon
    {
        return Carbon::today(self::TIMEZONE)->setTimeFromTimeString(
            self::snapToFiveMinuteStep(self::normalizeSendTime($stored, $fallback)),
        );
    }

    public static function normalizeFromPickerState(mixed $value, string $fallback): string
    {
        if ($value instanceof DateTimeInterface) {
            return self::snapToFiveMinuteStep($value->format('H:i'));
        }

        return self::snapToFiveMinuteStep(self::normalizeSendTime($value, $fallback));
    }
}

<?php

namespace App\Support;

use App\Models\NotificationSetting;
use Illuminate\Support\HtmlString;

final class AutomatedPushNotificationPreview
{
    public static function renderWeeklyPembangunanCard(): HtmlString
    {
        return self::renderCard(AutomatedPushNotificationContent::weeklyPembangunan());
    }

    /**
     * @param  array<string, mixed>  $reminderFormState
     */
    public static function renderRoutineH1Card(array $reminderFormState): HtmlString
    {
        return self::renderCard(AutomatedPushNotificationContent::routineH1FromReminderFormState($reminderFormState));
    }

    public static function renderRoutineH1DisabledCard(): HtmlString
    {
        return self::renderCard([
            'title' => AutomatedPushNotificationContent::ROUTINE_TITLE,
            'body' => 'Pengingat H-1 dimatikan untuk kegiatan ini. Aktifkan toggle untuk mengirim notifikasi otomatis.',
            'schedule' => '—',
            'click' => 'Kegiatan',
        ], muted: true);
    }

    /**
     * @param  array{title: string, body: string, schedule: string, click: string}  $preview
     */
    public static function renderCard(array $preview, bool $muted = false): HtmlString
    {
        $iconUrl = PushNotificationMedia::publicAbsoluteUrl(
            PushNotificationMedia::resolveDefaultIconPath(NotificationSetting::instance()),
        );

        return new HtmlString(view('filament.components.automated-push-preview', [
            'title' => $preview['title'],
            'body' => $preview['body'],
            'schedule' => $preview['schedule'],
            'click' => $preview['click'],
            'iconUrl' => $iconUrl,
            'muted' => $muted,
        ])->render());
    }
}

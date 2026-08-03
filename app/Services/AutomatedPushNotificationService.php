<?php

namespace App\Services;

use App\Jobs\SendPushNotificationJob;
use App\Models\ActivitiesPageContent;
use App\Models\NotificationSetting;
use App\Models\PushNotification;
use App\Support\AutomatedPushNotificationContent;
use App\Support\DonationTotals;
use App\Support\NotificationSchedule;
use App\Support\PushNotificationPageOptions;
use App\Support\RoutineSchedule;

class AutomatedPushNotificationService
{
    public function sendWeeklyPembangunanIfDue(): bool
    {
        $settings = NotificationSetting::instance();

        if (! $settings->notifications_enabled || ! $settings->auto_weekly_pembangunan_enabled) {
            return false;
        }

        $now = now(NotificationSchedule::TIMEZONE);

        if (! NotificationSchedule::isWeeklyPembangunanDay($settings, $now)) {
            return false;
        }

        $periodKey = 'week-'.$now->format('Y').'-W'.$now->isoWeek();
        if ($this->alreadySent(PushNotification::TYPE_WEEKLY_PEMBANGUNAN, $periodKey)) {
            return false;
        }

        $weekly = DonationTotals::constructionAmountThisWeekInt();
        $total = DonationTotals::constructionAmountInt();

        $this->queueAutomatedNotification(
            type: PushNotification::TYPE_WEEKLY_PEMBANGUNAN,
            dedupeKey: $periodKey,
            title: AutomatedPushNotificationContent::WEEKLY_TITLE,
            body: AutomatedPushNotificationContent::weeklyPembangunanBody(),
            clickActionRoute: PushNotificationPageOptions::donationWithCategoryPath('construction'),
            payload: [
                'weekly_amount' => $weekly,
                'total_amount' => $total,
            ],
        );

        return true;
    }

    public function sendRoutineRemindersForToday(): int
    {
        $settings = NotificationSetting::instance();

        if (! $settings->notifications_enabled || ! $settings->auto_routine_reminder_enabled) {
            return 0;
        }

        $sent = 0;

        foreach (ActivitiesPageContent::instance()->routineProgramsWithPushReminder() as $program) {
            if (! is_array($program)) {
                continue;
            }

            $programId = trim((string) ($program['id'] ?? ''));
            $title = trim((string) ($program['title'] ?? ''));
            if ($programId === '' || $title === '') {
                continue;
            }

            $activityDay = RoutineSchedule::resolveDayOfWeek($program);
            if ($activityDay === null || ! RoutineSchedule::isReminderDayToday($activityDay)) {
                continue;
            }

            $tomorrow = now(NotificationSchedule::TIMEZONE)->addDay();
            $periodKey = $programId.'-'.$tomorrow->toDateString();
            if ($this->alreadySent(PushNotification::TYPE_ROUTINE_H1, $periodKey)) {
                continue;
            }

            $this->queueAutomatedNotification(
                type: PushNotification::TYPE_ROUTINE_H1,
                dedupeKey: $periodKey,
                title: AutomatedPushNotificationContent::ROUTINE_TITLE,
                body: AutomatedPushNotificationContent::routineH1Body($program),
                clickActionRoute: PushNotificationPageOptions::routineActivityPath($programId),
                payload: [
                    'routine_id' => $programId,
                    'activity_date' => $tomorrow->toDateString(),
                    'activity_day' => $activityDay,
                ],
            );

            $sent++;
        }

        return $sent;
    }

    public function alreadySent(string $type, string $dedupeKey): bool
    {
        return PushNotification::query()
            ->where('payload->type', $type)
            ->where('payload->dedupe_key', $dedupeKey)
            ->whereIn('status', [
                PushNotification::STATUS_SCHEDULED,
                PushNotification::STATUS_QUEUED,
                PushNotification::STATUS_SENT,
                PushNotification::STATUS_PARTIAL,
            ])
            ->exists();
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function queueAutomatedNotification(
        string $type,
        string $dedupeKey,
        string $title,
        string $body,
        string $clickActionRoute,
        array $payload = [],
    ): PushNotification {
        $settings = NotificationSetting::instance();

        $notification = PushNotification::query()->create([
            'created_by_user_id' => null,
            'title' => $title,
            'body' => $body,
            'image_url' => null,
            'click_action_url' => $clickActionRoute,
            'target_audience' => $settings->default_target_audience ?: PushNotification::AUDIENCE_ALL,
            'status' => PushNotification::STATUS_QUEUED,
            'scheduled_at' => null,
            'queued_at' => now(),
            'payload' => array_merge($payload, [
                'type' => $type,
                'dedupe_key' => $dedupeKey,
                'automated' => true,
            ]),
        ]);

        SendPushNotificationJob::dispatch($notification->getKey());

        return $notification;
    }
}

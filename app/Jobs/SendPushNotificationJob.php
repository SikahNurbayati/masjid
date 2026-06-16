<?php

namespace App\Jobs;

use App\Models\PushNotification;
use App\Services\FcmNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class SendPushNotificationJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public int $notificationId,
    ) {}

    public function handle(FcmNotificationService $fcmNotificationService): void
    {
        $notification = PushNotification::query()->find($this->notificationId);

        if (! $notification) {
            return;
        }

        if ($notification->sent_at !== null) {
            return;
        }

        if ($notification->status === PushNotification::STATUS_SCHEDULED) {
            $claimed = PushNotification::query()
                ->whereKey($this->notificationId)
                ->where('status', PushNotification::STATUS_SCHEDULED)
                ->update([
                    'status' => PushNotification::STATUS_QUEUED,
                    'queued_at' => now(),
                ]);

            if ($claimed === 0) {
                return;
            }

            $notification->refresh();
        } elseif ($notification->status !== PushNotification::STATUS_QUEUED) {
            return;
        }

        try {
            $result = $fcmNotificationService->sendNotification($notification);
            $successCount = (int) ($result['success_count'] ?? 0);
            $failureCount = (int) ($result['failure_count'] ?? 0);
            $totalRecipients = (int) ($result['total_recipients'] ?? 0);

            $notification->fill([
                'total_recipients' => $totalRecipients,
                'success_count' => $successCount,
                'failure_count' => $failureCount,
                'sent_at' => now(),
                'last_error' => $result['last_error'] ?? null,
                'status' => $totalRecipients === 0
                    ? PushNotification::STATUS_FAILED
                    : ($failureCount === 0
                        ? PushNotification::STATUS_SENT
                        : ($successCount > 0 ? PushNotification::STATUS_PARTIAL : PushNotification::STATUS_FAILED)),
            ]);
            $notification->save();
        } catch (Throwable $throwable) {
            $notification->fill([
                'status' => PushNotification::STATUS_FAILED,
                'sent_at' => now(),
                'last_error' => $throwable->getMessage(),
            ]);
            $notification->save();
        }
    }
}

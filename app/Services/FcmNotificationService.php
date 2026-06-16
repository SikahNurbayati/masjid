<?php

namespace App\Services;

use App\Models\FcmToken;
use App\Models\NotificationSetting;
use App\Models\PushNotification;
use App\Support\PushNotificationMedia;
use App\Support\PushNotificationPageOptions;
use Illuminate\Support\Collection;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\WebPushConfig;
use RuntimeException;
use Throwable;

class FcmNotificationService
{
    /**
     * @return array{total_recipients: int, success_count: int, failure_count: int, last_error: string|null}
     */
    public function sendNotification(PushNotification $notification): array
    {
        $settings = NotificationSetting::instance();

        if (! $settings->notifications_enabled) {
            return [
                'total_recipients' => 0,
                'success_count' => 0,
                'failure_count' => 0,
                'last_error' => 'Pengiriman push sedang dinonaktifkan di pengaturan notifikasi.',
            ];
        }

        $tokens = FcmToken::query()
            ->active()
            ->forAudience($notification->target_audience)
            ->pluck('token')
            ->filter(fn (mixed $token): bool => is_string($token) && trim($token) !== '')
            ->map(fn (string $token): string => trim($token))
            ->unique()
            ->values();

        if ($tokens->isEmpty()) {
            return [
                'total_recipients' => 0,
                'success_count' => 0,
                'failure_count' => 0,
                'last_error' => 'Belum ada perangkat aktif yang terdaftar untuk target ini.',
            ];
        }

        $message = $this->buildMessage($notification, $settings);
        $messaging = $this->messaging();

        $successCount = 0;
        $failureCount = 0;
        $invalidTokens = [];
        $errors = [];

        foreach ($tokens->chunk(500) as $chunk) {
            try {
                $report = $messaging->sendMulticast($message, $chunk->all());

                $successCount += $report->successes()->count();
                $failureCount += $report->failures()->count();
                $invalidTokens = array_merge(
                    $invalidTokens,
                    array_map('strval', $report->invalidTokens()),
                    array_map('strval', $report->unknownTokens()),
                );
            } catch (Throwable $throwable) {
                $failureCount += $chunk->count();
                $errors[] = $throwable->getMessage();
            }
        }

        $this->deactivateTokens($invalidTokens);

        $lastError = null;
        if ($failureCount > 0) {
            $lastError = implode("\n", array_values(array_unique(array_filter($errors))));
            if ($lastError === '') {
                $lastError = 'Sebagian token gagal menerima notifikasi atau sudah tidak valid.';
            }
        }

        return [
            'total_recipients' => $tokens->count(),
            'success_count' => $successCount,
            'failure_count' => $failureCount,
            'last_error' => $lastError,
        ];
    }

    private function messaging(): Messaging
    {
        $serviceAccount = trim((string) config('services.firebase.service_account'));

        if ($serviceAccount === '') {
            throw new RuntimeException('FIREBASE_SERVICE_ACCOUNT belum diisi.');
        }

        if (! is_file($serviceAccount) || ! is_readable($serviceAccount)) {
            throw new RuntimeException('Berkas service account Firebase tidak ditemukan atau tidak bisa dibaca.');
        }

        return (new Factory)
            ->withServiceAccount($serviceAccount)
            ->createMessaging();
    }

    private function buildMessage(PushNotification $notification, NotificationSetting $settings): CloudMessage
    {
        $clickPath = PushNotificationPageOptions::resolveClickPath(
            $notification->click_action_url ?: $settings->default_click_action_url ?: 'home',
        );

        $iconPath = PushNotificationMedia::resolveNotificationIconPath($notification->image_url, $settings);
        $imagePath = PushNotificationMedia::resolveNotificationImagePath($notification->image_url, $settings);
        // Relatif untuk service worker (resolve ke origin browser saat ini).
        $iconRelative = PushNotificationMedia::publicRelativeUrl($iconPath);
        $imageRelative = PushNotificationMedia::publicRelativeUrl($imagePath);
        // Absolut untuk blok Web Push (Edge lebih andal dengan URL penuh di production).
        $iconAbsolute = PushNotificationMedia::publicAbsoluteUrl($iconPath);
        $imageAbsolute = PushNotificationMedia::publicAbsoluteUrl($imagePath);

        $webPushNotification = array_filter([
            'title' => $notification->title,
            'body' => $notification->body,
            'icon' => $iconAbsolute,
            'image' => $imageAbsolute !== $iconAbsolute ? $imageAbsolute : null,
            'tag' => 'masjid-push-'.$notification->getKey(),
        ], fn (mixed $value): bool => is_string($value) && $value !== '');

        return CloudMessage::new()
            ->withData(array_filter([
                'notification_id' => (string) $notification->getKey(),
                'title' => $notification->title,
                'body' => $notification->body,
                'link' => $clickPath,
                'image' => $imageRelative,
                'icon' => $iconRelative,
            ], fn (mixed $value): bool => is_string($value) && $value !== ''))
            ->withWebPushConfig(WebPushConfig::fromArray([
                'headers' => [
                    'Urgency' => 'high',
                ],
                'notification' => $webPushNotification,
                // Klik ditangani service worker lewat data.link (origin browser saat ini).
                // fcm_options.link memakai APP_URL dan bisa salah domain (mis. localhost vs masjid.test).
            ]));
    }

    /**
     * @param  list<string>  $tokens
     */
    private function deactivateTokens(array $tokens): void
    {
        $tokenHashes = Collection::make($tokens)
            ->filter(fn (string $token): bool => trim($token) !== '')
            ->map(fn (string $token): string => FcmToken::hashToken($token))
            ->unique()
            ->values()
            ->all();

        if ($tokenHashes === []) {
            return;
        }

        FcmToken::query()
            ->whereIn('token_hash', $tokenHashes)
            ->update(['is_active' => false]);
    }
}

<?php

use App\Jobs\SendPushNotificationJob;
use App\Models\NotificationSetting;
use App\Models\PushNotification;
use App\Services\AutomatedPushNotificationService;
use App\Support\NotificationSchedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('notifications:dispatch-scheduled', function () {
    $queuedCount = 0;

    PushNotification::query()
        ->dueForDispatch()
        ->orderBy('scheduled_at')
        ->get()
        ->each(function (PushNotification $notification) use (&$queuedCount): void {
            $claimed = PushNotification::query()
                ->whereKey($notification->getKey())
                ->where('status', PushNotification::STATUS_SCHEDULED)
                ->update([
                    'status' => PushNotification::STATUS_QUEUED,
                    'queued_at' => now(),
                ]);

            if ($claimed === 0) {
                return;
            }

            SendPushNotificationJob::dispatch($notification->getKey());
            $queuedCount++;
        });

    $this->info("Queued {$queuedCount} scheduled notification(s).");
})->purpose('Queue due scheduled push notifications');

Schedule::command('notifications:dispatch-scheduled')
    ->everyMinute()
    ->withoutOverlapping();

Artisan::command('notifications:weekly-pembangunan', function (AutomatedPushNotificationService $service) {
    if ($service->sendWeeklyPembangunanIfDue()) {
        $this->info('Notifikasi donasi pembangunan mingguan dikirim.');

        return;
    }

    $this->comment('Tidak ada notifikasi pembangunan mingguan yang dikirim (belum jadwalnya, sudah terkirim, atau dinonaktifkan).');
})->purpose('Kirim push otomatis rekap donasi pembangunan (uji/manual)');

Artisan::command('notifications:routine-reminders', function (AutomatedPushNotificationService $service) {
    $count = $service->sendRoutineRemindersForToday();
    if ($count > 0) {
        $this->info("Notifikasi pengingat H-1 kegiatan rutin: {$count} dikirim.");

        return;
    }

    $this->comment(
        'Tidak ada pengingat H-1 yang dikirim (bukan hari H-1, sudah terkirim hari ini, tidak ada kegiatan aktif, atau pengaturan dimatikan).',
    );
})->purpose('Kirim push H-1 untuk kegiatan rutin besok (uji/manual)');

Artisan::command('notifications:dispatch-automated', function (AutomatedPushNotificationService $service) {
    $settings = NotificationSetting::instance();
    $now = now(NotificationSchedule::TIMEZONE);
    $sent = [];

    if (NotificationSchedule::isSendWindowOpen(
        NotificationSchedule::routineReminderTime($settings),
        $now,
    )) {
        $count = $service->sendRoutineRemindersForToday();
        if ($count > 0) {
            $sent[] = "pengingat H-1: {$count}";
        }
    }

    if (
        NotificationSchedule::isWeeklyPembangunanDay($settings, $now)
        && NotificationSchedule::isSendWindowOpen(
            NotificationSchedule::weeklyPembangunanTime($settings),
            $now,
        )
        && $service->sendWeeklyPembangunanIfDue()
    ) {
        $sent[] = 'rekap pembangunan';
    }

    if ($sent === []) {
        return;
    }

    $this->info('Notifikasi otomatis dikirim: '.implode(', ', $sent));
})->purpose('Kirim push otomatis sesuai jam yang dikonfigurasi admin (WIB)');

Schedule::command('notifications:dispatch-automated')
    ->everyMinute()
    ->timezone(NotificationSchedule::TIMEZONE)
    ->withoutOverlapping();

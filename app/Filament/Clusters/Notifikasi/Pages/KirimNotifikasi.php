<?php

namespace App\Filament\Clusters\Notifikasi\Pages;

use App\Filament\Clusters\Notifikasi\NotifikasiPage;
use App\Filament\Clusters\Notifikasi\PushNotificationForm;
use App\Jobs\SendPushNotificationJob;
use App\Models\NotificationSetting;
use App\Models\PushNotification;
use App\Support\PushNotificationMedia;
use App\Support\PushNotificationPageOptions;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Illuminate\Support\Carbon;

class KirimNotifikasi extends NotifikasiPage
{
    protected static ?string $title = 'Kirim notifikasi kegiatan';

    protected static ?string $navigationLabel = 'Kirim notifikasi';

    protected static ?int $navigationSort = 20;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->fillForm();
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components(PushNotificationForm::components());
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('push-notification-form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Simpan')
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                            Action::make('reloadForm')
                                ->label('Reset form')
                                ->color('gray')
                                ->action('reloadForm'),
                        ])
                            ->alignment(Alignment::Start)
                            ->key('push-notification-actions'),
                    ]),
            ]);
    }

    public function fillForm(): void
    {
        $settings = NotificationSetting::instance();

        $this->form->fill([
            'title' => null,
            'body' => null,
            'target_audience' => $settings->default_target_audience ?: PushNotification::AUDIENCE_ALL,
            'click_action_route' => PushNotificationPageOptions::routeKeyFromStored($settings->default_click_action_url) ?? '',
            'image_url' => null,
            'delivery_mode' => 'now',
            'scheduled_at' => null,
        ]);
    }

    public function reloadForm(): void
    {
        $this->fillForm();

        Notification::make()
            ->title('Form notifikasi direset.')
            ->info()
            ->send();
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $isScheduled = ($state['delivery_mode'] ?? 'now') === 'schedule';

        $notification = PushNotification::query()->create([
            'created_by_user_id' => auth()->id(),
            'title' => (string) ($state['title'] ?? ''),
            'body' => (string) ($state['body'] ?? ''),
            'image_url' => PushNotificationMedia::extractFormUploadPath(
                $state['image_url'] ?? null,
                data_get($this->data, 'image_url'),
            ),
            'click_action_url' => PushNotificationPageOptions::normalizeStoredRoute($state['click_action_route'] ?? null),
            'target_audience' => (string) ($state['target_audience'] ?? PushNotification::AUDIENCE_ALL),
            'status' => $isScheduled ? PushNotification::STATUS_SCHEDULED : PushNotification::STATUS_QUEUED,
            'scheduled_at' => $isScheduled ? ($state['scheduled_at'] ?? null) : null,
            'queued_at' => $isScheduled ? null : now(),
            'payload' => [
                'type' => PushNotification::TYPE_MANUAL,
                'delivery_mode' => $state['delivery_mode'] ?? 'now',
            ],
        ]);

        if ($isScheduled) {
            $scheduledAt = Carbon::parse((string) ($state['scheduled_at'] ?? now()));

            $pending = SendPushNotificationJob::dispatch($notification->getKey());

            if ($scheduledAt->isFuture()) {
                $pending->delay($scheduledAt);
            }
        } else {
            $this->dispatchSendJob($notification->getKey());
        }

        $this->fillForm();

        Notification::make()
            ->title($isScheduled ? 'Notifikasi dijadwalkan.' : 'Notifikasi masuk antrean kirim.')
            ->body($isScheduled
                ? 'Push akan dikirim otomatis pada waktu jadwal. Pastikan `php artisan queue:work` tetap berjalan.'
                : 'Queue worker akan segera mengirim push ke perangkat aktif yang sesuai target.')
            ->success()
            ->send();
    }

    private function dispatchSendJob(int $notificationId): void
    {
        if (app()->environment('local') && config('services.firebase.dispatch_sync_in_local')) {
            SendPushNotificationJob::dispatchSync($notificationId);

            return;
        }

        SendPushNotificationJob::dispatch($notificationId);
    }
}

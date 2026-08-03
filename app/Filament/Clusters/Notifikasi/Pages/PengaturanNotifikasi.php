<?php

namespace App\Filament\Clusters\Notifikasi\Pages;

use App\Filament\Clusters\Notifikasi\NotificationSettingsForm;
use App\Filament\Clusters\Notifikasi\NotifikasiPage;
use App\Models\NotificationSetting;
use App\Support\NotificationSchedule;
use App\Support\PushNotificationMedia;
use App\Support\PushNotificationPageOptions;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;

class PengaturanNotifikasi extends NotifikasiPage
{
    protected static ?string $title = 'Pengaturan notifikasi';

    protected static ?string $navigationLabel = 'Pengaturan notifikasi';

    protected static ?int $navigationSort = 10;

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
        return $schema->components(NotificationSettingsForm::components());
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('notification-settings-form')
                    ->extraAttributes(['novalidate' => true])
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Simpan')
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                            Action::make('reloadForm')
                                ->label('Muat ulang')
                                ->color('gray')
                                ->action('reloadForm'),
                        ])
                            ->alignment(Alignment::Start)
                            ->key('notification-settings-actions'),
                    ]),
            ]);
    }

    public function fillForm(): void
    {
        $settings = NotificationSetting::instance();
        $this->form->fill([
            ...$settings->attributesToArray(),
            'auto_weekly_pembangunan_time' => NotificationSchedule::timeForPicker(
                $settings->auto_weekly_pembangunan_time,
                NotificationSchedule::DEFAULT_WEEKLY_PEMBANGUNAN_TIME,
            ),
            'auto_routine_reminder_time' => NotificationSchedule::timeForPicker(
                $settings->auto_routine_reminder_time,
                NotificationSchedule::DEFAULT_ROUTINE_REMINDER_TIME,
            ),
            'default_click_action_route' => PushNotificationPageOptions::routeKeyFromStored($settings->default_click_action_url) ?? 'home',
        ]);
    }

    public function reloadForm(): void
    {
        $this->fillForm();

        Notification::make()
            ->title('Pengaturan notifikasi dimuat ulang.')
            ->info()
            ->send();
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $record = NotificationSetting::instance();
        $record->fill([
            'notifications_enabled' => (bool) ($state['notifications_enabled'] ?? true),
            'prompt_on_load' => (bool) ($state['prompt_on_load'] ?? true),
            'auto_weekly_pembangunan_enabled' => (bool) ($state['auto_weekly_pembangunan_enabled'] ?? true),
            'auto_weekly_pembangunan_day' => NotificationSchedule::normalizeDay(
                $state['auto_weekly_pembangunan_day'] ?? null,
            ),
            'auto_weekly_pembangunan_time' => NotificationSchedule::normalizeFromPickerState(
                $state['auto_weekly_pembangunan_time'] ?? null,
                NotificationSchedule::DEFAULT_WEEKLY_PEMBANGUNAN_TIME,
            ),
            'auto_routine_reminder_enabled' => (bool) ($state['auto_routine_reminder_enabled'] ?? true),
            'auto_routine_reminder_time' => NotificationSchedule::normalizeFromPickerState(
                $state['auto_routine_reminder_time'] ?? null,
                NotificationSchedule::DEFAULT_ROUTINE_REMINDER_TIME,
            ),
            'default_target_audience' => (string) ($state['default_target_audience'] ?? 'all'),
            'default_click_action_url' => PushNotificationPageOptions::normalizeStoredRoute($state['default_click_action_route'] ?? 'home') ?? 'home',
            'default_icon_url' => PushNotificationMedia::extractFormUploadPath(
                $state['default_icon_url'] ?? null,
                data_get($this->data, 'default_icon_url'),
            ),
        ]);
        $record->save();

        Notification::make()
            ->title('Pengaturan notifikasi disimpan.')
            ->success()
            ->send();
    }
}

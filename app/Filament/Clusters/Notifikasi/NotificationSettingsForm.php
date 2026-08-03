<?php

namespace App\Filament\Clusters\Notifikasi;

use App\Models\PushNotification;
use App\Support\AutomatedPushNotificationPreview;
use App\Support\CmsImageUploadDefaults;
use App\Support\NotificationSchedule;
use App\Support\PushNotificationMedia;
use App\Support\PushNotificationPageOptions;
use App\Support\RoutineSchedule;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Illuminate\Support\HtmlString;

final class NotificationSettingsForm
{
    /**
     * @return array<Section>
     */
    public static function components(): array
    {
        return [
            // Section::make('Status Firebase')
            //     ->description('Konfigurasi web push dibaca dari file .env, sedangkan pengiriman backend memakai service account JSON.')
            //     ->schema([
            //         Grid::make(2)->schema([
            //             Placeholder::make('firebase_web_push_status')
            //                 ->label('Status web push')
            //                 ->content(fn (): string => config('services.firebase.web_push_enabled')
            //                     ? 'Siap: browser bisa minta izin dan mendaftarkan token.'
            //                     : 'Belum siap: lengkapi FIREBASE_API_KEY, FIREBASE_PROJECT_ID, FIREBASE_MESSAGING_SENDER_ID, FIREBASE_APP_ID, dan FIREBASE_VAPID_KEY.'),
            //             Placeholder::make('firebase_backend_status')
            //                 ->label('Status backend sender')
            //                 ->content(fn (): string => config('services.firebase.backend_enabled')
            //                     ? 'Siap: service account Firebase terdeteksi dan dapat dipakai job queue.'
            //                     : 'Belum siap: isi FIREBASE_SERVICE_ACCOUNT dengan path absolut ke service account JSON.'),
            //         ]),
            //     ]),
            Section::make('Perilaku notifikasi')
                ->schema([
                    Toggle::make('notifications_enabled')
                        ->label('Aktifkan pengiriman push')
                        ->helperText('Jika dimatikan, notifikasi manual maupun terjadwal tidak akan dikirim.')
                        ->default(true),
                    Toggle::make('prompt_on_load')
                        ->label('Minta izin notifikasi saat halaman dibuka')
                        // ->helperText('Menampilkan dialog izin bawaan browser (Chrome/Edge) saat pengunjung pertama kali buka situs. Safari tetap perlu klik tombol di footer. Butuh HTTPS atau http://127.0.0.1.')
                        ->helperText('Menampilkan dialog izin bawaan browser (Chrome/Edge) saat pengunjung pertama kali buka situs.')
                        ->default(true),
                ]),
            Section::make('Notifikasi otomatis')
                // ->description('Jadwal server membutuhkan `php artisan schedule:work` (atau `schedule:run` tiap menit) dan `php artisan queue:work`. Jam kirim memakai zona waktu WIB.')
                ->schema([
                    Toggle::make('auto_weekly_pembangunan_enabled')
                        ->label('Rekap donasi pembangunan')
                        ->helperText('Dikirim setiap minggu pada hari dan jam yang dipilih. Isi: total minggu ini + total keseluruhan. Klik → halaman donasi.')
                        ->default(true)
                        ->live(),
                    Select::make('auto_weekly_pembangunan_day')
                        ->label('Hari kirim rekap pembangunan')
                        ->options(RoutineSchedule::DAY_OPTIONS)
                        ->default(NotificationSchedule::DEFAULT_WEEKLY_PEMBANGUNAN_DAY)
                        ->required(),
                    DateTimePicker::make('auto_weekly_pembangunan_time')
                        ->label('Jam kirim rekap pembangunan (WIB)')
                        ->date(false)
                        ->seconds(false)
                        ->native(false)
                        ->displayFormat('H:i')
                        ->minutesStep(5)
                        ->default(NotificationSchedule::DEFAULT_WEEKLY_PEMBANGUNAN_TIME)
                        ->helperText('Contoh: 09:00 untuk pengiriman pada pagi hari.'),
                    Toggle::make('auto_routine_reminder_enabled')
                        ->label('Pengingat H-1 kegiatan rutin')
                        ->helperText('Dikirim setiap hari pada jam yang Anda atur. Hanya kegiatan yang diaktifkan di menu Pengingat H-1. Klik → halaman kegiatan.')
                        ->default(true)
                        ->live(),
                    DateTimePicker::make('auto_routine_reminder_time')
                        ->label('Jam kirim pengingat H-1 (WIB)')
                        ->date(false)
                        ->seconds(false)
                        ->native(false)
                        ->displayFormat('H:i')
                        ->minutesStep(5)
                        ->default(NotificationSchedule::DEFAULT_ROUTINE_REMINDER_TIME)
                        ->helperText('Contoh: 08:00 untuk pengingat pagi sebelum kegiatan besok.'),
                ]),
            Section::make('Pratinjau — rekap donasi pembangunan')
                ->description(fn (): string => 'Contoh notifikasi yang dikirim otomatis. Jadwal: '
                    .NotificationSchedule::weeklyPembangunanLabel().'. Nominal mengikuti data donasi pembangunan di database saat ini.')
                ->schema([
                    Placeholder::make('weekly_pembangunan_preview')
                        ->label('')
                        ->content(fn (): HtmlString => AutomatedPushNotificationPreview::renderWeeklyPembangunanCard()),
                ])
                ->collapsible(),
            Section::make('Default pengiriman manual')
                ->schema([
                    Select::make('default_target_audience')
                        ->label('Target default')
                        ->options(PushNotification::audienceOptions())
                        ->default(PushNotification::AUDIENCE_ALL)
                        ->required(),
                    Select::make('default_click_action_route')
                        ->label('Halaman default saat notifikasi diklik')
                        ->options(fn (): array => collect(PushNotificationPageOptions::selectOptions())
                            ->except('')
                            ->all())
                        ->default('home')
                        ->searchable()
                        ->native(false)
                        ->required(),
                    CmsImageUploadDefaults::applyLogo(
                        FileUpload::make('default_icon_url')
                            ->label('Logo default notifikasi')
                            ->disk('public')
                            ->directory('push-notifications/branding')
                            ->visibility('public')
                            ->imageEditor(),
                    )
                        ->maxSize(512)
                        ->helperText(
                            'Dipakai sebagai ikon/gambar bawaan push. Kosongkan untuk memakai logo situs (Konten manajemen → Header) atau '
                            .PushNotificationMedia::BUILTIN_FALLBACK_PATH.'.',
                        ),
                ]),
        ];
    }
}

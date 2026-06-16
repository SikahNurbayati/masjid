<?php

namespace App\Filament\Clusters\Notifikasi;

use App\Support\AutomatedPushNotificationPreview;
use App\Support\RoutineProgramSchedule;
use App\Support\RoutineSchedule;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Illuminate\Support\HtmlString;

final class RoutineReminderForm
{
    /**
     * @return array<Section>
     */
    public static function components(): array
    {
        return [
            Section::make('Pengingat kegiatan rutin (H-1)')
                ->description(
                    'Daftarkan kegiatan yang akan menerima notifikasi otomatis sehari sebelumnya. '
                    .'Matikan toggle untuk menghentikan pengingat/notifikasi.'
                )
                ->schema([
                    Repeater::make('reminders')
                        ->label('Kegiatan')
                        ->schema([
                            Toggle::make('push_reminder_enabled')
                                ->label('Kirim pengingat H-1')
                                ->default(true)
                                ->inline(false)
                                ->live()
                                ->helperText('Nonaktifkan jika kegiatan sudah tidak berjalan.'),
                            Hidden::make('id'),
                            TextInput::make('title')
                                ->label('Nama kegiatan')
                                ->required()
                                ->maxLength(200)
                                ->live(onBlur: true),
                            Select::make('day_of_week')
                                ->label('Hari kegiatan')
                                ->options(RoutineSchedule::DAY_OPTIONS)
                                ->required()
                                ->native(false)
                                ->live(),
                            Placeholder::make('schedule_preview')
                                ->label('Teks di notifikasi')
                                ->content(function ($get): HtmlString {
                                    $day = $get('day_of_week');
                                    $text = RoutineProgramSchedule::buildDisplaySchedule(
                                        $day !== null && $day !== '' ? (int) $day : null,
                                        RoutineProgramSchedule::normalizeTimeString($get('schedule_start')),
                                        RoutineProgramSchedule::normalizeTimeString($get('schedule_end')),
                                    );

                                    return new HtmlString(
                                        $text !== ''
                                            ? '<span class="text-sm text-gray-600 dark:text-gray-400">'.e($text).'</span>'
                                            : '<span class="text-sm text-gray-400">Pilih hari dan jam</span>'
                                    );
                                }),
                            DateTimePicker::make('schedule_start')
                                ->label('Jam mulai')
                                ->date(false)
                                ->seconds(false)
                                ->native(false)
                                ->displayFormat('H:i')
                                ->minutesStep(5)
                                ->live(onBlur: true),
                            DateTimePicker::make('schedule_end')
                                ->label('Jam selesai')
                                ->date(false)
                                ->seconds(false)
                                ->native(false)
                                ->displayFormat('H:i')
                                ->minutesStep(5)
                                ->live(onBlur: true),
                            TextInput::make('speaker')
                                ->label('Pemateri (opsional)')
                                ->maxLength(160)
                                ->live(onBlur: true),
                            Placeholder::make('push_notification_preview')
                                ->label('Pratinjau notifikasi H-1')
                                ->content(function ($get): HtmlString {
                                    if (! $get('push_reminder_enabled')) {
                                        return AutomatedPushNotificationPreview::renderRoutineH1DisabledCard();
                                    }

                                    return AutomatedPushNotificationPreview::renderRoutineH1Card([
                                        'title' => $get('title'),
                                        'day_of_week' => $get('day_of_week'),
                                        'schedule_start' => $get('schedule_start'),
                                        'schedule_end' => $get('schedule_end'),
                                        'speaker' => $get('speaker'),
                                    ]);
                                })
                                ->columnSpanFull(),
                        ])
                        ->columns(['md' => 2])
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => filled($state['title'] ?? null)
                            ? (string) $state['title']
                            : null)
                        ->addActionLabel('Tambah kegiatan')
                        ->columnSpanFull(),
                ]),
        ];
    }
}

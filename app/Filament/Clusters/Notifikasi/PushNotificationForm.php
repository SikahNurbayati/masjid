<?php

namespace App\Filament\Clusters\Notifikasi;

use App\Models\PushNotification;
use App\Support\CmsImageUploadDefaults;
use App\Support\PushNotificationPageOptions;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;

final class PushNotificationForm
{
    /**
     * @return array<Section>
     */
    public static function components(): array
    {
        return [
            Section::make('Pesan notifikasi')
                ->description('Buat notifikasi push yang bisa langsung dikirim atau dijadwalkan.')
                ->schema([
                    TextInput::make('title')
                        ->label('Judul notifikasi')
                        ->required()
                        ->maxLength(160),
                    Textarea::make('body')
                        ->label('Isi pesan')
                        ->required()
                        ->rows(4)
                        ->columnSpanFull(),
                    Select::make('target_audience')
                        ->label('Target penerima')
                        ->options(PushNotification::audienceOptions())
                        ->required(),
                    Select::make('click_action_route')
                        ->label('Halaman saat notifikasi diklik')
                        ->options(fn (): array => PushNotificationPageOptions::selectOptions())
                        ->searchable()
                        ->native(false)
                        ->helperText('Pilih halaman tujuan'),
                    CmsImageUploadDefaults::applyCardThumbnail(
                        FileUpload::make('image_url')
                            ->label('Gambar / logo notifikasi (opsional)')
                            ->disk('public')
                            ->directory('push-notifications')
                            ->visibility('public')
                            ->imageEditor(),
                    )
                        ->maxSize(1024)
                        ->helperText('Maks. 1 MB. Kosongkan untuk logo default.'),
                    Select::make('delivery_mode')
                        ->label('Waktu kirim')
                        ->options([
                            'now' => 'Kirim sekarang',
                            'schedule' => 'Jadwalkan',
                        ])
                        ->default('now')
                        ->live()
                        ->required(),
                    DateTimePicker::make('scheduled_at')
                        ->label('Jadwalkan pada')
                        ->seconds(false)
                        ->native(false)
                        ->visible(fn (Get $get): bool => $get('delivery_mode') === 'schedule')
                        ->required(fn (Get $get): bool => $get('delivery_mode') === 'schedule')
                        // ->helperText('Waktu mengikuti zona aplikasi (Asia/Jakarta). Pastikan queue worker (`php artisan queue:work`) tetap berjalan saat jadwal tiba.'),
                ]),
        ];
    }
}

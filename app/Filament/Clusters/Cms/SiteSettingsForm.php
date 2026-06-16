<?php

namespace App\Filament\Clusters\Cms;

use App\Models\SiteSettings;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

final class SiteSettingsForm
{
    /**
     * @return array<Section>
     */
    public static function components(): array
    {
        return [
            Section::make('Brand & Logo (Header)')
                ->description('')
                ->collapsible()
                ->collapsed()
                ->columns(['md' => 2])
                ->schema([
                    TextInput::make('brand_primary')->label('Brand (kata 1)')->maxLength(60),
                    TextInput::make('brand_secondary')->label('Brand (kata 2)')->maxLength(60),
                    FileUpload::make('logo_path')
                        ->label('Logo (bulat)')
                        ->image()
                        ->disk('public')
                        ->directory('cms/site')
                        ->imageEditor()
                        ->helperText('Opsional.'),
                ]),
            Section::make('Navigasi utama')
                ->description('Pilih halaman dari daftar tetap, ubah teks tampil, urutkan, atau hapus item. Tidak bisa menambah baris menu baru.')
                ->collapsible()
                ->collapsed()
                ->schema([
                    Repeater::make('main_navigation')
                        ->label('Item menu')
                        ->schema([
                            Select::make('route')
                                ->label('Halaman')
                                ->options(SiteSettings::mainNavigationRouteOptions())
                                ->required()
                                ->native(false)
                                ->searchable()
                                ->hiddenLabel(),
                            TextInput::make('label')
                                ->label('Teks tampil')
                                ->maxLength(60)
                                ->required()
                                ->hiddenLabel(),
                        ])
                        ->table([
                            TableColumn::make('Halaman'),
                            TableColumn::make('Teks tampil'),
                        ])
                        ->compact()
                        ->addable(false)
                        ->deletable()
                        ->reorderable()
                        ->reorderableWithDragAndDrop(false)
                        ->reorderableWithButtons()
                        ->columnSpanFull(),
                ]),
            Section::make('Kontak & footer')
                ->collapsible()
                ->collapsed()
                ->columns(['md' => 2])
                ->schema([
                    TextInput::make('phone')->label('Telepon / WhatsApp (header)')->maxLength(60),
                    TextInput::make('email')->label('Email')->maxLength(120),
                    TextInput::make('address_short')->label('Alamat singkat')->maxLength(160),
                    Textarea::make('address_full')->label('Alamat lengkap')->rows(3)->columnSpanFull(),
                    TextInput::make('map_url')->label('URL embed peta (default kontak)')->maxLength(1000)->columnSpanFull()
                        ->helperText('Wajib isi Lintang/Bujur di bawah jika menggunakan link pendek. Untuk link panjang, sistem akan mendeteksi koordinat secara otomatis.'),
                    TextInput::make('prayer_latitude')
                        ->label('Lintang (jadwal salat)')
                        ->numeric()
                        ->step(0.0000001)
                        ->helperText('Disarankan jika URL peta tidak memuat koordinat. Dipakai untuk jadwal salat (API) dan embed peta.'),
                    TextInput::make('prayer_longitude')
                        ->label('Bujur (jadwal salat)')
                        ->numeric()
                        ->step(0.0000001),
                    Textarea::make('footer_tagline')->label('Tagline footer')->rows(2)->columnSpanFull(),
                    // TextInput::make('arisma_whatsapp')->label('WhatsApp ARISMA (opsional)')->maxLength(60),
                    // TextInput::make('arisma_email')->label('Email ARISMA (opsional)')->maxLength(120),
                ]),
            Section::make('Header per halaman (hero kecil)')
                ->description('Judul & gambar latar untuk halaman selain beranda.')
                ->collapsible()
                ->collapsed()
                ->schema([
                    Repeater::make('page_headers')
                        ->label('Daftar header')
                        ->schema([
                            Select::make('route')
                                ->label('Halaman (route)')
                                ->options([
                                    'home' => 'Beranda',
                                    'profile' => 'Tentang masjid',
                                    'activities' => 'Kegiatan',
                                    'donation' => 'Donasi',
                                    'contact' => 'Kontak',
                                    'arisma' => 'Arisma',
                                ])
                                ->required(),
                            TextInput::make('title')->label('Judul header')->maxLength(120),
                            FileUpload::make('background_image')
                                ->label('Background image')
                                ->image()
                                ->disk('public')
                                ->directory('cms/site/headers')
                                ->imageEditor(),
                        ])
                        ->collapsible()
                        ->columnSpanFull(),
                ]),
        ];
    }
}

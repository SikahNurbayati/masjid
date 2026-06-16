<?php

namespace App\Filament\Clusters\Cms;

use App\Support\CmsImageUploadDefaults;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;

final class HomePageContentForm
{
    /**
     * Route aman untuk CTA (hanya halaman publik utama).
     *
     * @return array<string, string>
     */
    public static function publicRouteOptions(): array
    {
        return [
            'home' => 'Beranda',
            'profile' => 'Tentang masjid',
            'activities' => 'Kegiatan',
            'contact' => 'Kontak',
            'donation' => 'Donasi',
        ];
    }

    /**
     * @return array<Section>
     */
    public static function components(): array
    {
        return [
            Section::make('Hero')
                ->description('Teks welcome, deskripsi singkat, dalil, judul selamat datang, dan CTA.')
                ->collapsible()
                ->collapsed()
                ->columns(2)
                ->schema([
                    TextInput::make('hero_kicker')->label('Welcome (teks kecil)')->maxLength(80),
                    Textarea::make('hero_subtitle')->label('Deskripsi singkat')->rows(3)->columnSpanFull(),
                    Textarea::make('hero_verse_translation')->label('Arti / terjemahan dalil')->rows(2)->columnSpanFull(),
                    TextInput::make('hero_verse_ref')->label('Nama surat / referensi')->maxLength(80),
                    Textarea::make('hero_verse_arabic')->label('Dalil (Arab)')->rows(2)->columnSpanFull(),
                    TextInput::make('hero_title')->label('Teks selamat datang')->maxLength(255)->columnSpanFull(),
                    TextInput::make('hero_cta_label')->label('Label tombol CTA')->maxLength(60),
                    Select::make('hero_cta_route')
                        ->label('Tujuan CTA')
                        ->options(self::publicRouteOptions())
                        ->default('profile'),
                    CmsImageUploadDefaults::applyHero(
                        FileUpload::make('hero_image')
                            ->label('Gambar latar hero')
                            ->disk('public')
                            ->directory('cms/home')
                            ->columnSpanFull(),
                    ),
                ]),
            Section::make('Tentang masjid')
                ->collapsible()
                ->collapsed()
                ->columns(2)
                ->schema([
                    TextInput::make('about_kicker')->label('Teks kecil di atas judul')->maxLength(120),
                    TextInput::make('about_title')->label('Judul blok')->maxLength(200),
                    Textarea::make('about_body')->label('Isi teks')->rows(6)->columnSpanFull(),
                    CmsImageUploadDefaults::applyGallery(
                        FileUpload::make('about_images')
                            ->label('Galeri slider')
                            ->multiple()
                            ->reorderable()
                            ->disk('public')
                            ->directory('cms/home/about')
                            ->maxFiles(12)
                            ->columnSpanFull(),
                    ),
                    TextInput::make('about_cta_primary_label')->label('CTA utama — label')->maxLength(80),
                    Select::make('about_cta_primary_route')->label('CTA utama — halaman')->options(self::publicRouteOptions()),
                    TextInput::make('about_cta_secondary_label')->label('CTA sekunder — label')->maxLength(80),
                    Select::make('about_cta_secondary_route')->label('CTA sekunder — halaman')->options(self::publicRouteOptions()),
                ]),
            Section::make('Petugas harian')
                ->collapsible()
                ->collapsed()
                ->columns(2)
                ->schema([
                    TextInput::make('officers_section_kicker')->label('Teks kecil (kicker)')->maxLength(80),
                    TextInput::make('officers_section_title')->label('Judul blok')->maxLength(160),
                    Grid::make(2)->schema([
                        TextInput::make('officers.subuh.imam')->label('Subuh — Imam')->maxLength(120),
                        TextInput::make('officers.subuh.muadzin')->label('Subuh — Muadzin')->maxLength(120),
                        TextInput::make('officers.dzuhur.imam')->label('Dzuhur — Imam')->maxLength(120),
                        TextInput::make('officers.dzuhur.muadzin')->label('Dzuhur — Muadzin')->maxLength(120),
                        TextInput::make('officers.ashar.imam')->label('Ashar — Imam')->maxLength(120),
                        TextInput::make('officers.ashar.muadzin')->label('Ashar — Muadzin')->maxLength(120),
                        TextInput::make('officers.maghrib.imam')->label('Maghrib — Imam')->maxLength(120),
                        TextInput::make('officers.maghrib.muadzin')->label('Maghrib — Muadzin')->maxLength(120),
                        TextInput::make('officers.isya.imam')->label('Isya — Imam')->maxLength(120),
                        TextInput::make('officers.isya.muadzin')->label('Isya — Muadzin')->maxLength(120),
                    ]),
                ]),
            Section::make('Kegiatan (grid)')
                ->collapsible()
                ->collapsed()
                ->columns(2)
                ->schema([
                    TextInput::make('activities_kicker')->label('Teks kecil di atas judul')->maxLength(80),
                    TextInput::make('activities_heading')->label('Judul blok')->maxLength(160),
                    Repeater::make('activities')
                        ->label('Daftar kegiatan')
                        ->schema([
                            Select::make('activity_type')
                                ->label('Tipe kegiatan')
                                ->options([
                                    'routine' => 'Pengajian rutin',
                                    'holiday' => 'Hari besar',
                                    'general' => 'Umum',
                                ])
                                ->default('general'),
                            CmsImageUploadDefaults::applyCardThumbnail(
                                FileUpload::make('image')
                                    ->label('Gambar')
                                    ->disk('public')
                                    ->directory('cms/home/activities'),
                            )->imageEditor(),
                            TextInput::make('title')->label('Judul')->maxLength(200),
                            Textarea::make('description')->label('Deskripsi')->rows(2),
                        ])
                        ->collapsible()
                        ->reorderable()
                        ->columnSpanFull(),
                ]),
            Section::make('Support us')
                ->collapsible()
                ->collapsed()
                ->columns(2)
                ->schema([
                    TextInput::make('support_kicker')->label('Kicker')->maxLength(80),
                    TextInput::make('support_heading')->label('Judul')->maxLength(160),
                    CmsImageUploadDefaults::applyWideSideImage(
                        FileUpload::make('support_image')
                            ->label('Gambar besar (kiri)')
                            ->disk('public')
                            ->directory('cms/home/support')
                            ->columnSpanFull(),
                    )->imageEditor(),
                    Repeater::make('support_cards')
                        ->label('Kartu (jumlah bebas)')
                        ->schema([
                            CmsImageUploadDefaults::applyCardThumbnail(
                                FileUpload::make('image')
                                    ->label('Gambar')
                                    ->disk('public')
                                    ->directory('cms/home/support/cards'),
                            )->imageEditor(),
                            TextInput::make('title')->label('Judul')->maxLength(200),
                            Textarea::make('description')->label('Deskripsi')->rows(2),
                            TextInput::make('cta_label')->label('Label tombol')->maxLength(40),
                            // TextInput::make('cta_link')->label('Link tombol (opsional)')->maxLength(500)
                            //     ->helperText('Kosongkan untuk mengarah ke halaman Donasi.'),
                        ])
                        ->collapsible()
                        ->reorderable()
                        ->columnSpanFull(),
                ]),
            Section::make('Kegiatan terdekat')
                ->collapsible()
                ->collapsed()
                ->columns(2)
                ->schema([
                    TextInput::make('events_kicker')->label('Teks kecil di atas judul')->maxLength(80),
                    TextInput::make('events_heading')->label('Judul blok')->maxLength(160),
                    CmsImageUploadDefaults::applyWideSideImage(
                        FileUpload::make('events_image')
                            ->label('Gambar samping')
                            ->disk('public')
                            ->directory('cms/home/events')
                            ->columnSpanFull(),
                    )->imageEditor(),
                    Repeater::make('upcoming_events')
                        ->label('Daftar agenda')
                        ->schema([
                            TextInput::make('title')->label('Judul')->required()->maxLength(200),
                            DateTimePicker::make('starts_at')
                                ->label('Tanggal & jam')
                                ->seconds(false)
                                ->native(false)
                                ->required()
                                ->columnSpanFull(),
                            Textarea::make('summary')->label('Ringkasannya')->rows(2),
                        ])
                        ->collapsible()
                        ->reorderable()
                        ->columnSpanFull(),
                ]),
            Section::make('Progres donasi pembangunan')
                ->description('Nominal tampilan di website dihitung otomatis dari data donasi kategori Pembangunan. Atur target untuk persentase progress bar.')
                ->collapsible()
                ->collapsed()
                ->columns(2)
                ->schema([
                    TextInput::make('construction_kicker')->label('Teks kecil di atas judul')->maxLength(80),
                    TextInput::make('construction_heading')->label('Judul blok')->maxLength(200),
                    Textarea::make('construction_total_caption')->label('Teks di bawah nominal')->rows(2)->columnSpanFull(),
                    TextInput::make('construction_goal_amount')
                        ->label('Target nominal (Rp, angka saja)')
                        ->numeric()
                        ->minValue(1)
                        ->helperText('Persentase = total terkumpul ÷ target (maks. 100%).'),
                    TextInput::make('construction_cta_label')->label('Label CTA')->maxLength(60),
                ]),
            Section::make('Ajakan donasi')
                ->description('Total donatur & total donasi di halaman depan diambil otomatis dari database donasi.')
                ->collapsible()
                ->collapsed()
                ->columns(2)
                ->schema([
                    TextInput::make('donation_pitch_kicker')->label('Teks kecil di atas judul')->maxLength(80),
                    TextInput::make('donation_pitch_title')->label('Judul')->maxLength(255),
                    Textarea::make('donation_pitch_body')->label('Teks ajakan')->rows(4)->columnSpanFull(),
                    TextInput::make('donation_cta_primary_label')->label('Tombol utama — label')->maxLength(60),
                    Select::make('donation_cta_primary_route')->label('Tombol utama — halaman')->options(self::publicRouteOptions()),
                    TextInput::make('donation_cta_secondary_label')->label('Tombol sekunder — label')->maxLength(60),
                    Select::make('donation_cta_secondary_route')->label('Tombol sekunder — halaman')->options(self::publicRouteOptions()),
                ]),
            Section::make('Video & peta')
                ->collapsible()
                ->collapsed()
                ->schema([
                    TextInput::make('video_section_title')->label('Judul blok video')->maxLength(120)->columnSpanFull(),
                    TextInput::make('video_url')->label('URL video (YouTube / dll.)')->maxLength(500)
                        ->helperText('Tempelkan tautan YouTube di sini. Sistem akan menampilkannya secara otomatis. Gunakan pilihan ini jika HTML embed dikosongkan.')
                        ->columnSpanFull(),
                    // FileUpload::make('video_file')
                    //     ->label('Unggah video (mp4, webm)')
                    //     ->disk('public')
                    //     ->directory('cms/home/video')
                    //     ->acceptedFileTypes(['video/mp4', 'video/webm'])
                    //     ->maxSize(204800)
                    //     ->validationMessages(CmsImageUploadDefaults::videoValidationMessages(204800))
                    //     ->helperText('Tipe: MP4 atau WebM. Maks. 200 MB di kolom ini hanya jalan jika server siap: PHP (upload/post), LIVEWIRE_MAX_UPLOAD_KB di .env (mis. 204800 untuk video besar), Nginx client_max_body_size. Default Livewire ~12 MB cukup untuk foto HD; unggah video besar wajib naikkan env + PHP. Dipakai untuk pemutaran jika HTML embed di bawah kosong. Pastikan `php artisan storage:link` sudah dijalankan.')
                    //     ->columnSpanFull(),
                    Textarea::make('video_embed_html')
                        ->label('HTML embed (opsional)')
                        ->rows(3)
                        ->helperText('Kosongkan jika ingin memakai URL video YouTube. Jika ada isi (termasuk spasi), blok ini menang dan file/URL tidak dipakai.')
                        ->columnSpanFull(),
                    TextInput::make('map_section_title')->label('Judul blok peta')->maxLength(120)->columnSpanFull(),
                    TextInput::make('map_embed_url')->label('URL embed peta')->maxLength(1000)->columnSpanFull(),
                ]),
        ];
    }
}

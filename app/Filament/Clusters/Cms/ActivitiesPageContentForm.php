<?php

namespace App\Filament\Clusters\Cms;

use App\Support\CmsImageUploadDefaults;
use App\Support\HomepageActivityCatalog;
use App\Support\RoutineProgramSchedule;
use App\Support\RoutineSchedule;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Illuminate\Support\HtmlString;

final class ActivitiesPageContentForm
{
    /**
     * @return array<Section>
     */
    public static function components(): array
    {
        return [
            Section::make('Judul halaman')
                ->collapsible()
                ->collapsed()
                ->columns(['md' => 2])
                ->schema([
                    TextInput::make('page_kicker')->label('Kicker')->maxLength(80),
                    TextInput::make('page_title')->label('Judul utama')->maxLength(160),
                    Textarea::make('routine_description')->label('Deskripsi di bawah judul')->rows(3)->columnSpanFull(),
                    TextInput::make('routine_tab_label')->label('Label tab pengajian rutin')->maxLength(80),
                    TextInput::make('holiday_tab_label')->label('Label tab hari besar')->maxLength(80),
                ]),
            Section::make('Tampilan beranda')
                ->description('Kegiatan terdekat di beranda dihitung otomatis dari jadwal rutin & tanggal hari besar di bawah.')
                ->collapsible()
                ->collapsed()
                ->schema([
                    Placeholder::make('homepage_featured_hint')
                        ->label('Grid kegiatan beranda')
                        ->content(new HtmlString(
                            '<p class="text-sm text-gray-600 dark:text-gray-400">'
                            .'Centang <strong>Tampil di beranda</strong> pada minimal '
                            .HomepageActivityCatalog::MIN_FEATURED
                            .' kegiatan (rutin atau hari besar). Urutan mengikuti posisi di form ini.'
                            .'</p>'
                        ))
                        ->columnSpanFull(),
                ]),
            Section::make('Pengajian rutin')
                ->description('Judul dan hari kegiatan wajib diisi. ID URL dibuat otomatis dari judul.')
                ->collapsible()
                ->collapsed()
                ->schema([
                    Repeater::make('routine_programs')
                        ->label('Program')
                        ->schema([
                            Hidden::make('id'),
                            Toggle::make('show_on_homepage')
                                ->label('Tampil di beranda')
                                ->default(false)
                                ->helperText('Centang untuk menampilkan kegiatan ini di grid beranda.'),
                            TextInput::make('title')->label('Judul')->required()->maxLength(200),
                            Toggle::make('push_reminder_enabled')
                                ->label('Pengingat push H-1')
                                ->default(false)
                                ->helperText('Aktifkan di menu Notifikasi → Pengingat H-1, atau nyalakan di sini.'),
                            Select::make('day_of_week')
                                ->label('Hari kegiatan')
                                ->options(RoutineSchedule::DAY_OPTIONS)
                                ->required()
                                ->native(false)
                                ->live()
                                ->helperText('Hari ini dipakai untuk jadwal tampilan dan pengingat H-1.'),
                            Placeholder::make('schedule_preview')
                                ->label('Jadwal tampilan')
                                ->content(function ($get): HtmlString {
                                    $day = $get('day_of_week');
                                    $start = $get('schedule_start');
                                    $end = $get('schedule_end');
                                    $text = RoutineProgramSchedule::buildDisplaySchedule(
                                        $day !== null && $day !== '' ? (int) $day : null,
                                        RoutineProgramSchedule::normalizeTimeString($start),
                                        RoutineProgramSchedule::normalizeTimeString($end),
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
                                ->minutesStep(5),
                            DateTimePicker::make('schedule_end')
                                ->label('Jam selesai')
                                ->date(false)
                                ->seconds(false)
                                ->native(false)
                                ->displayFormat('H:i')
                                ->minutesStep(5)
                                ->after('schedule_start'),
                            TextInput::make('speaker')->label('Pemateri')->maxLength(160),
                            Textarea::make('desc')->label('Deskripsi')->rows(3),
                            CmsImageUploadDefaults::applyGallery(
                                FileUpload::make('gallery_uploads')
                                    ->label('Galeri foto')
                                    ->multiple()
                                    ->reorderable()
                                    ->disk('public')
                                    ->directory('cms/activities/routine')
                                    ->visibility('public')
                                    ->helperText('Foto pertama di galeri dipakai sebagai sampul. Foto baru otomatis jadi sampul; geser urutan bila perlu.'),
                            )->imageEditor()->columnSpanFull(),
                        ])
                        ->columns(['md' => 2])
                        ->collapsible()
                        ->columnSpanFull(),
                ]),
            Section::make('Hari besar')
                ->collapsible()
                ->collapsed()
                ->schema([
                    Repeater::make('holiday_events')
                        ->label('Acara')
                        ->schema([
                            Hidden::make('id'),
                            Toggle::make('show_on_homepage')
                                ->label('Tampil di beranda')
                                ->default(false)
                                ->helperText('Centang untuk menampilkan kegiatan ini di grid beranda.'),
                            TextInput::make('year')->label('Tahun')->numeric()->minValue(1900)->maxValue(2100)->required(),
                            TextInput::make('title')->label('Judul')->required()->maxLength(200),
                            DatePicker::make('date')
                                ->label('Tanggal (boleh diketik)')
                                ->native(false)
                                ->helperText('Pilih via kalender atau ketik manual (YYYY-MM-DD).'),
                            Textarea::make('summary')->label('Ringkasan')->rows(2),
                            CmsImageUploadDefaults::applyHolidayCover(
                                FileUpload::make('image')
                                    ->label('Gambar sampul')
                                    ->disk('public')
                                    ->directory('cms/activities/holidays')
                                    ->visibility('public')
                                    ->helperText('Opsional jika sudah mengisi galeri. Unggah di sini untuk mengganti sampul secara langsung.'),
                            )->imageEditor(),
                            CmsImageUploadDefaults::applyGallery(
                                FileUpload::make('gallery_uploads')
                                    ->label('Galeri dokumentasi')
                                    ->multiple()
                                    ->reorderable()
                                    ->disk('public')
                                    ->directory('cms/activities/holidays/gallery')
                                    ->visibility('public')
                                    ->helperText('Foto baru otomatis jadi sampul. Geser foto ke posisi pertama untuk mengganti sampul manual.'),
                            )->imageEditor()->columnSpanFull(),
                        ])
                        ->collapsible()
                        ->columnSpanFull(),
                ]),
        ];
    }
}

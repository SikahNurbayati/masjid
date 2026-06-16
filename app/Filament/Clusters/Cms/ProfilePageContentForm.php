<?php

namespace App\Filament\Clusters\Cms;

use App\Support\CmsImageUploadDefaults;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

final class ProfilePageContentForm
{
    /**
     * @return array<Section>
     */
    public static function components(): array
    {
        return [
            Section::make('Hero profil')
                ->description('Bagian atas halaman /profile.')
                ->collapsible()
                ->collapsed()
                ->columns(['md' => 2])
                ->schema([
                    CmsImageUploadDefaults::applyProfileHero(
                        FileUpload::make('hero_image')
                            ->label('Gambar latar')
                            ->disk('public')
                            ->directory('cms/profile'),
                    )->imageEditor(),
                    TextInput::make('hero_kicker')->label('Teks kecil (kicker)')->maxLength(80),
                    TextInput::make('mosque_name')->label('Nama masjid')->maxLength(255),
                    TextInput::make('address_short')->label('Alamat singkat')->maxLength(255)->columnSpanFull(),
                ]),
            Section::make('Sejarah')
                ->collapsible()
                ->collapsed()
                ->columns(['md' => 2])
                ->schema([
                    TextInput::make('history_story_kicker')->label('Kicker blok sejarah')->maxLength(80),
                    TextInput::make('history_section_title')->label('Judul blok sejarah')->maxLength(160),
                    TextInput::make('history_summary_card_title')->label('Judul kartu ringkasan')->maxLength(120),
                    TextInput::make('history_timeline_card_title')->label('Judul kartu timeline')->maxLength(120),
                    Textarea::make('history')->label('Teks ringkasan / narasi panjang')->rows(10)->columnSpanFull(),
                    Repeater::make('history_timeline')
                        ->label('Timeline perjalanan')
                        ->schema([
                            TextInput::make('year')->label('Tahun / label')->maxLength(40),
                            TextInput::make('title')->label('Judul')->maxLength(200),
                            Textarea::make('desc')->label('Deskripsi')->rows(2),
                        ])
                        ->collapsible()
                        ->columnSpanFull(),
                ]),
            Section::make('Visi & misi')
                ->collapsible()
                ->collapsed()
                ->columns(['md' => 2])
                ->schema([
                    TextInput::make('vision_section_kicker')->label('Kicker blok')->maxLength(80),
                    TextInput::make('vision_section_title')->label('Judul blok')->maxLength(160),
                    Textarea::make('vision')->label('Visi')->rows(3)->columnSpanFull(),
                    Textarea::make('vision_note')->label('Catatan di bawah visi')->rows(2)->columnSpanFull(),
                    Repeater::make('missions')
                        ->label('Poin misi')
                        ->simple(
                            TextInput::make('line')
                                ->placeholder('Contoh: Menyelenggarakan ibadah yang khusyuk')
                                ->maxLength(500)
                                ->required(),
                        )
                        ->deletable()
                        ->addActionLabel('Tambah poin')
                        ->reorderableWithButtons()
                        ->reorderableWithDragAndDrop(false)
                        ->columnSpanFull(),
                ]),
            Section::make('Struktur organisasi')
                ->collapsible()
                ->collapsed()
                ->columns(2)
                ->schema([
                    TextInput::make('structure_section_kicker')->label('Kicker blok')->maxLength(80),
                    TextInput::make('structure_section_title')->label('Judul blok')->maxLength(160),
                    Textarea::make('structure_subnote')->label('Teks penjelasan di samping judul')->rows(3)->columnSpanFull(),
                    Repeater::make('structure')
                        ->label('Pengurus / struktur')
                        ->schema([
                            TextInput::make('role')->label('Jabatan')->required()->maxLength(120),
                            TextInput::make('name')->label('Nama')->required()->maxLength(120),
                            TextInput::make('group')->label('Kelompok (mis. Inti, Bidang)')->maxLength(80),
                        ])
                        ->collapsible()
                        ->columnSpanFull(),
                ]),
        ];
    }
}

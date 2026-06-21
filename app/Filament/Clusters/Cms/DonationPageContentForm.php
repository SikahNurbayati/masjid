<?php

namespace App\Filament\Clusters\Cms;

use App\Filament\Forms\MoneyTextInput;
use App\Models\Donation;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

final class DonationPageContentForm
{
    /**
     * @return array<Section>
     */
    public static function components(): array
    {
        return [
            Section::make('Konten halaman')
                ->columns(['md' => 3])
                ->schema([
                    TextInput::make('page_title')
                        ->label('Judul hero')
                        ->maxLength(160)
                        ->required(),
                    TextInput::make('form_kicker')->label('Kicker form')->maxLength(80),
                    TextInput::make('form_title')->label('Judul form')->maxLength(160),
                    TextInput::make('intro_kicker')->label('Kicker pengantar')->maxLength(80),
                    TextInput::make('intro_title')->label('Judul pengantar')->maxLength(200)->columnSpan(2),
                    Textarea::make('intro_lead')->label('Paragraf pengantar')->rows(2)->columnSpanFull(),
                    TextInput::make('intro_mini_payment_label')->label('Label pembayaran')->maxLength(80),
                    TextInput::make('intro_mini_payment_value')->label('Info pembayaran')->maxLength(160)->columnSpan(2),
                    TextInput::make('intro_mini_confirm_label')->label('Label konfirmasi')->maxLength(80),
                    TextInput::make('intro_mini_confirm_value')->label('Info konfirmasi')->maxLength(160)->columnSpan(2),
                    TextInput::make('payment_section_kicker')->label('Kicker rekening')->maxLength(80),
                    TextInput::make('payment_section_title')->label('Judul rekening')->maxLength(160)->columnSpan(2),
                ]),
            Section::make('Kategori & metode pembayaran')
                ->schema([
                    Repeater::make('categories')
                        ->label('Kategori donasi')
                        ->compact()
                        ->collapsible()
                        ->itemLabel(function (?array $state): ?string {
                            if (! is_array($state)) {
                                return null;
                            }

                            $key = (string) ($state['key'] ?? '');
                            $title = trim((string) ($state['title'] ?? ''));

                            return $title !== '' ? $title : match ($key) {
                                Donation::CATEGORY_INFAQ => 'Infaq',
                                Donation::CATEGORY_CONSTRUCTION => 'Pembangunan',
                                Donation::CATEGORY_ORPHANS => 'Sedekah yatim',
                                default => $key !== '' ? $key : null,
                            };
                        })
                        ->schema([
                            Select::make('key')
                                ->label('Kategori')
                                ->options([
                                    Donation::CATEGORY_INFAQ => 'Infaq',
                                    Donation::CATEGORY_CONSTRUCTION => 'Pembangunan',
                                    Donation::CATEGORY_ORPHANS => 'Sedekah yatim',
                                ])
                                ->required()
                                ->native(false)
                                ->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                            TextInput::make('title')->label('Judul')->required()->maxLength(120),
                            MoneyTextInput::configure(
                                TextInput::make('goal_amount')
                                    ->label('Target')
                                    ->required(),
                                allowZero: false,
                            ),
                        ])
                        ->columns(3)
                        ->minItems(1)
                        ->defaultItems(3)
                        ->columnSpanFull(),
                    Repeater::make('payment_methods')
                        ->label('Metode pembayaran')
                        ->compact()
                        ->collapsible()
                        ->itemLabel(function (?array $state): ?string {
                            if (! is_array($state)) {
                                return null;
                            }

                            $label = trim((string) ($state['label'] ?? ''));

                            return $label !== '' ? $label : (trim((string) ($state['key'] ?? '')) ?: null);
                        })
                        ->schema([
                            TextInput::make('key')
                                ->label('Kode')
                                ->helperText('Contoh: bsi, bca, qris')
                                ->required()
                                ->maxLength(40)
                                ->alphaDash(),
                            TextInput::make('label')
                                ->label('Label tampilan')
                                ->required()
                                ->maxLength(200),
                            TextInput::make('account')
                                ->label('Keterangan / atas nama')
                                ->maxLength(255)
                                ->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->minItems(1)
                        ->addActionLabel('Tambah metode')
                        ->reorderableWithButtons()
                        ->columnSpanFull(),
                ]),
        ];
    }
}

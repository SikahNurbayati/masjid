<?php

namespace App\Filament\Clusters\Keuangan\Resources\Expenses\Schemas;

use App\Filament\Forms\MoneyTextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul / keterangan')
                    ->required()
                    ->maxLength(255),

                MoneyTextInput::configure(
                    TextInput::make('amount')
                        ->label('Jumlah (Rp)')
                        ->required()
                        ->helperText('Format ribuan memakai titik, misalnya 250.000.'),
                    allowZero: true,
                ),

                DatePicker::make('expense_date')
                    ->label('Tanggal pengeluaran')
                    ->native(false)
                    ->default(now())
                    ->required(),

                Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}

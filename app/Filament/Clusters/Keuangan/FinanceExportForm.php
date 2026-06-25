<?php

namespace App\Filament\Clusters\Keuangan;

use App\Support\FinanceMonthlyExport;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Section;

final class FinanceExportForm
{
    /**
     * @return array<Section>
     */
    public static function components(): array
    {
        return [
            Section::make('Export rekap')
                ->description('Unduh Excel berisi ringkasan pemasukan & pengeluaran per bulan, total periode, saldo kumulatif, serta detail transaksi — dengan pemisah bagian dan header tabel yang jelas.')
                ->schema(self::fields())
                ->collapsible(),
        ];
    }

    /**
     * @return array<int, Select>
     */
    public static function fields(): array
    {
        return [
            Select::make('period')
                ->label('Rentang waktu')
                ->options(FinanceMonthlyExport::periodOptions())
                ->default(FinanceMonthlyExport::PERIOD_LAST_1)
                ->native(false)
                ->live()
                ->required(),
            Select::make('month_from')
                ->label('Bulan mulai')
                ->options(fn (): array => FinanceMonthlyExport::monthSelectOptions())
                ->native(false)
                ->searchable()
                ->visible(fn (Get $get): bool => $get('period') === FinanceMonthlyExport::PERIOD_CUSTOM)
                ->required(fn (Get $get): bool => $get('period') === FinanceMonthlyExport::PERIOD_CUSTOM),
            Select::make('month_to')
                ->label('Bulan akhir')
                ->options(fn (): array => FinanceMonthlyExport::monthSelectOptions())
                ->native(false)
                ->searchable()
                ->visible(fn (Get $get): bool => $get('period') === FinanceMonthlyExport::PERIOD_CUSTOM)
                ->required(fn (Get $get): bool => $get('period') === FinanceMonthlyExport::PERIOD_CUSTOM),
        ];
    }
}

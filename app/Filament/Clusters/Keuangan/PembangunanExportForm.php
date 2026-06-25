<?php

namespace App\Filament\Clusters\Keuangan;

use App\Support\FinanceMonthlyExport;
use App\Support\FinanceScope;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;

final class PembangunanExportForm
{
    /**
     * @return array<Section>
     */
    public static function components(): array
    {
        return [
            Section::make('Export rekap pembangunan')
                ->description('Unduh Excel berisi ringkasan donasi pembangunan dan pengeluaran proyek — dengan pemisah bagian dan header tabel yang jelas.')
                ->schema(self::fields())
                ->collapsible(),
        ];
    }

    /**
     * @return array<int, Select>
     */
    public static function fields(): array
    {
        $scope = FinanceScope::construction();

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
                ->options(fn (): array => FinanceMonthlyExport::monthSelectOptions($scope))
                ->native(false)
                ->searchable()
                ->visible(fn (Get $get): bool => $get('period') === FinanceMonthlyExport::PERIOD_CUSTOM)
                ->required(fn (Get $get): bool => $get('period') === FinanceMonthlyExport::PERIOD_CUSTOM),
            Select::make('month_to')
                ->label('Bulan akhir')
                ->options(fn (): array => FinanceMonthlyExport::monthSelectOptions($scope))
                ->native(false)
                ->searchable()
                ->visible(fn (Get $get): bool => $get('period') === FinanceMonthlyExport::PERIOD_CUSTOM)
                ->required(fn (Get $get): bool => $get('period') === FinanceMonthlyExport::PERIOD_CUSTOM),
        ];
    }
}

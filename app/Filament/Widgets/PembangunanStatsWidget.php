<?php

namespace App\Filament\Widgets;

use App\Support\FinanceScope;
use App\Support\FinanceSummary;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class PembangunanStatsWidget extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Ringkasan pembangunan';

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $scope = FinanceScope::construction();
        $income = FinanceSummary::totalIncome($scope);
        $expense = FinanceSummary::totalExpenses($scope);
        $balance = FinanceSummary::balance($scope);

        return [
            Stat::make('Donasi pembangunan', Number::currency($income, 'IDR', 'id'))
                ->description('Hanya kategori pembangunan')
                ->icon(Heroicon::OutlinedArrowTrendingUp),
            Stat::make('Pengeluaran proyek', Number::currency($expense, 'IDR', 'id'))
                ->description('Pengeluaran khusus pembangunan')
                ->icon(Heroicon::OutlinedArrowTrendingDown),
            Stat::make('Sisa dana pembangunan', Number::currency($balance, 'IDR', 'id'))
                ->description('Donasi dikurangi pengeluaran proyek')
                ->color($balance >= 0 ? 'success' : 'danger')
                ->icon(Heroicon::OutlinedBuildingOffice2),
        ];
    }
}

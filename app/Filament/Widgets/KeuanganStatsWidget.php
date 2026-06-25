<?php

namespace App\Filament\Widgets;

use App\Support\FinanceScope;
use App\Support\FinanceSummary;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class KeuanganStatsWidget extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Ringkasan';

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $scope = FinanceScope::all();
        $income = FinanceSummary::totalIncome($scope);
        $expense = FinanceSummary::totalExpenses($scope);
        $balance = FinanceSummary::balance($scope);

        return [
            Stat::make('Total pemasukan', Number::currency($income, 'IDR', 'id'))
                ->description('Semua kategori donasi')
                ->icon(Heroicon::OutlinedArrowTrendingUp),
            Stat::make('Total pengeluaran', Number::currency($expense, 'IDR', 'id'))
                ->description('Operasional dan pembangunan')
                ->icon(Heroicon::OutlinedArrowTrendingDown),
            Stat::make('Sisa (saldo)', Number::currency($balance, 'IDR', 'id'))
                ->description('Pemasukan dikurangi pengeluaran')
                ->color($balance >= 0 ? 'success' : 'danger')
                ->icon(Heroicon::OutlinedBanknotes),
        ];
    }
}

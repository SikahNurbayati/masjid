<?php

namespace App\Filament\Widgets;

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
        $income = FinanceSummary::totalIncome();
        $expense = FinanceSummary::totalExpenses();
        $balance = FinanceSummary::balance();

        return [
            Stat::make('Total pemasukan', Number::currency($income, 'IDR', 'id'))
                ->description('Semua kategori (infaq, yatim, pembangunan)')
                ->icon(Heroicon::OutlinedArrowTrendingUp),
            Stat::make('Total pengeluaran', Number::currency($expense, 'IDR', 'id'))
                ->description('Akumulasi pengeluaran tercatat')
                ->icon(Heroicon::OutlinedArrowTrendingDown),
            Stat::make('Sisa (saldo)', Number::currency($balance, 'IDR', 'id'))
                ->description('Pemasukan dikurangi pengeluaran')
                ->color($balance >= 0 ? 'success' : 'danger')
                ->icon(Heroicon::OutlinedBanknotes),
        ];
    }
}

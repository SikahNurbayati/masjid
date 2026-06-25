<?php

namespace App\Support;

use App\Models\Donation;
use App\Models\Expense;
use Illuminate\Support\Carbon;

final class FinanceSummary
{
    public static function totalIncome(?FinanceScope $scope = null): float
    {
        $scope ??= FinanceScope::masjid();

        return (float) $scope->donationsQuery()->sum('amount');
    }

    public static function totalExpenses(?FinanceScope $scope = null): float
    {
        $scope ??= FinanceScope::masjid();

        return (float) $scope->expensesQuery()->sum('amount');
    }

    public static function balance(?FinanceScope $scope = null): float
    {
        return round(self::totalIncome($scope) - self::totalExpenses($scope), 2);
    }

    /**
     * @return array<string, float> keyed by Donation::category keys
     */
    public static function incomeByCategory(?FinanceScope $scope = null): array
    {
        $scope ??= FinanceScope::masjid();

        $totals = $scope->donationsQuery()
            ->selectRaw('category, COALESCE(SUM(amount), 0) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $categories = match (true) {
            $scope->isConstruction() => [Donation::CATEGORY_CONSTRUCTION],
            $scope->isAll() => Donation::categories(),
            default => array_values(array_filter(
                Donation::categories(),
                static fn (string $key): bool => $key !== Donation::CATEGORY_CONSTRUCTION,
            )),
        };

        $out = [];
        foreach ($categories as $key) {
            $out[$key] = (float) ($totals[$key] ?? 0);
        }

        return $out;
    }

    /**
     * @return array<int, array{month: string, income: float, expense: float}>
     */
    public static function lastMonthsTotals(int $months = 6, ?FinanceScope $scope = null): array
    {
        $scope ??= FinanceScope::masjid();
        $months = max(1, $months);
        $out = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $monthStart = Carbon::now()->startOfMonth()->subMonths($i);
            $monthEnd = $monthStart->copy()->endOfMonth();

            $income = (float) $scope->donationsQuery()
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('amount');

            $expense = (float) $scope->expensesQuery()
                ->whereBetween('expense_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
                ->sum('amount');

            $out[] = [
                'month' => $monthStart->format('m/y'),
                'income' => $income,
                'expense' => $expense,
            ];
        }

        return $out;
    }
}

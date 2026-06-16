<?php

namespace App\Support;

use App\Models\Donation;
use App\Models\Expense;
use Illuminate\Support\Carbon;

final class FinanceSummary
{
    public static function totalIncome(): float
    {
        return (float) Donation::query()->sum('amount');
    }

    public static function totalExpenses(): float
    {
        return (float) Expense::query()->sum('amount');
    }

    public static function balance(): float
    {
        return round(self::totalIncome() - self::totalExpenses(), 2);
    }

    /**
     * @return array<string, float> keyed by Donation::category keys
     */
    public static function incomeByCategory(): array
    {
        $totals = Donation::query()
            ->selectRaw('category, COALESCE(SUM(amount), 0) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $out = [];
        foreach (Donation::categories() as $key) {
            $out[$key] = (float) ($totals[$key] ?? 0);
        }

        return $out;
    }

    /**
     * @return array<int, array{month: string, income: float, expense: float}>
     */
    public static function lastMonthsTotals(int $months = 6): array
    {
        $months = max(1, $months);
        $out = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $monthStart = Carbon::now()->startOfMonth()->subMonths($i);
            $monthEnd = $monthStart->copy()->endOfMonth();

            $income = (float) Donation::query()
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('amount');

            $expense = (float) Expense::query()
                ->whereBetween('expense_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
                ->sum('amount');

            $out[] = [
                // Ringkas untuk sumbu chart (hindari teks panjang di sumbu X)
                'month' => $monthStart->format('m/y'),
                'income' => $income,
                'expense' => $expense,
            ];
        }

        return $out;
    }
}

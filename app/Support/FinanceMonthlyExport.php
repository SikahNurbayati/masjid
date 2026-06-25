<?php

namespace App\Support;

use App\Models\Donation;
use App\Models\Expense;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class FinanceMonthlyExport
{
    public const PERIOD_LAST_1 = '1';

    public const PERIOD_LAST_2 = '2';

    public const PERIOD_LAST_6 = '6';

    public const PERIOD_ALL = 'all';

    public const PERIOD_CUSTOM = 'custom';

    /**
     * @return array<string, string>
     */
    public static function periodOptions(): array
    {
        return [
            self::PERIOD_LAST_1 => '1 bulan terakhir',
            self::PERIOD_LAST_2 => '2 bulan terakhir',
            self::PERIOD_LAST_6 => '6 bulan terakhir',
            self::PERIOD_ALL => 'Semua bulan (sejak ada data)',
            self::PERIOD_CUSTOM => 'Rentang bulan pilihan',
        ];
    }

    /**
     * @return array{start: Carbon, end: Carbon, label: string}
     */
    public static function resolvePeriod(string $period, ?string $monthFrom = null, ?string $monthTo = null, ?FinanceScope $scope = null): array
    {
        $scope ??= FinanceScope::masjid();
        $end = Carbon::now()->endOfMonth();

        return match ($period) {
            self::PERIOD_LAST_1 => self::lastMonthsPeriod(1, $end),
            self::PERIOD_LAST_2 => self::lastMonthsPeriod(2, $end),
            self::PERIOD_LAST_6 => self::lastMonthsPeriod(6, $end),
            self::PERIOD_ALL => self::allDataPeriod($end, $scope),
            self::PERIOD_CUSTOM => self::customPeriod($monthFrom, $monthTo, $end),
            default => self::lastMonthsPeriod(1, $end),
        };
    }

    /**
     * @return list<array{
     *     key: string,
     *     label: string,
     *     income: float,
     *     expense: float,
     *     net: float,
     *     cumulative_balance: float
     * }>
     */
    public static function monthlySummaryRows(Carbon $rangeStart, Carbon $rangeEnd, ?FinanceScope $scope = null): array
    {
        $scope ??= FinanceScope::masjid();
        $months = self::monthsBetween($rangeStart, $rangeEnd);
        $rows = [];

        foreach ($months as $monthStart) {
            $monthEnd = $monthStart->copy()->endOfMonth();
            $income = self::sumIncomeBetween($monthStart, $monthEnd, $scope);
            $expense = self::sumExpenseBetween($monthStart, $monthEnd, $scope);
            $cumulativeEnd = $monthEnd->copy()->endOfDay();

            $rows[] = [
                'key' => $monthStart->format('Y-m'),
                'label' => $monthStart->translatedFormat('F Y'),
                'income' => $income,
                'expense' => $expense,
                'net' => round($income - $expense, 2),
                'cumulative_balance' => self::balanceThrough($cumulativeEnd, $scope),
            ];
        }

        return $rows;
    }

    /**
     * @return Collection<int, Donation>
     */
    public static function donationsInRange(Carbon $rangeStart, Carbon $rangeEnd, ?FinanceScope $scope = null): Collection
    {
        $scope ??= FinanceScope::masjid();

        return $scope->donationsQuery()
            ->whereBetween('created_at', [$rangeStart->copy()->startOfDay(), $rangeEnd->copy()->endOfDay()])
            ->orderBy('created_at')
            ->get();
    }

    /**
     * @return Collection<int, Expense>
     */
    public static function expensesInRange(Carbon $rangeStart, Carbon $rangeEnd, ?FinanceScope $scope = null): Collection
    {
        $scope ??= FinanceScope::masjid();

        return $scope->expensesQuery()
            ->whereBetween('expense_date', [$rangeStart->toDateString(), $rangeEnd->toDateString()])
            ->orderBy('expense_date')
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  list<array{key: string, label: string, income: float, expense: float, net: float, cumulative_balance: float}>  $summaryRows
     */
    public static function toCsv(
        string $periodLabel,
        array $summaryRows,
        Collection $donations,
        Collection $expenses,
        ?FinanceScope $scope = null,
    ): string {
        $scope ??= FinanceScope::masjid();
        $lines = [];

        $lines[] = self::sectionTitle($scope->exportTitle());
        $lines = array_merge($lines, self::metadataField('Periode', $periodLabel));
        $lines = array_merge($lines, self::metadataField('Diekspor pada', now()->translatedFormat('d F Y H:i').' WIB'));
        $lines[] = self::blankRow();

        $donationsByMonth = $donations->groupBy(
            static fn (Donation $donation): string => $donation->created_at?->format('Y-m') ?? '',
        );
        $expensesByMonth = $expenses->groupBy(
            static fn (Expense $expense): string => $expense->expense_date?->format('Y-m') ?? '',
        );

        $lines = array_merge($lines, self::monthlySummarySection($summaryRows, $donationsByMonth, $expensesByMonth));
        $lines[] = self::blankRow();
        $lines = array_merge($lines, self::incomeByCategorySection($donations, $scope));
        $lines[] = self::blankRow();
        $lines = array_merge($lines, self::donationDetailSection($donations));
        $lines[] = self::blankRow();
        $lines = array_merge($lines, self::expenseDetailSection($expenses));

        return "\xEF\xBB\xBF".implode("\n", $lines);
    }

    /**
     * @param  list<array{key: string, label: string, income: float, expense: float, net: float, cumulative_balance: float}>  $summaryRows
     * @param  Collection<string, Collection<int, Donation>>  $donationsByMonth
     * @param  Collection<string, Collection<int, Expense>>  $expensesByMonth
     * @return list<string>
     */
    private static function monthlySummarySection(
        array $summaryRows,
        Collection $donationsByMonth,
        Collection $expensesByMonth,
    ): array {
        $lines = [];
        $lines[] = self::sectionTitle('RINGKASAN PER BULAN');
        $lines[] = self::csvRow([
            'No',
            'Bulan',
            'Transaksi masuk',
            'Transaksi keluar',
            'Pemasukan (Rp)',
            'Pengeluaran (Rp)',
            'Saldo bulan (Rp)',
            'Saldo kumulatif (Rp)',
        ]);

        $totalIncome = 0.0;
        $totalExpense = 0.0;
        $totalDonationCount = 0;
        $totalExpenseCount = 0;

        foreach ($summaryRows as $index => $row) {
            $donationCount = $donationsByMonth->get($row['key'], collect())->count();
            $expenseCount = $expensesByMonth->get($row['key'], collect())->count();

            $totalIncome += $row['income'];
            $totalExpense += $row['expense'];
            $totalDonationCount += $donationCount;
            $totalExpenseCount += $expenseCount;

            $lines[] = self::csvRow([
                (string) ($index + 1),
                $row['label'],
                (string) $donationCount,
                (string) $expenseCount,
                self::formatAmount($row['income']),
                self::formatAmount($row['expense']),
                self::formatAmount($row['net']),
                self::formatAmount($row['cumulative_balance']),
            ]);
        }

        if ($summaryRows === []) {
            $lines[] = self::csvRow(['—', 'Tidak ada data pada periode ini', '', '', '', '', '', '']);
        } else {
            $lastCumulative = end($summaryRows)['cumulative_balance'];

            $lines[] = self::csvRow([
                '',
                'TOTAL PERIODE',
                (string) $totalDonationCount,
                (string) $totalExpenseCount,
                self::formatAmount($totalIncome),
                self::formatAmount($totalExpense),
                self::formatAmount(round($totalIncome - $totalExpense, 2)),
                self::formatAmount($lastCumulative),
            ]);
        }

        return $lines;
    }

    /**
     * @param  Collection<int, Donation>  $donations
     * @return list<string>
     */
    private static function incomeByCategorySection(Collection $donations, FinanceScope $scope): array
    {
        $lines = [];
        $lines[] = self::sectionTitle('PEMASUKAN PER KATEGORI');
        $lines[] = self::csvRow(['Kategori', 'Jumlah transaksi', 'Total (Rp)']);

        $categoryOptions = self::categoryOptionsForScope($scope);
        $grouped = $donations->groupBy('category');
        $grandTotal = 0.0;

        foreach ($categoryOptions as $key => $label) {
            /** @var Collection<int, Donation> $items */
            $items = $grouped->get($key, collect());
            $total = (float) $items->sum('amount');
            $grandTotal += $total;

            $lines[] = self::csvRow([
                $label,
                (string) $items->count(),
                self::formatAmount($total),
            ]);
        }

        $lines[] = self::csvRow([
            'TOTAL',
            (string) $donations->count(),
            self::formatAmount($grandTotal),
        ]);

        return $lines;
    }

    /**
     * @param  Collection<int, Donation>  $donations
     * @return list<string>
     */
    private static function donationDetailSection(Collection $donations): array
    {
        $lines = [];
        $lines[] = self::sectionTitle('DETAIL PEMASUKAN');
        $lines[] = self::csvRow([
            'No',
            'Tanggal',
            'Nama',
            'Kategori',
            'Jumlah (Rp)',
            'Sumber',
            'Metode bayar',
            'Telepon',
        ]);

        if ($donations->isEmpty()) {
            $lines[] = self::csvRow(['—', 'Tidak ada pemasukan pada periode ini', '', '', '', '', '', '']);
        } else {
            $total = 0.0;

            foreach ($donations->values() as $index => $donation) {
                $amount = (float) $donation->amount;
                $total += $amount;

                $lines[] = self::csvRow([
                    (string) ($index + 1),
                    $donation->created_at?->translatedFormat('d F Y H:i') ?? '',
                    $donation->full_name,
                    Donation::categoryOptions()[$donation->category] ?? $donation->category,
                    self::formatAmount($amount),
                    Donation::sourceOptions()[$donation->source] ?? $donation->source,
                    Donation::paymentMethodOptions()[$donation->payment_method] ?? $donation->payment_method,
                    $donation->phone,
                ]);
            }

            $lines[] = self::csvRow([
                '',
                'SUBTOTAL',
                '',
                '',
                self::formatAmount($total),
                '',
                '',
                '',
            ]);
        }

        return $lines;
    }

    /**
     * @param  Collection<int, Expense>  $expenses
     * @return list<string>
     */
    private static function expenseDetailSection(Collection $expenses): array
    {
        $lines = [];
        $lines[] = self::sectionTitle('DETAIL PENGELUARAN');
        $lines[] = self::csvRow(['No', 'Tanggal', 'Judul', 'Jumlah (Rp)', 'Catatan']);

        if ($expenses->isEmpty()) {
            $lines[] = self::csvRow(['—', 'Tidak ada pengeluaran pada periode ini', '', '', '']);
        } else {
            $total = 0.0;

            foreach ($expenses->values() as $index => $expense) {
                $amount = (float) $expense->amount;
                $total += $amount;

                $lines[] = self::csvRow([
                    (string) ($index + 1),
                    $expense->expense_date?->translatedFormat('d F Y') ?? '',
                    $expense->title,
                    self::formatAmount($amount),
                    $expense->notes ?? '',
                ]);
            }

            $lines[] = self::csvRow([
                '',
                'SUBTOTAL',
                '',
                self::formatAmount($total),
                '',
            ]);
        }

        return $lines;
    }

    private static function sectionTitle(string $title): string
    {
        return self::csvRow([$title]);
    }

    /**
     * @return list<string>
     */
    private static function metadataField(string $label, string $value): array
    {
        return [
            self::csvRow([$label]),
            self::csvRow([$value]),
        ];
    }

    private static function blankRow(): string
    {
        return '';
    }

    /**
     * @return array<string, string> Y-m => "Januari 2026"
     */
    public static function monthSelectOptions(?FinanceScope $scope = null): array
    {
        $scope ??= FinanceScope::masjid();
        $start = self::earliestMonthStart($scope);
        $end = Carbon::now()->startOfMonth();
        $options = [];

        for ($cursor = $start->copy(); $cursor->lte($end); $cursor->addMonth()) {
            $key = $cursor->format('Y-m');
            $options[$key] = $cursor->translatedFormat('F Y');
        }

        return $options;
    }

    public static function filenameForPeriod(Carbon $start, Carbon $end, ?FinanceScope $scope = null): string
    {
        $scope ??= FinanceScope::masjid();

        return sprintf(
            '%s-%s_%s.xlsx',
            $scope->exportFilenamePrefix(),
            $start->format('Y-m'),
            $end->format('Y-m'),
        );
    }

    /**
     * @param  array<string, mixed>  $state
     */
    public static function streamDownloadFromFormState(array $state, ?FinanceScope $scope = null): StreamedResponse
    {
        $scope ??= FinanceScope::masjid();
        $period = (string) ($state['period'] ?? self::PERIOD_LAST_1);

        $resolved = self::resolvePeriod(
            $period,
            isset($state['month_from']) ? (string) $state['month_from'] : null,
            isset($state['month_to']) ? (string) $state['month_to'] : null,
            scope: $scope,
        );

        $summaryRows = self::monthlySummaryRows($resolved['start'], $resolved['end'], $scope);
        $donations = self::donationsInRange($resolved['start'], $resolved['end'], $scope);
        $expenses = self::expensesInRange($resolved['start'], $resolved['end'], $scope);

        $spreadsheet = FinanceMonthlySpreadsheetExport::build(
            $resolved['label'],
            $summaryRows,
            $donations,
            $expenses,
            $scope,
        );

        $filename = self::filenameForPeriod($resolved['start'], $resolved['end'], $scope);

        return response()->streamDownload(
            static function () use ($spreadsheet): void {
                (new Xlsx($spreadsheet))->save('php://output');
            },
            $filename,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultFormState(): array
    {
        $months = self::monthSelectOptions();
        $latest = array_key_last($months) ?: now()->format('Y-m');

        return [
            'period' => self::PERIOD_LAST_1,
            'month_from' => $latest,
            'month_to' => $latest,
        ];
    }

    /**
     * @return array{start: Carbon, end: Carbon, label: string}
     */
    private static function lastMonthsPeriod(int $months, Carbon $end): array
    {
        $months = max(1, $months);
        $start = Carbon::now()->startOfMonth()->subMonths($months - 1);

        return [
            'start' => $start,
            'end' => $end,
            'label' => $months === 1
                ? $start->translatedFormat('F Y')
                : $start->translatedFormat('F Y').' – '.$end->translatedFormat('F Y')." ({$months} bulan)",
        ];
    }

    /**
     * @return array{start: Carbon, end: Carbon, label: string}
     */
    private static function allDataPeriod(Carbon $end, FinanceScope $scope): array
    {
        $start = self::earliestMonthStart($scope);

        return [
            'start' => $start,
            'end' => $end,
            'label' => 'Semua data ('.$start->translatedFormat('F Y').' – '.$end->translatedFormat('F Y').')',
        ];
    }

    /**
     * @return array{start: Carbon, end: Carbon, label: string}
     */
    private static function customPeriod(?string $monthFrom, ?string $monthTo, Carbon $defaultEnd): array
    {
        if (
            ! is_string($monthFrom) || ! preg_match('/^\d{4}-\d{2}$/', $monthFrom)
            || ! is_string($monthTo) || ! preg_match('/^\d{4}-\d{2}$/', $monthTo)
        ) {
            return self::lastMonthsPeriod(1, $defaultEnd);
        }

        $fromKey = $monthFrom;
        $toKey = $monthTo;

        if ($fromKey > $toKey) {
            [$fromKey, $toKey] = [$toKey, $fromKey];
        }

        $start = Carbon::createFromFormat('Y-m', $fromKey)->startOfMonth();
        $end = Carbon::createFromFormat('Y-m', $toKey)->endOfMonth();

        return [
            'start' => $start,
            'end' => $end,
            'label' => $start->translatedFormat('F Y').' – '.$end->translatedFormat('F Y'),
        ];
    }

    private static function earliestMonthStart(?FinanceScope $scope = null): Carbon
    {
        $scope ??= FinanceScope::masjid();

        $donationAt = $scope->donationsQuery()->min('created_at');
        $expenseAt = $scope->expensesQuery()->min('expense_date');

        $candidates = array_filter([
            $donationAt ? Carbon::parse($donationAt)->startOfMonth() : null,
            $expenseAt ? Carbon::parse($expenseAt)->startOfMonth() : null,
        ]);

        if ($candidates === []) {
            return Carbon::now()->startOfMonth();
        }

        return collect($candidates)->sort()->first();
    }

    /**
     * @return list<Carbon>
     */
    private static function monthsBetween(Carbon $rangeStart, Carbon $rangeEnd): array
    {
        $months = [];
        $cursor = $rangeStart->copy()->startOfMonth();
        $endMonth = $rangeEnd->copy()->startOfMonth();

        while ($cursor->lte($endMonth)) {
            $months[] = $cursor->copy();
            $cursor->addMonth();
        }

        return $months;
    }

    private static function sumIncomeBetween(Carbon $start, Carbon $end, FinanceScope $scope): float
    {
        return (float) $scope->donationsQuery()
            ->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->sum('amount');
    }

    private static function sumExpenseBetween(Carbon $start, Carbon $end, FinanceScope $scope): float
    {
        return (float) $scope->expensesQuery()
            ->whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])
            ->sum('amount');
    }

    private static function balanceThrough(Carbon $through, FinanceScope $scope): float
    {
        $income = (float) $scope->donationsQuery()
            ->where('created_at', '<=', $through)
            ->sum('amount');

        $expense = (float) $scope->expensesQuery()
            ->whereDate('expense_date', '<=', $through->toDateString())
            ->sum('amount');

        return round($income - $expense, 2);
    }

    /**
     * @return array<string, string>
     */
    public static function categoryOptionsForScope(FinanceScope $scope): array
    {
        if ($scope->isConstruction()) {
            return [
                Donation::CATEGORY_CONSTRUCTION => Donation::categoryOptions()[Donation::CATEGORY_CONSTRUCTION],
            ];
        }

        if ($scope->isAll()) {
            return Donation::categoryOptions();
        }

        return array_filter(
            Donation::categoryOptions(),
            static fn (string $label, string $key): bool => $key !== Donation::CATEGORY_CONSTRUCTION,
            ARRAY_FILTER_USE_BOTH,
        );
    }

    private static function formatAmount(float $amount): string
    {
        return Rupiah::format($amount);
    }

    /**
     * @param  list<mixed>  $cells
     */
    private static function csvRow(array $cells): string
    {
        return implode(',', array_map(
            static fn (mixed $cell): string => '"'.str_replace('"', '""', (string) $cell).'"',
            $cells,
        ));
    }
}

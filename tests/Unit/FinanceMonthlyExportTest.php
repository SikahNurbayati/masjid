<?php

namespace Tests\Unit;

use App\Support\FinanceMonthlyExport;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class FinanceMonthlyExportTest extends TestCase
{
    public function test_period_options_include_one_two_and_all(): void
    {
        $options = FinanceMonthlyExport::periodOptions();

        $this->assertArrayHasKey(FinanceMonthlyExport::PERIOD_LAST_1, $options);
        $this->assertArrayHasKey(FinanceMonthlyExport::PERIOD_LAST_2, $options);
        $this->assertArrayHasKey(FinanceMonthlyExport::PERIOD_ALL, $options);
        $this->assertArrayHasKey(FinanceMonthlyExport::PERIOD_CUSTOM, $options);
    }

    public function test_resolve_last_two_months_period(): void
    {
        Carbon::setTestNow('2026-05-15 10:00:00');

        $period = FinanceMonthlyExport::resolvePeriod(FinanceMonthlyExport::PERIOD_LAST_2);

        $this->assertSame('2026-04-01 00:00:00', $period['start']->format('Y-m-d H:i:s'));
        $this->assertSame('2026-05-31 23:59:59', $period['end']->format('Y-m-d H:i:s'));
    }

    public function test_custom_period_swaps_inverted_months(): void
    {
        Carbon::setTestNow('2026-05-15 10:00:00');

        $period = FinanceMonthlyExport::resolvePeriod(
            FinanceMonthlyExport::PERIOD_CUSTOM,
            '2026-05',
            '2026-03',
        );

        $this->assertSame('2026-03-01 00:00:00', $period['start']->format('Y-m-d H:i:s'));
        $this->assertSame('2026-05-31 23:59:59', $period['end']->format('Y-m-d H:i:s'));
    }

    public function test_csv_contains_summary_sections(): void
    {
        Carbon::setTestNow('2026-05-15 10:00:00');

        $summaryRows = [
            [
                'key' => '2026-05',
                'label' => 'Mei 2026',
                'income' => 2_500_000,
                'expense' => 500_000,
                'net' => 2_000_000,
                'cumulative_balance' => 2_000_000,
            ],
        ];

        $csv = FinanceMonthlyExport::toCsv(
            'Mei 2026',
            $summaryRows,
            new Collection,
            new Collection,
        );

        $this->assertStringContainsString('RINGKASAN PER BULAN', $csv);
        $this->assertStringContainsString('Saldo kumulatif (Rp)', $csv);
        $this->assertStringContainsString('TOTAL PERIODE', $csv);
        $this->assertStringContainsString('PEMASUKAN PER KATEGORI', $csv);
        $this->assertStringContainsString('2.500.000', $csv);
        $this->assertStringContainsString('DETAIL PEMASUKAN', $csv);
        $this->assertStringContainsString('DETAIL PENGELUARAN', $csv);
    }
}

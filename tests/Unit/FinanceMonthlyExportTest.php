<?php

namespace Tests\Unit;

use App\Support\FinanceMonthlyExport;
use App\Support\FinanceMonthlySpreadsheetExport;
use App\Support\FinanceScope;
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

    public function test_spreadsheet_builder_creates_formatted_workbook(): void
    {
        Carbon::setTestNow('2026-05-15 10:00:00');

        $spreadsheet = FinanceMonthlySpreadsheetExport::build(
            'Mei 2026',
            [
                [
                    'key' => '2026-05',
                    'label' => 'Mei 2026',
                    'income' => 2_500_000,
                    'expense' => 500_000,
                    'net' => 2_000_000,
                    'cumulative_balance' => 2_000_000,
                ],
            ],
            new Collection,
            new Collection,
            FinanceScope::masjid(),
        );

        $sheet = $spreadsheet->getActiveSheet();
        $values = [];

        foreach ($sheet->getRowIterator() as $row) {
            $cell = $sheet->getCell('A'.$row->getRowIndex());
            $value = $cell->getValue();
            if (is_string($value) && $value !== '') {
                $values[] = $value;
            }
        }

        $this->assertSame('REKAP KEUANGAN MASJID', $values[0]);
        $this->assertContains('RINGKASAN PER BULAN', $values);
        $this->assertContains('PEMASUKAN PER KATEGORI', $values);
        $this->assertContains('DETAIL PEMASUKAN', $values);
        $this->assertContains('DETAIL PENGELUARAN', $values);
        $this->assertTrue($sheet->getStyle('A8')->getFont()->getBold());
        $this->assertSame('No', $sheet->getCell('A8')->getValue());
    }

    public function test_filename_uses_xlsx_extension(): void
    {
        Carbon::setTestNow('2026-05-15 10:00:00');

        $filename = FinanceMonthlyExport::filenameForPeriod(
            Carbon::create(2026, 5, 1),
            Carbon::create(2026, 5, 31),
            FinanceScope::construction(),
        );

        $this->assertStringEndsWith('.xlsx', $filename);
        $this->assertStringStartsWith('rekap-pembangunan-', $filename);
    }
}

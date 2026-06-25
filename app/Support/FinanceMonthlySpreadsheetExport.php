<?php

namespace App\Support;

use App\Models\Donation;
use App\Models\Expense;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

final class FinanceMonthlySpreadsheetExport
{
    private const COLOR_TITLE_BG = 'AC9454';

    private const COLOR_TITLE_TEXT = 'FFFFFF';

    private const COLOR_SECTION_BG = 'E8DFC8';

    private const COLOR_SECTION_TEXT = '2E2720';

    private const COLOR_HEADER_BG = 'F5F0E6';

    private const COLOR_HEADER_TEXT = '2E2720';

    private const COLOR_TOTAL_BG = 'FBF3E1';

    private const COLOR_BORDER = 'D1D5DB';

    private Worksheet $sheet;

    private int $row = 1;

    /**
     * @param  list<array{key: string, label: string, income: float, expense: float, net: float, cumulative_balance: float}>  $summaryRows
     */
    public static function build(
        string $periodLabel,
        array $summaryRows,
        Collection $donations,
        Collection $expenses,
        FinanceScope $scope,
    ): Spreadsheet {
        $builder = new self;
        $spreadsheet = new Spreadsheet;
        $builder->sheet = $spreadsheet->getActiveSheet();
        $builder->sheet->setTitle('Rekap');

        $builder->writeDocumentHeader($scope->exportTitle(), $periodLabel);
        $builder->writeBlankRow();

        $donationsByMonth = $donations->groupBy(
            static fn (Donation $donation): string => $donation->created_at?->format('Y-m') ?? '',
        );
        $expensesByMonth = $expenses->groupBy(
            static fn (Expense $expense): string => $expense->expense_date?->format('Y-m') ?? '',
        );

        $builder->writeMonthlySummarySection($summaryRows, $donationsByMonth, $expensesByMonth);
        $builder->writeBlankRow();
        $builder->writeIncomeByCategorySection($donations, $scope);
        $builder->writeBlankRow();
        $builder->writeDonationDetailSection($donations);
        $builder->writeBlankRow();
        $builder->writeExpenseDetailSection($expenses);

        $builder->sheet->setSelectedCell('A1');

        return $spreadsheet;
    }

    private function writeDocumentHeader(string $title, string $periodLabel): void
    {
        $this->writeTitleRow($title, 8);
        $this->writeMetadataLabel('Periode');
        $this->writeMetadataValue($periodLabel);
        $this->writeMetadataLabel('Diekspor pada');
        $this->writeMetadataValue(now()->translatedFormat('d F Y H:i').' WIB');
    }

    /**
     * @param  list<array{key: string, label: string, income: float, expense: float, net: float, cumulative_balance: float}>  $summaryRows
     * @param  Collection<string, Collection<int, Donation>>  $donationsByMonth
     * @param  Collection<string, Collection<int, Expense>>  $expensesByMonth
     */
    private function writeMonthlySummarySection(
        array $summaryRows,
        Collection $donationsByMonth,
        Collection $expensesByMonth,
    ): void {
        $headers = [
            'No',
            'Bulan',
            'Transaksi masuk',
            'Transaksi keluar',
            'Pemasukan (Rp)',
            'Pengeluaran (Rp)',
            'Saldo bulan (Rp)',
            'Saldo kumulatif (Rp)',
        ];
        $columnCount = count($headers);

        $this->writeSectionTitle('RINGKASAN PER BULAN', $columnCount);
        $headerRow = $this->row;
        $this->writeTableHeaderRow($headers);

        $totalIncome = 0.0;
        $totalExpense = 0.0;
        $totalDonationCount = 0;
        $totalExpenseCount = 0;
        $dataStartRow = $this->row;

        if ($summaryRows === []) {
            $this->writeDataRow(['—', 'Tidak ada data pada periode ini', '', '', '', '', '', '']);
        } else {
            foreach ($summaryRows as $index => $row) {
                $donationCount = $donationsByMonth->get($row['key'], collect())->count();
                $expenseCount = $expensesByMonth->get($row['key'], collect())->count();

                $totalIncome += $row['income'];
                $totalExpense += $row['expense'];
                $totalDonationCount += $donationCount;
                $totalExpenseCount += $expenseCount;

                $this->writeDataRow([
                    (string) ($index + 1),
                    $row['label'],
                    (string) $donationCount,
                    (string) $expenseCount,
                    Rupiah::format($row['income']),
                    Rupiah::format($row['expense']),
                    Rupiah::format($row['net']),
                    Rupiah::format($row['cumulative_balance']),
                ]);
            }

            $lastCumulative = end($summaryRows)['cumulative_balance'];
            $this->writeTotalRow([
                '',
                'TOTAL PERIODE',
                (string) $totalDonationCount,
                (string) $totalExpenseCount,
                Rupiah::format($totalIncome),
                Rupiah::format($totalExpense),
                Rupiah::format(round($totalIncome - $totalExpense, 2)),
                Rupiah::format($lastCumulative),
            ]);
        }

        $this->applyTableBorders($headerRow, $columnCount, max($dataStartRow, $this->row - 1));
        $this->autoSizeColumns($columnCount);
    }

    /**
     * @param  Collection<int, Donation>  $donations
     */
    private function writeIncomeByCategorySection(Collection $donations, FinanceScope $scope): void
    {
        $headers = ['Kategori', 'Jumlah transaksi', 'Total (Rp)'];
        $columnCount = count($headers);

        $this->writeSectionTitle('PEMASUKAN PER KATEGORI', $columnCount);
        $headerRow = $this->row;
        $this->writeTableHeaderRow($headers);

        $categoryOptions = FinanceMonthlyExport::categoryOptionsForScope($scope);

        $grouped = $donations->groupBy('category');
        $grandTotal = 0.0;
        $dataStartRow = $this->row;

        foreach ($categoryOptions as $key => $label) {
            /** @var Collection<int, Donation> $items */
            $items = $grouped->get($key, collect());
            $total = (float) $items->sum('amount');
            $grandTotal += $total;

            $this->writeDataRow([
                $label,
                (string) $items->count(),
                Rupiah::format($total),
            ]);
        }

        $this->writeTotalRow([
            'TOTAL',
            (string) $donations->count(),
            Rupiah::format($grandTotal),
        ]);

        $this->applyTableBorders($headerRow, $columnCount, $this->row - 1);
        $this->autoSizeColumns($columnCount);
    }

    /**
     * @param  Collection<int, Donation>  $donations
     */
    private function writeDonationDetailSection(Collection $donations): void
    {
        $headers = [
            'No',
            'Tanggal',
            'Nama',
            'Kategori',
            'Jumlah (Rp)',
            'Sumber',
            'Metode bayar',
            'Telepon',
        ];
        $columnCount = count($headers);

        $this->writeSectionTitle('DETAIL PEMASUKAN', $columnCount);
        $headerRow = $this->row;
        $this->writeTableHeaderRow($headers);

        if ($donations->isEmpty()) {
            $this->writeDataRow(['—', 'Tidak ada pemasukan pada periode ini', '', '', '', '', '', '']);
        } else {
            $total = 0.0;

            foreach ($donations->values() as $index => $donation) {
                $amount = (float) $donation->amount;
                $total += $amount;

                $this->writeDataRow([
                    (string) ($index + 1),
                    $donation->created_at?->translatedFormat('d F Y H:i') ?? '',
                    $donation->full_name,
                    Donation::categoryOptions()[$donation->category] ?? $donation->category,
                    Rupiah::format($amount),
                    Donation::sourceOptions()[$donation->source] ?? $donation->source,
                    Donation::paymentMethodOptions()[$donation->payment_method] ?? $donation->payment_method,
                    $donation->phone ?? '—',
                ]);
            }

            $this->writeTotalRow(['', 'SUBTOTAL', '', '', Rupiah::format($total), '', '', '']);
        }

        $this->applyTableBorders($headerRow, $columnCount, $this->row - 1);
        $this->autoSizeColumns($columnCount);
    }

    /**
     * @param  Collection<int, Expense>  $expenses
     */
    private function writeExpenseDetailSection(Collection $expenses): void
    {
        $headers = ['No', 'Tanggal', 'Judul', 'Jumlah (Rp)', 'Catatan'];
        $columnCount = count($headers);

        $this->writeSectionTitle('DETAIL PENGELUARAN', $columnCount);
        $headerRow = $this->row;
        $this->writeTableHeaderRow($headers);

        if ($expenses->isEmpty()) {
            $this->writeDataRow(['—', 'Tidak ada pengeluaran pada periode ini', '', '', '']);
        } else {
            $total = 0.0;

            foreach ($expenses->values() as $index => $expense) {
                $amount = (float) $expense->amount;
                $total += $amount;

                $this->writeDataRow([
                    (string) ($index + 1),
                    $expense->expense_date?->translatedFormat('d F Y') ?? '',
                    $expense->title,
                    Rupiah::format($amount),
                    $expense->notes ?? '',
                ]);
            }

            $this->writeTotalRow(['', 'SUBTOTAL', '', Rupiah::format($total), '']);
        }

        $this->applyTableBorders($headerRow, $columnCount, $this->row - 1);
        $this->autoSizeColumns($columnCount);
    }

    private function writeTitleRow(string $title, int $columnCount): void
    {
        $range = $this->columnRange(1, $columnCount, $this->row);
        $this->sheet->mergeCells($range);
        $this->sheet->setCellValue("A{$this->row}", $title);
        $this->styleRange($range, [
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => self::COLOR_TITLE_TEXT]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::COLOR_TITLE_BG]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $this->sheet->getRowDimension($this->row)->setRowHeight(28);
        $this->row++;
    }

    private function writeSectionTitle(string $title, int $columnCount): void
    {
        $range = $this->columnRange(1, $columnCount, $this->row);
        $this->sheet->mergeCells($range);
        $this->sheet->setCellValue("A{$this->row}", $title);
        $this->styleRange($range, [
            'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => self::COLOR_SECTION_TEXT]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::COLOR_SECTION_BG]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['outline' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => self::COLOR_TITLE_BG]]],
        ]);
        $this->sheet->getRowDimension($this->row)->setRowHeight(24);
        $this->row++;
    }

    /**
     * @param  list<string>  $headers
     */
    private function writeTableHeaderRow(array $headers): void
    {
        $column = 'A';
        foreach ($headers as $header) {
            $this->sheet->setCellValue($column.$this->row, $header);
            $column++;
        }

        $range = $this->columnRange(1, count($headers), $this->row);
        $this->styleRange($range, [
            'font' => ['bold' => true, 'color' => ['rgb' => self::COLOR_HEADER_TEXT]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::COLOR_HEADER_BG]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::COLOR_BORDER]]],
        ]);
        $this->sheet->getRowDimension($this->row)->setRowHeight(22);
        $this->row++;
    }

    /**
     * @param  list<string>  $values
     */
    private function writeDataRow(array $values): void
    {
        $column = 'A';
        foreach ($values as $value) {
            $this->sheet->setCellValue($column.$this->row, $value);
            $column++;
        }

        $range = $this->columnRange(1, count($values), $this->row);
        $this->styleRange($range, [
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $this->row++;
    }

    /**
     * @param  list<string>  $values
     */
    private function writeTotalRow(array $values): void
    {
        $column = 'A';
        foreach ($values as $value) {
            $this->sheet->setCellValue($column.$this->row, $value);
            $column++;
        }

        $range = $this->columnRange(1, count($values), $this->row);
        $this->styleRange($range, [
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::COLOR_TOTAL_BG]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $this->row++;
    }

    private function writeMetadataLabel(string $label): void
    {
        $this->sheet->setCellValue("A{$this->row}", $label);
        $this->styleRange("A{$this->row}", [
            'font' => ['bold' => true, 'color' => ['rgb' => self::COLOR_SECTION_TEXT]],
        ]);
        $this->row++;
    }

    private function writeMetadataValue(string $value): void
    {
        $this->sheet->setCellValue("A{$this->row}", $value);
        $this->styleRange("A{$this->row}", [
            'alignment' => ['indent' => 1],
        ]);
        $this->row++;
    }

    private function writeBlankRow(): void
    {
        $this->row++;
    }

    private function applyTableBorders(int $headerRow, int $columnCount, int $lastRow): void
    {
        if ($lastRow < $headerRow) {
            return;
        }

        $range = $this->columnRange(1, $columnCount, $headerRow, $lastRow);
        $this->styleRange($range, [
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::COLOR_BORDER]]],
        ]);
    }

    private function autoSizeColumns(int $columnCount): void
    {
        for ($index = 1; $index <= $columnCount; $index++) {
            $column = $this->columnLetter($index);
            $this->sheet->getColumnDimension($column)->setAutoSize(true);
        }
    }

    private function columnRange(int $startColumn, int $endColumn, int $startRow, ?int $endRow = null): string
    {
        $endRow ??= $startRow;

        return $this->columnLetter($startColumn).$startRow.':'.$this->columnLetter($endColumn).$endRow;
    }

    private function columnLetter(int $index): string
    {
        $letter = '';
        while ($index > 0) {
            $index--;
            $letter = chr(65 + ($index % 26)).$letter;
            $index = intdiv($index, 26);
        }

        return $letter;
    }

    /**
     * @param  array<string, mixed>  $style
     */
    private function styleRange(string $range, array $style): void
    {
        $this->sheet->getStyle($range)->applyFromArray($style);
    }
}

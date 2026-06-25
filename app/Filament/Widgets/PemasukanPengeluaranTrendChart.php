<?php

namespace App\Filament\Widgets;

use App\Support\FinanceScope;
use App\Support\FinanceSummary;
use Filament\Widgets\ChartWidget;

class PemasukanPengeluaranTrendChart extends ChartWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'Tren 6 bulan terakhir';

    protected ?string $description = 'Nilai dalam juta Rp (jt). Sumbu X: bulan/tahun (mm/yy).';

    /**
     * Tanpa maxHeight, canvas line chart memakai tinggi 100% induk dan bisa “memanjang”
     * tidak stabil; sejajar dengan chart donat di halaman ringkasan.
     */
    protected ?string $maxHeight = '280px';

    protected function getType(): string
    {
        return 'line';
    }

    /**
     * @return array<string, mixed>
     */
    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'maxTicksLimit' => 7,
                    ],
                ],
                'x' => [
                    'ticks' => [
                        'maxRotation' => 0,
                        'autoSkip' => true,
                    ],
                ],
            ],
            'interaction' => [
                'intersect' => false,
                'mode' => 'index',
            ],
        ];
    }

    protected function getData(): array
    {
        $rows = FinanceSummary::lastMonthsTotals(6, FinanceScope::all());
        $labels = array_column($rows, 'month');
        $toJt = static fn (float $v): float => round($v / 1_000_000, 2);
        $income = array_map(fn (array $r): float => $toJt((float) $r['income']), $rows);
        $expense = array_map(fn (array $r): float => $toJt((float) $r['expense']), $rows);

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Pemasukan (jt)',
                    'data' => $income,
                    'borderColor' => 'rgb(234, 179, 8)',
                    'backgroundColor' => 'rgba(234, 179, 8, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Pengeluaran (jt)',
                    'data' => $expense,
                    'borderColor' => 'rgb(239, 68, 68)',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.08)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
        ];
    }
}

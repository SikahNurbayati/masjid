<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use App\Support\FinanceScope;
use App\Support\FinanceSummary;
use Filament\Widgets\ChartWidget;

class PemasukanPerKategoriChart extends ChartWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'Pemasukan per kategori';

    protected ?string $description = 'Infaq, santunan yatim, dan pembangunan';

    protected ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $by = FinanceSummary::incomeByCategory(FinanceScope::all());
        $labels = [];
        $data = [];
        foreach (Donation::categoryOptions() as $key => $label) {
            $labels[] = $label;
            $data[] = round($by[$key] ?? 0, 2);
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => [
                        'rgb(234, 179, 8)',
                        'rgb(59, 130, 246)',
                    ],
                    'borderWidth' => 0,
                ],
            ],
        ];
    }
}

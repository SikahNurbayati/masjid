<?php

namespace App\Filament\Clusters\Keuangan\Pages;

use App\Filament\Clusters\Keuangan\KeuanganPage;
use App\Filament\Concerns\ChecksKeuanganUmumAccess;
use App\Models\Donation;
use App\Support\FinanceScope;
use App\Support\FinanceSummary;
use BackedEnum;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Number;

class SaldoKeuangan extends KeuanganPage
{
    use ChecksKeuanganUmumAccess;

    protected static ?string $title = 'Sisa & rekapitulasi';

    protected static ?string $navigationLabel = 'Sisa (saldo)';

    protected static ?int $navigationSort = 18;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    public float $totalIncome = 0;

    public float $totalExpense = 0;

    public float $balance = 0;

    /** @var array<string, float> */
    public array $incomeByCategory = [];

    public function mount(): void
    {
        $scope = FinanceScope::all();

        $this->totalIncome = FinanceSummary::totalIncome($scope);
        $this->totalExpense = FinanceSummary::totalExpenses($scope);
        $this->balance = FinanceSummary::balance($scope);
        $this->incomeByCategory = FinanceSummary::incomeByCategory($scope);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ringkasan saldo')
                    ->description('Ringkasan dihitung otomatis dari seluruh pemasukan dan pengeluaran yang tercatat.')
                    ->icon(Heroicon::OutlinedScale)
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 3])
                            ->schema([
                                Section::make('Total pemasukan')
                                    ->icon(Heroicon::OutlinedArrowTrendingUp)
                                    ->compact()
                                    ->schema([
                                        Text::make(fn (): string => Number::currency($this->totalIncome, 'IDR', 'id'))
                                            ->size(TextSize::Large)
                                            ->weight(FontWeight::Bold),
                                        Text::make('Semua kategori donasi termasuk pembangunan.')
                                            ->color('gray')
                                            ->size(TextSize::Small),
                                    ]),
                                Section::make('Total pengeluaran')
                                    ->icon(Heroicon::OutlinedArrowTrendingDown)
                                    ->compact()
                                    ->schema([
                                        Text::make(fn (): string => Number::currency($this->totalExpense, 'IDR', 'id'))
                                            ->size(TextSize::Large)
                                            ->weight(FontWeight::Bold),
                                        Text::make('Operasional masjid dan pembangunan.')
                                            ->color('gray')
                                            ->size(TextSize::Small),
                                    ]),
                                Section::make('Sisa (saldo)')
                                    ->icon(Heroicon::OutlinedBanknotes)
                                    ->compact()
                                    ->schema([
                                        Text::make(fn (): string => Number::currency($this->balance, 'IDR', 'id'))
                                            ->size(TextSize::Large)
                                            ->weight(FontWeight::Bold)
                                            ->color($this->balance >= 0 ? 'success' : 'danger'),
                                        Text::make('Pemasukan dikurangi pengeluaran.')
                                            ->color('gray')
                                            ->size(TextSize::Small),
                                    ]),
                            ]),
                    ]),

                Section::make('Pemasukan per kategori')
                    ->description('Pecahan nominal sesuai jenis donasi. Persentase dihitung dari total pemasukan.')
                    ->icon(Heroicon::OutlinedChartPie)
                    ->schema([
                        Grid::make(['default' => 1, 'lg' => 3])
                            ->schema($this->getCategoryBreakdownSchema()),
                    ]),

                Callout::make('Rincian transaksi')
                    ->description('Untuk melihat daftar lengkap setiap entri, buka menu Infaq, Santunan yatim, Pembangunan, atau Pengeluaran di atas.')
                    ->icon(Heroicon::OutlinedInformationCircle)
                    ->info(),
            ]);
    }

    /**
     * @return array<int, Section>
     */
    protected function getCategoryBreakdownSchema(): array
    {
        $rows = [];

        foreach (Donation::categoryOptions() as $key => $label) {
            $amount = (float) ($this->incomeByCategory[$key] ?? 0);
            $formatted = Number::currency($amount, 'IDR', 'id');

            $detail = 'Belum ada pemasukan tercatat untuk kategori ini.';
            if ($this->totalIncome > 0 && $amount > 0) {
                $pct = round(($amount / $this->totalIncome) * 100, 1);
                $detail = "{$pct}% dari total pemasukan.";
            } elseif ($amount > 0) {
                $detail = 'Bagian dari total pemasukan.';
            }

            $rows[] = Section::make($label)
                ->compact()
                ->schema([
                    Text::make($formatted)
                        ->size(TextSize::Large)
                        ->weight(FontWeight::Bold),
                    Text::make($detail)
                        ->color('gray')
                        ->size(TextSize::Small),
                ]);
        }

        return $rows;
    }
}

<?php

namespace App\Filament\Clusters\Keuangan\Pages;

use App\Filament\Clusters\Keuangan\FinanceExportForm;
use App\Filament\Clusters\Keuangan\KeuanganPage;
use App\Filament\Concerns\ChecksKeuanganUmumAccess;
use App\Filament\Widgets\KeuanganStatsWidget;
use App\Filament\Widgets\PemasukanPengeluaranTrendChart;
use App\Filament\Widgets\PemasukanPerKategoriChart;
use App\Support\FinanceMonthlyExport;
use App\Support\FinanceScope;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Widget;
use Filament\Widgets\WidgetConfiguration;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KeuanganRingkasan extends KeuanganPage
{
    use ChecksKeuanganUmumAccess;

    protected static string $routePath = 'ringkasan';

    protected static ?string $title = 'Ringkasan keuangan';

    protected static ?string $navigationLabel = 'Ringkasan';

    protected static ?int $navigationSort = 5;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBarSquare;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $exportData = [];

    /**
     * @return array<class-string<Widget> | WidgetConfiguration>
     */
    public function getWidgets(): array
    {
        return [
            KeuanganStatsWidget::class,
            PemasukanPerKategoriChart::class,
            PemasukanPengeluaranTrendChart::class,
        ];
    }

    /**
     * @return int | array<string, ?int>
     */
    public function getColumns(): int|array
    {
        return 2;
    }

    public function mount(): void
    {
        $this->exportForm->fill(FinanceMonthlyExport::defaultFormState());
    }

    public function exportForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('exportData')
            ->components(FinanceExportForm::components());
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('exportForm')])
                    ->id('finance-export-form')
                    ->livewireSubmitHandler('exportCsv')
                    ->footer([
                        Actions::make([
                            Action::make('export')
                                ->label('Unduh Excel')
                                ->icon(Heroicon::OutlinedArrowDownTray)
                                ->submit('export'),
                        ])
                            ->alignment(Alignment::Start)
                            ->key('finance-export-actions'),
                    ]),
                Grid::make($this->getColumns())
                    ->schema(fn (): array => $this->getWidgetsSchemaComponents($this->getWidgets())),
            ]);
    }

    public function exportCsv(): StreamedResponse
    {
        $state = $this->exportForm->getState();

        Notification::make()
            ->title('Export rekap keuangan siap diunduh.')
            ->success()
            ->send();

        return FinanceMonthlyExport::streamDownloadFromFormState($state, FinanceScope::all());
    }
}

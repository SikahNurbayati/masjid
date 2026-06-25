<?php

namespace App\Filament\Clusters\Keuangan\Pages;

use App\Filament\Clusters\Keuangan\KeuanganPage;
use App\Filament\Clusters\Keuangan\PembangunanExportForm;
use App\Filament\Concerns\ChecksKeuanganPembangunanAccess;
use App\Filament\Concerns\HidesFromKeuanganNavForFullAdmin;
use App\Filament\Support\PembangunanHub;
use App\Filament\Widgets\PembangunanStatsWidget;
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

class PembangunanRingkasan extends KeuanganPage
{
    use ChecksKeuanganPembangunanAccess;
    use HidesFromKeuanganNavForFullAdmin;

    protected static string $routePath = 'ringkasan-pembangunan';

    protected static ?string $title = 'Ringkasan pembangunan';

    protected static ?string $navigationLabel = 'Ringkasan pembangunan';

    protected static ?int $navigationSort = 6;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    /**
     * @return array<int, Action>
     */
    protected function getHeaderActions(): array
    {
        if (! PembangunanHub::enabled()) {
            return [];
        }

        return [
            PembangunanHub::backToDonationsAction(),
        ];
    }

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
            PembangunanStatsWidget::class,
        ];
    }

    public function mount(): void
    {
        $this->exportForm->fill(FinanceMonthlyExport::defaultFormState());
    }

    public function exportForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('exportData')
            ->components(PembangunanExportForm::components());
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('exportForm')])
                    ->id('pembangunan-export-form')
                    ->livewireSubmitHandler('exportCsv')
                    ->footer([
                        Actions::make([
                            Action::make('export')
                                ->label('Unduh Excel')
                                ->icon(Heroicon::OutlinedArrowDownTray)
                                ->submit('export'),
                        ])
                            ->alignment(Alignment::Start)
                            ->key('pembangunan-export-actions'),
                    ]),
                Grid::make(1)
                    ->schema(fn (): array => $this->getWidgetsSchemaComponents($this->getWidgets())),
            ]);
    }

    public function exportCsv(): StreamedResponse
    {
        $state = $this->exportForm->getState();

        Notification::make()
            ->title('Export rekap pembangunan siap diunduh.')
            ->success()
            ->send();

        return FinanceMonthlyExport::streamDownloadFromFormState($state, FinanceScope::construction());
    }
}

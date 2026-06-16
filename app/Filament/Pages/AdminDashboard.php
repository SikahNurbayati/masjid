<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\PanelOverviewWidget;
use App\Filament\Widgets\PanelWelcomeWidget;
use Filament\Pages\Dashboard;

class AdminDashboard extends Dashboard
{
    protected static ?string $title = 'Dasbor';

    protected static ?string $navigationLabel = 'Dasbor';

    /**
     * @return array<class-string>
     */
    public function getWidgets(): array
    {
        return [
            PanelWelcomeWidget::class,
            PanelOverviewWidget::class,
        ];
    }

    /**
     * @return int | array<string, ?int>
     */
    public function getColumns(): int | array
    {
        return 1;
    }
}

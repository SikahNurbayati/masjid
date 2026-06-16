<?php

namespace App\Filament\Widgets;

use App\Support\PanelOverviewSections;
use Filament\Facades\Filament;
use Filament\Widgets\Widget;

class PanelOverviewWidget extends Widget
{
    protected static bool $isDiscovered = false;

    protected static ?int $sort = -5;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = 'full';

    /**
     * @var view-string
     */
    protected string $view = 'filament.widgets.panel-overview-widget';

    public static function canView(): bool
    {
        return Filament::auth()->check();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getSections(): array
    {
        return PanelOverviewSections::forUser(Filament::auth()->user());
    }
}

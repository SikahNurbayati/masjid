<?php

namespace App\Filament\Clusters\Keuangan\Resources\ConstructionExpenses\Pages;

use App\Filament\Clusters\Keuangan\Resources\ConstructionExpenses\ConstructionExpenseResource;
use App\Filament\Pages\Resource\ListRecordsPage;
use App\Filament\Support\PembangunanHub;

class ListConstructionExpenses extends ListRecordsPage
{
    protected static string $resource = ConstructionExpenseResource::class;

    protected function getHeaderActions(): array
    {
        if (PembangunanHub::enabled()) {
            return [
                PembangunanHub::backToDonationsAction(),
            ];
        }

        return parent::getHeaderActions();
    }
}

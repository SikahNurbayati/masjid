<?php

namespace App\Filament\Clusters\Keuangan\Resources\Expenses\Pages;

use App\Filament\Clusters\Keuangan\Resources\Expenses\ExpenseResource;
use App\Filament\Pages\Resource\ListRecordsPage;

class ListExpenses extends ListRecordsPage
{
    protected static string $resource = ExpenseResource::class;
}

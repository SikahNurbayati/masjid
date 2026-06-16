<?php

namespace App\Filament\Clusters\Keuangan\Resources\Expenses\Pages;

use App\Filament\Clusters\Keuangan\Resources\Expenses\ExpenseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateExpense extends CreateRecord
{
    protected static string $resource = ExpenseResource::class;
}

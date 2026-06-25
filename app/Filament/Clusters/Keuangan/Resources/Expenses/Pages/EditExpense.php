<?php

namespace App\Filament\Clusters\Keuangan\Resources\Expenses\Pages;

use App\Filament\Clusters\Keuangan\Resources\Expenses\ExpenseResource;
use App\Filament\Pages\Resource\EditRecordPage;
use Filament\Actions\DeleteAction;

class EditExpense extends EditRecordPage
{
    protected static string $resource = ExpenseResource::class;

    protected function getResourceHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

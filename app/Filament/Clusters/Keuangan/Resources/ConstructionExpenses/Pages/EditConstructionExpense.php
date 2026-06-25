<?php

namespace App\Filament\Clusters\Keuangan\Resources\ConstructionExpenses\Pages;

use App\Filament\Clusters\Keuangan\Resources\ConstructionExpenses\ConstructionExpenseResource;
use App\Filament\Pages\Resource\EditRecordPage;
use Filament\Actions\DeleteAction;

class EditConstructionExpense extends EditRecordPage
{
    protected static string $resource = ConstructionExpenseResource::class;

    protected function getResourceHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

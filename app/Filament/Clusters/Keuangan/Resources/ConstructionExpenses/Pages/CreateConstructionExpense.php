<?php

namespace App\Filament\Clusters\Keuangan\Resources\ConstructionExpenses\Pages;

use App\Filament\Clusters\Keuangan\Resources\ConstructionExpenses\ConstructionExpenseResource;
use App\Filament\Pages\Resource\CreateRecordPage;
use App\Models\Expense;

class CreateConstructionExpense extends CreateRecordPage
{
    protected static string $resource = ConstructionExpenseResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['scope'] = Expense::SCOPE_CONSTRUCTION;

        return $data;
    }
}

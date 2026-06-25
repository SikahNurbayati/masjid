<?php

namespace App\Filament\Clusters\Keuangan\Resources\Expenses\Pages;

use App\Filament\Clusters\Keuangan\Resources\Expenses\ExpenseResource;
use App\Filament\Pages\Resource\CreateRecordPage;
use App\Models\Expense;

class CreateExpense extends CreateRecordPage
{
    protected static string $resource = ExpenseResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['scope'] = Expense::SCOPE_MASJID;

        return $data;
    }
}

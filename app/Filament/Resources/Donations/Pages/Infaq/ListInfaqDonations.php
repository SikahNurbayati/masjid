<?php

namespace App\Filament\Resources\Donations\Pages\Infaq;

use App\Filament\Resources\Donations\InfaqDonationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInfaqDonations extends ListRecords
{
    protected static string $resource = InfaqDonationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

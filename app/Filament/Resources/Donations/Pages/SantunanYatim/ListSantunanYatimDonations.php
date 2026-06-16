<?php

namespace App\Filament\Resources\Donations\Pages\SantunanYatim;

use App\Filament\Resources\Donations\SantunanYatimDonationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSantunanYatimDonations extends ListRecords
{
    protected static string $resource = SantunanYatimDonationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

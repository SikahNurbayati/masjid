<?php

namespace App\Filament\Resources\Donations\Pages\Pembangunan;

use App\Filament\Resources\Donations\PembangunanDonationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPembangunanDonations extends ListRecords
{
    protected static string $resource = PembangunanDonationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

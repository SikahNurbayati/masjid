<?php

namespace App\Filament\Resources\Donations\Pages\SantunanYatim;

use App\Filament\Resources\Donations\SantunanYatimDonationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSantunanYatimDonation extends EditRecord
{
    protected static string $resource = SantunanYatimDonationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

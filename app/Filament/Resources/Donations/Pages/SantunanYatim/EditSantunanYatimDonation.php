<?php

namespace App\Filament\Resources\Donations\Pages\SantunanYatim;

use App\Filament\Pages\Resource\EditRecordPage;
use App\Filament\Resources\Donations\SantunanYatimDonationResource;
use Filament\Actions\DeleteAction;

class EditSantunanYatimDonation extends EditRecordPage
{
    protected static string $resource = SantunanYatimDonationResource::class;

    protected function getResourceHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

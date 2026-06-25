<?php

namespace App\Filament\Resources\Donations\Pages\Infaq;

use App\Filament\Pages\Resource\EditRecordPage;
use App\Filament\Resources\Donations\InfaqDonationResource;
use Filament\Actions\DeleteAction;

class EditInfaqDonation extends EditRecordPage
{
    protected static string $resource = InfaqDonationResource::class;

    protected function getResourceHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

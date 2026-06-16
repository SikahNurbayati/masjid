<?php

namespace App\Filament\Resources\Donations\Pages\Infaq;

use App\Filament\Resources\Donations\InfaqDonationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditInfaqDonation extends EditRecord
{
    protected static string $resource = InfaqDonationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

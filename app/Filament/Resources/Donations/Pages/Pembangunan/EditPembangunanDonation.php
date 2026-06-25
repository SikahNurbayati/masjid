<?php

namespace App\Filament\Resources\Donations\Pages\Pembangunan;

use App\Filament\Pages\Resource\EditRecordPage;
use App\Filament\Resources\Donations\PembangunanDonationResource;
use Filament\Actions\DeleteAction;

class EditPembangunanDonation extends EditRecordPage
{
    protected static string $resource = PembangunanDonationResource::class;

    protected function getResourceHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

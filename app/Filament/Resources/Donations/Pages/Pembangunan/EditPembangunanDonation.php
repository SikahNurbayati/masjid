<?php

namespace App\Filament\Resources\Donations\Pages\Pembangunan;

use App\Filament\Resources\Donations\PembangunanDonationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPembangunanDonation extends EditRecord
{
    protected static string $resource = PembangunanDonationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

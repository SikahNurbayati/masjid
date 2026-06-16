<?php

namespace App\Filament\Clusters\KelolaAkun\Resources\PanelUsers\Pages;

use App\Filament\Clusters\KelolaAkun\Resources\PanelUsers\PanelUserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPanelUsers extends ListRecords
{
    protected static string $resource = PanelUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah akun'),
        ];
    }
}

<?php

namespace App\Filament\Clusters\KelolaAkun\Resources\PanelUsers\Pages;

use App\Filament\Clusters\KelolaAkun\Resources\PanelUsers\PanelUserResource;
use App\Support\PanelUserAccess;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePanelUser extends CreateRecord
{
    protected static string $resource = PanelUserResource::class;

    protected function authorizeAccess(): void
    {
        abort_unless(PanelUserAccess::canManage(auth()->user()), 403);
    }

    protected function handleRecordCreation(array $data): Model
    {
        return static::getModel()::query()->create($data);
    }
}

<?php

namespace App\Filament\Clusters\KelolaAkun\Resources\PanelUsers\Pages;

use App\Filament\Clusters\KelolaAkun\Resources\PanelUsers\PanelUserResource;
use App\Support\PanelUserAccess;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPanelUser extends EditRecord
{
    protected static string $resource = PanelUserResource::class;

    protected function authorizeAccess(): void
    {
        abort_unless(
            PanelUserAccess::canManageUser(auth()->user(), $this->getRecord()),
            403,
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn (): bool => PanelUserAccess::canDeleteUser(auth()->user(), $this->getRecord())),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        return $data;
    }
}

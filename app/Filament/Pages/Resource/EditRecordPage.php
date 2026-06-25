<?php

namespace App\Filament\Pages\Resource;

use App\Filament\Support\PanelBackAction;
use Filament\Resources\Pages\EditRecord;

abstract class EditRecordPage extends EditRecord
{
    protected function getHeaderActions(): array
    {
        return array_merge(
            [PanelBackAction::toResourceIndex(static::getResource())],
            $this->getResourceHeaderActions(),
        );
    }

    /**
     * @return array<int, \Filament\Actions\Action | \Filament\Actions\ActionGroup>
     */
    protected function getResourceHeaderActions(): array
    {
        return [];
    }
}

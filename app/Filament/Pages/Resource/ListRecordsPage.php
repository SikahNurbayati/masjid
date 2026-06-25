<?php

namespace App\Filament\Pages\Resource;

use App\Filament\Support\PanelBackAction;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

abstract class ListRecordsPage extends ListRecords
{
    protected function getHeaderActions(): array
    {
        return [
            PanelBackAction::toCluster(static::getResource()::getCluster()),
        ];
    }

    protected function makeTable(): Table
    {
        $table = parent::makeTable();

        $resource = static::getResource();

        if ($resource::hasPage('create') && $resource::canCreate()) {
            $table->pushToolbarActions([
                CreateAction::make()
                    ->label('Tambahkan')
                    ->icon(Heroicon::OutlinedPlus)
                    ->extraAttributes(['class' => 'masjid-table-create']),
            ]);
        }

        return $table;
    }
}

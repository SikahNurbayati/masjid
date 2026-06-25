<?php

namespace App\Filament\Clusters\Notifikasi;

use App\Filament\Concerns\ChecksNotifikasiAccess;
use Filament\Pages\Page;

abstract class NotifikasiPage extends Page
{
    use ChecksNotifikasiAccess;

    protected static ?string $cluster = NotifikasiCluster::class;

    /**
     * @return array<int, \Filament\Actions\Action | \Filament\Actions\ActionGroup>
     */
    protected function getClusterPageHeaderActions(): array
    {
        return [];
    }
}

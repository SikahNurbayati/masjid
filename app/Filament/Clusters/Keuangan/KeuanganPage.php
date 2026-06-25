<?php

namespace App\Filament\Clusters\Keuangan;

use App\Filament\Concerns\ChecksKeuanganAccess;
use Filament\Pages\Page;

abstract class KeuanganPage extends Page
{
    use ChecksKeuanganAccess;

    protected static ?string $cluster = KeuanganCluster::class;

    /**
     * @return array<int, \Filament\Actions\Action | \Filament\Actions\ActionGroup>
     */
    protected function getClusterPageHeaderActions(): array
    {
        return [];
    }
}

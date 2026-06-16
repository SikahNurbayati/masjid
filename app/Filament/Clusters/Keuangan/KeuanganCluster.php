<?php

namespace App\Filament\Clusters\Keuangan;

use App\Filament\Concerns\ChecksKeuanganAccess;
use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class KeuanganCluster extends Cluster
{
    use ChecksKeuanganAccess;
    protected static ?string $navigationLabel = 'Keuangan';

    protected static ?string $title = 'Keuangan masjid';

    protected static ?int $navigationSort = 20;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;
}

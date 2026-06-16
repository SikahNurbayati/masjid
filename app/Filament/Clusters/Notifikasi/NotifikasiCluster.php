<?php

namespace App\Filament\Clusters\Notifikasi;

use App\Filament\Concerns\ChecksNotifikasiAccess;
use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class NotifikasiCluster extends Cluster
{
    use ChecksNotifikasiAccess;
    protected static ?string $navigationLabel = 'Notifikasi';

    protected static ?string $title = 'Notifikasi';

    protected static ?int $navigationSort = 30;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBell;
}

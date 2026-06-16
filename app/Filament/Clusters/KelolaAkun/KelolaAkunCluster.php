<?php

namespace App\Filament\Clusters\KelolaAkun;

use App\Filament\Concerns\ChecksKelolaAkunAccess;
use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class KelolaAkunCluster extends Cluster
{
    use ChecksKelolaAkunAccess;

    protected static ?string $navigationLabel = 'Kelola akun';

    protected static ?string $title = 'Kelola akun panel';

    protected static ?int $navigationSort = 31;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;
}

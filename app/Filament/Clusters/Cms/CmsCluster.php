<?php

namespace App\Filament\Clusters\Cms;

use App\Filament\Concerns\ChecksCmsAccess;
use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class CmsCluster extends Cluster
{
    use ChecksCmsAccess;
    protected static ?string $navigationLabel = 'Konten manajemen';

    protected static ?string $title = 'Konten manajemen';

    protected static ?int $navigationSort = 10;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;
}

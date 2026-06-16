<?php

namespace App\Filament\Clusters\Cms;

use App\Filament\Concerns\ChecksCmsAccess;
use Filament\Pages\Page;

abstract class CmsPage extends Page
{
    use ChecksCmsAccess;

    protected static ?string $cluster = CmsCluster::class;
}
//

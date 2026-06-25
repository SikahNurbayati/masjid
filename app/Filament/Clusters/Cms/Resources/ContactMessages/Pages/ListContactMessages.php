<?php

namespace App\Filament\Clusters\Cms\Resources\ContactMessages\Pages;

use App\Filament\Clusters\Cms\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Pages\Resource\ListRecordsPage;

class ListContactMessages extends ListRecordsPage
{
    protected static string $resource = ContactMessageResource::class;
}

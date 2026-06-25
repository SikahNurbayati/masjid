<?php

namespace App\Filament\Clusters\Cms\Resources\ContactMessages\Pages;

use App\Filament\Clusters\Cms\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Pages\Resource\ViewRecordPage;

class ViewContactMessage extends ViewRecordPage
{
    protected static string $resource = ContactMessageResource::class;

    protected static ?string $title = 'Detail pesan kontak';
}

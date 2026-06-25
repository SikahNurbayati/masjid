<?php

namespace App\Filament\Resources\Donations\Pages\Pembangunan;

use App\Filament\Pages\Resource\ListRecordsPage;
use App\Filament\Resources\Donations\PembangunanDonationResource;
use App\Filament\Support\PembangunanHub;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\RenderHook;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\View\PanelsRenderHook;

class ListPembangunanDonations extends ListRecordsPage
{
    protected static string $resource = PembangunanDonationResource::class;

    public function content(Schema $schema): Schema
    {
        $components = [
            $this->getTabsContentComponent(),
        ];

        if (PembangunanHub::enabled()) {
            $components[] = Actions::make(PembangunanHub::listPageActions())
                ->alignment(Alignment::Start)
                ->key('pembangunan-hub-actions');
        }

        $components[] = RenderHook::make(PanelsRenderHook::RESOURCE_PAGES_LIST_RECORDS_TABLE_BEFORE);
        $components[] = EmbeddedTable::make();
        $components[] = RenderHook::make(PanelsRenderHook::RESOURCE_PAGES_LIST_RECORDS_TABLE_AFTER);

        return $schema->components($components);
    }
}

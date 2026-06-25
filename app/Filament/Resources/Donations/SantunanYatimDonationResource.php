<?php

namespace App\Filament\Resources\Donations;

use App\Filament\Clusters\Keuangan\KeuanganCluster;
use App\Filament\Concerns\ChecksKeuanganUmumAccess;
use App\Filament\Resources\Donations\Concerns\BelongsToFixedDonationCategory;
use App\Filament\Resources\Donations\Pages\SantunanYatim\CreateSantunanYatimDonation;
use App\Filament\Resources\Donations\Pages\SantunanYatim\EditSantunanYatimDonation;
use App\Filament\Resources\Donations\Pages\SantunanYatim\ListSantunanYatimDonations;
use App\Models\Donation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;

class SantunanYatimDonationResource extends Resource
{
    use BelongsToFixedDonationCategory;
    use ChecksKeuanganUmumAccess;

    protected static ?string $model = Donation::class;

    protected static ?string $slug = 'santunan-yatim';

    protected static ?string $cluster = KeuanganCluster::class;

    protected static ?string $navigationLabel = 'Santunan yatim';

    protected static ?string $modelLabel = 'Santunan yatim';

    protected static ?string $pluralModelLabel = 'Santunan yatim';

    protected static ?int $navigationSort = 13;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function getFixedCategory(): string
    {
        return Donation::CATEGORY_ORPHANS;
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSantunanYatimDonations::route('/'),
            'create' => CreateSantunanYatimDonation::route('/create'),
            'edit' => EditSantunanYatimDonation::route('/{record}/edit'),
        ];
    }
}

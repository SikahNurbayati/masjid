<?php

namespace App\Filament\Resources\Donations;

use App\Filament\Clusters\Keuangan\KeuanganCluster;
use App\Filament\Concerns\ChecksKeuanganUmumAccess;
use App\Filament\Resources\Donations\Concerns\BelongsToFixedDonationCategory;
use App\Filament\Resources\Donations\Pages\Infaq\CreateInfaqDonation;
use App\Filament\Resources\Donations\Pages\Infaq\EditInfaqDonation;
use App\Filament\Resources\Donations\Pages\Infaq\ListInfaqDonations;
use App\Models\Donation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;

class InfaqDonationResource extends Resource
{
    use BelongsToFixedDonationCategory;
    use ChecksKeuanganUmumAccess;

    protected static ?string $model = Donation::class;

    protected static ?string $slug = 'infaq';

    protected static ?string $cluster = KeuanganCluster::class;

    protected static ?string $navigationLabel = 'Infaq';

    protected static ?string $modelLabel = 'Infaq';

    protected static ?string $pluralModelLabel = 'Infaq';

    protected static ?int $navigationSort = 11;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function getFixedCategory(): string
    {
        return Donation::CATEGORY_INFAQ;
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInfaqDonations::route('/'),
            'create' => CreateInfaqDonation::route('/create'),
            'edit' => EditInfaqDonation::route('/{record}/edit'),
        ];
    }
}

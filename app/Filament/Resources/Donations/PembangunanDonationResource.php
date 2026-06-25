<?php

namespace App\Filament\Resources\Donations;

use App\Filament\Clusters\Keuangan\KeuanganCluster;
use App\Filament\Concerns\ChecksKeuanganPembangunanAccess;
use App\Filament\Resources\Donations\Concerns\BelongsToFixedDonationCategory;
use App\Filament\Resources\Donations\Pages\Pembangunan\CreatePembangunanDonation;
use App\Filament\Resources\Donations\Pages\Pembangunan\EditPembangunanDonation;
use App\Filament\Resources\Donations\Pages\Pembangunan\ListPembangunanDonations;
use App\Models\Donation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;

class PembangunanDonationResource extends Resource
{
    use BelongsToFixedDonationCategory;
    use ChecksKeuanganPembangunanAccess;

    protected static ?string $model = Donation::class;

    protected static ?string $slug = 'pembangunan';

    protected static ?string $cluster = KeuanganCluster::class;

    protected static ?string $navigationLabel = 'Pembangunan';

    protected static ?string $modelLabel = 'Pembangunan';

    protected static ?string $pluralModelLabel = 'Pembangunan';

    protected static ?int $navigationSort = 12;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function getFixedCategory(): string
    {
        return Donation::CATEGORY_CONSTRUCTION;
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPembangunanDonations::route('/'),
            'create' => CreatePembangunanDonation::route('/create'),
            'edit' => EditPembangunanDonation::route('/{record}/edit'),
        ];
    }
}

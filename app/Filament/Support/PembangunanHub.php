<?php

namespace App\Filament\Support;

use App\Filament\Clusters\Keuangan\Pages\PembangunanRingkasan;
use App\Filament\Clusters\Keuangan\Resources\ConstructionExpenses\ConstructionExpenseResource;
use App\Filament\Resources\Donations\PembangunanDonationResource;
use App\Support\UserRole;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;

final class PembangunanHub
{
    public static function enabled(): bool
    {
        return UserRole::isFullAdmin(auth()->user());
    }

    public static function donationsUrl(): string
    {
        return PembangunanDonationResource::getUrl();
    }

    /**
     * @return array<Action>
     */
    public static function listPageActions(): array
    {
        return [
            Action::make('ringkasan-pembangunan')
                ->label('Ringkasan pembangunan')
                ->icon(Heroicon::OutlinedChartBarSquare)
                ->url(PembangunanRingkasan::getUrl())
                ->color('gray'),
            Action::make('pengeluaran-pembangunan')
                ->label('Pengeluaran pembangunan')
                ->icon(Heroicon::OutlinedArrowTrendingDown)
                ->url(ConstructionExpenseResource::getUrl())
                ->color('gray'),
        ];
    }

    public static function backToDonationsAction(): Action
    {
        return PanelBackAction::make(self::donationsUrl(), 'Kembali ke Pembangunan');
    }
}

<?php

namespace App\Filament\Support;

use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

final class PanelBackAction
{
    public static function make(string $url, string|Htmlable|null $tooltip = 'Kembali'): Action
    {
        return Action::make('back')
            ->label($tooltip)
            ->tooltip($tooltip)
            ->icon(Heroicon::OutlinedArrowLeft)
            ->iconButton()
            ->hiddenLabel()
            ->url($url)
            ->extraAttributes([
                'class' => 'masjid-panel-back',
                'style' => 'background-color:#111827;color:#ffffff;border-radius:9999px;',
            ]);
    }

    /**
     * @param  class-string<Resource>  $resourceClass
     */
    public static function toResourceIndex(string $resourceClass): Action
    {
        return self::make($resourceClass::getUrl('index'));
    }

    /**
     * @param  class-string|null  $clusterClass
     */
    public static function toCluster(?string $clusterClass): Action
    {
        if ($clusterClass === null) {
            return self::make(filament()->getUrl());
        }

        return self::make($clusterClass::getUrl());
    }
}

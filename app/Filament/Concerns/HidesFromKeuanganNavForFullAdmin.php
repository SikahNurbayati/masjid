<?php

namespace App\Filament\Concerns;

use App\Filament\Support\PembangunanHub;

trait HidesFromKeuanganNavForFullAdmin
{
    public static function shouldRegisterNavigation(): bool
    {
        if (PembangunanHub::enabled()) {
            return false;
        }

        return parent::shouldRegisterNavigation();
    }
}

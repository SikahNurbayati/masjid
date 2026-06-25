<?php

namespace App\Filament\Concerns;

use App\Filament\Support\PembangunanHub;

trait HidesConstructionResourceNavForFullAdmin
{
    public static function shouldRegisterNavigation(): bool
    {
        if (PembangunanHub::enabled()) {
            return false;
        }

        return static::$shouldRegisterNavigation;
    }
}

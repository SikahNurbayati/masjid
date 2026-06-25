<?php

namespace App\Filament\Concerns;

use App\Support\UserRole;

trait ChecksKeuanganUmumAccess
{
    public static function canAccess(): bool
    {
        return UserRole::canAccessKeuanganUmum(auth()->user());
    }
}

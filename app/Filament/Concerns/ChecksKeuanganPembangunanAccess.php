<?php

namespace App\Filament\Concerns;

use App\Support\UserRole;

trait ChecksKeuanganPembangunanAccess
{
    public static function canAccess(): bool
    {
        return UserRole::canAccessKeuanganPembangunan(auth()->user());
    }
}

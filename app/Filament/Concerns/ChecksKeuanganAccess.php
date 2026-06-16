<?php

namespace App\Filament\Concerns;

use App\Support\UserRole;

trait ChecksKeuanganAccess
{
    public static function canAccess(): bool
    {
        return UserRole::canAccessKeuangan(auth()->user());
    }
}

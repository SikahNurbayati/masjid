<?php

namespace App\Filament\Concerns;

use App\Support\UserRole;

trait ChecksNotifikasiAccess
{
    public static function canAccess(): bool
    {
        return UserRole::canAccessNotifikasi(auth()->user());
    }
}

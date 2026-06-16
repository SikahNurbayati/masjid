<?php

namespace App\Filament\Concerns;

use App\Support\UserRole;

trait ChecksCmsAccess
{
    public static function canAccess(): bool
    {
        return UserRole::canAccessCms(auth()->user());
    }
}

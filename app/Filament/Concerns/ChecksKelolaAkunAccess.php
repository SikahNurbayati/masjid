<?php

namespace App\Filament\Concerns;

use App\Support\UserRole;

trait ChecksKelolaAkunAccess
{
    public static function canAccess(): bool
    {
        return UserRole::canAccessKelolaAkun(auth()->user());
    }
}

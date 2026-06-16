<?php

namespace App\Support;

use App\Models\User;

final class PanelUserAccess
{
    public static function canManage(?User $actor): bool
    {
        return UserRole::canAccessKelolaAkun($actor);
    }

    /**
     * @return array<string, string>
     */
    public static function assignableRoles(?User $actor): array
    {
        if (! UserRole::canAccessKelolaAkun($actor)) {
            return [];
        }

        return UserRole::labels();
    }

    public static function canManageUser(?User $actor, User $target): bool
    {
        if (! self::canManage($actor)) {
            return false;
        }

        if ($actor->exists && $target->exists && $actor->is($target)) {
            return true;
        }

        return in_array($target->role, UserRole::panelRoles(), true);
    }

    public static function canDeleteUser(?User $actor, User $target): bool
    {
        if ($actor?->is($target)) {
            return false;
        }

        return self::canManageUser($actor, $target);
    }
}

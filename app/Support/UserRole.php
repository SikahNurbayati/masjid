<?php

namespace App\Support;

use App\Models\User;

final class UserRole
{
    public const ADMIN = 'admin';

    public const CMS = 'cms';

    public const KONTEN_MANAJEMEN_LABEL = 'Konten manajemen';

    public const FINANCE = 'finance';

    public const CONSTRUCTION = 'construction';

    /**
     * @return list<string>
     */
    public static function panelRoles(): array
    {
        return [
            self::ADMIN,
            self::CMS,
            self::FINANCE,
            self::CONSTRUCTION,
        ];
    }

    public static function canAccessPanel(?User $user): bool
    {
        return $user !== null && in_array($user->role, self::panelRoles(), true);
    }

    public static function canAccessKeuangan(?User $user): bool
    {
        return $user !== null && in_array($user->role, [self::ADMIN, self::FINANCE, self::CONSTRUCTION], true);
    }

    public static function canAccessKeuanganUmum(?User $user): bool
    {
        return $user !== null && in_array($user->role, [self::ADMIN, self::FINANCE], true);
    }

    public static function canAccessKeuanganPembangunan(?User $user): bool
    {
        return $user !== null && in_array($user->role, [self::ADMIN, self::FINANCE, self::CONSTRUCTION], true);
    }

    public static function canAccessPembangunan(?User $user): bool
    {
        return self::canAccessKeuanganPembangunan($user);
    }

    public static function canAccessCms(?User $user): bool
    {
        return $user !== null && in_array($user->role, [self::ADMIN, self::CMS], true);
    }

    public static function canAccessNotifikasi(?User $user): bool
    {
        return self::canAccessCms($user);
    }

    public static function canAccessKelolaAkun(?User $user): bool
    {
        return self::isFullAdmin($user);
    }

    public static function isFullAdmin(?User $user): bool
    {
        return $user !== null && $user->role === self::ADMIN;
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            self::ADMIN => 'Administrator penuh',
            self::CMS => 'Admin konten manajemen',
            self::FINANCE => 'Admin keuangan',
            self::CONSTRUCTION => 'Panitia pembangunan',
        ];
    }

    public static function dashboardWelcomeHint(?User $user): string
    {
        $areas = [];

        if (self::canAccessCms($user)) {
            $areas[] = 'konten website';
        }

        if (self::canAccessNotifikasi($user)) {
            $areas[] = 'notifikasi';
        }

        if (self::canAccessKeuanganUmum($user)) {
            $areas[] = 'keuangan masjid';
        } elseif (self::canAccessKeuanganPembangunan($user)) {
            $areas[] = 'keuangan pembangunan';
        }

        if (self::canAccessKelolaAkun($user)) {
            $areas[] = 'akun panel';
        }

        if ($areas === []) {
            return 'Pilih area pengelolaan di bawah yang tersedia untuk akun Anda.';
        }

        return 'Pilih area pengelolaan di bawah untuk mulai mengelola '.self::formatIndonesianList($areas).'.';
    }

    /**
     * @param  list<string>  $items
     */
    private static function formatIndonesianList(array $items): string
    {
        $count = count($items);

        if ($count === 1) {
            return $items[0];
        }

        if ($count === 2) {
            return "{$items[0]} dan {$items[1]}";
        }

        $last = array_pop($items);

        return implode(', ', $items).", dan {$last}";
    }
}

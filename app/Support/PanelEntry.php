<?php

namespace App\Support;

final class PanelEntry
{
    public const SESSION_KEY = 'panel_entry_granted';

    public static function grant(): void
    {
        session([self::SESSION_KEY => true]);
    }

    public static function revoke(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public static function isGranted(): bool
    {
        return (bool) session(self::SESSION_KEY, false);
    }

    public static function isRequired(): bool
    {
        return (bool) config('masjid.require_sign_in_gate', true);
    }
}

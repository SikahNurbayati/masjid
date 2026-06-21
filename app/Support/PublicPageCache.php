<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

final class PublicPageCache
{
    public const HOME_VIEW_SECONDS = 300;

    public const DONATION_STATS_SECONDS = 300;

    public const SITE_SETTINGS_SECONDS = 3600;

    public static function homeViewKey(): string
    {
        return 'public.home_view.v1';
    }

    public static function donationStatsKey(): string
    {
        return 'public.donation_stats.v1';
    }

    public static function donationProgressKey(): string
    {
        return 'public.donation_progress.v1';
    }

    public static function siteSettingsKey(): string
    {
        return 'cms.site_settings.v1';
    }

    public static function forgetHome(): void
    {
        Cache::forget(self::homeViewKey());
    }

    public static function forgetDonationStats(): void
    {
        Cache::forget(self::donationStatsKey());
        Cache::forget(self::donationProgressKey());
        self::forgetHome();
    }

    public static function forgetSiteSettings(): void
    {
        Cache::forget(self::siteSettingsKey());
        self::forgetHome();
    }

    public static function forgetAllCms(): void
    {
        self::forgetSiteSettings();
        self::forgetHome();
    }
}

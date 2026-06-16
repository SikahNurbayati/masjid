<?php

namespace App\Http\Controllers;

use App\Models\HomePageMedia;
use App\Models\SiteSettings;
use App\Support\PrayerTimes;
use Illuminate\Http\JsonResponse;

class PrayerTimesController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $payload = PrayerTimes::todayForSite(
            SiteSettings::instance(),
            HomePageMedia::instance()->map_embed_url
        );

        if ($payload === null) {
            return response()->json(['ok' => false, 'data' => null], 404);
        }

        return response()->json(['ok' => true, 'data' => $payload]);
    }
}

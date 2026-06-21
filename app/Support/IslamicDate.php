<?php

namespace App\Support;

use Carbon\Carbon;
use IntlDateFormatter;

final class IslamicDate
{
    public static function todayLabel(?string $timezone = null): ?string
    {
        if (! extension_loaded('intl')) {
            return null;
        }

        $tz = $timezone ?? (string) config('app.timezone', 'Asia/Jakarta');

        $formatter = new IntlDateFormatter(
            'id_ID@calendar=islamic-umalqura',
            IntlDateFormatter::LONG,
            IntlDateFormatter::NONE,
            $tz,
            IntlDateFormatter::TRADITIONAL,
            'd MMMM y',
        );

        $formatted = $formatter->format(Carbon::now($tz)->getTimestamp());

        if (! is_string($formatted) || $formatted === '') {
            return null;
        }

        return $formatted.' H';
    }
}

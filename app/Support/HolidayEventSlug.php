<?php

namespace App\Support;

use Illuminate\Support\Str;

final class HolidayEventSlug
{
    /**
     * @param  list<string>  $existingIds
     */
    public static function ensure(string $title, int $year, array $existingIds, ?string $exceptId = null): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'acara';
        }

        $candidate = $year > 0 ? "{$base}-{$year}" : $base;
        if (! in_array($candidate, $existingIds, true) || $candidate === $exceptId) {
            return $candidate;
        }

        return RoutineProgramSchedule::uniqueSlugFromTitle("{$title}-{$year}", $existingIds, $exceptId);
    }
}

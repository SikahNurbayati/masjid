<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeOfficerRoster extends Model
{
    protected $table = 'home_officer_rosters';

    protected $fillable = [
        'section_kicker',
        'section_title',
        'officers',
    ];

    protected function casts(): array
    {
        return [
            'officers' => 'array',
        ];
    }

    public static function instance(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create([
            'section_kicker' => 'Harian',
            'section_title' => 'Petugas Harian',
            'officers' => [
                'subuh' => ['imam' => '-', 'muadzin' => '-'],
                'dzuhur' => ['imam' => '-', 'muadzin' => '-'],
                'ashar' => ['imam' => '-', 'muadzin' => '-'],
                'maghrib' => ['imam' => '-', 'muadzin' => '-'],
                'isya' => ['imam' => '-', 'muadzin' => '-'],
            ],
        ]);
    }
}

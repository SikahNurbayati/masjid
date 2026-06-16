<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeConstructionHighlight extends Model
{
    protected $table = 'home_construction_highlights';

    protected $fillable = [
        'kicker',
        'heading',
        'total_caption',
        'goal_amount',
        'cta_label',
    ];

    protected function casts(): array
    {
        return [
            'goal_amount' => 'integer',
        ];
    }

    public static function instance(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create([
            'kicker' => 'Donasi pembangunan',
            'heading' => 'Progres Donasi Pembangunan',
            'total_caption' => 'Total donasi pembangunan yang telah terkumpul.',
            'goal_amount' => 500_000_000,
            'cta_label' => 'Donasi',
        ]);
    }
}

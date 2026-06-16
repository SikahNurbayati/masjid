<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomeActivitySection extends Model
{
    protected $table = 'home_activity_sections';

    protected $fillable = [
        'kicker',
        'heading',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(HomeActivityItem::class)->orderBy('sort_order');
    }

    public static function instance(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create([
            'kicker' => 'Kegiatan',
            'heading' => 'Kegiatan Kami',
        ]);
    }
}

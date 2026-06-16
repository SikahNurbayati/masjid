<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomeEventSection extends Model
{
    protected $table = 'home_event_sections';

    protected $fillable = [
        'kicker',
        'heading',
        'side_image',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(HomeUpcomingEvent::class)->orderBy('sort_order');
    }

    public static function instance(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create([
            'kicker' => 'Agenda',
            'heading' => 'Kegiatan terdekat',
            'side_image' => 'img/hero1.jpg',
        ]);
    }
}

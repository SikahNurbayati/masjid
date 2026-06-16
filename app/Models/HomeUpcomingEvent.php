<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeUpcomingEvent extends Model
{
    protected $table = 'home_upcoming_events';

    protected $fillable = [
        'home_event_section_id',
        'sort_order',
        'title',
        'starts_at',
        'summary',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(HomeEventSection::class, 'home_event_section_id');
    }
}

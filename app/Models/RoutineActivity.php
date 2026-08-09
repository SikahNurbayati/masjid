<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoutineActivity extends Model
{
    protected $fillable = [
        'activities_page_content_id',
        'legacy_id',
        'slug',
        'title',
        'day_of_week',
        'start_time',
        'end_time',
        'schedule_label',
        'speaker',
        'description',
        'cover_image',
        'images',
        'show_on_homepage',
        'push_reminder_enabled',
        'sort_order',
        'is_active',
        'legacy_payload',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'images' => 'array',
            'show_on_homepage' => 'boolean',
            'push_reminder_enabled' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'legacy_payload' => 'array',
        ];
    }

    public function pageContent(): BelongsTo
    {
        return $this->belongsTo(
            ActivitiesPageContent::class,
            'activities_page_content_id',
        );
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeActivityItem extends Model
{
    protected $table = 'home_activity_items';

    protected $fillable = [
        'home_activity_section_id',
        'sort_order',
        'activity_type',
        'image',
        'title',
        'description',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(HomeActivitySection::class, 'home_activity_section_id');
    }
}

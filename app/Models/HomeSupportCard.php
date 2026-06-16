<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeSupportCard extends Model
{
    protected $table = 'home_support_cards';

    protected $fillable = [
        'home_support_section_id',
        'sort_order',
        'image',
        'title',
        'description',
        'cta_label',
        'cta_link',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(HomeSupportSection::class, 'home_support_section_id');
    }
}

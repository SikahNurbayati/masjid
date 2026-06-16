<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomeSupportSection extends Model
{
    protected $table = 'home_support_sections';

    protected $fillable = [
        'kicker',
        'heading',
        'side_image',
    ];

    public function cards(): HasMany
    {
        return $this->hasMany(HomeSupportCard::class)->orderBy('sort_order');
    }

    public static function instance(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create([
            'kicker' => 'Butuh bantuan',
            'heading' => 'Dukung kami',
            'side_image' => 'img/about1.jpg',
        ]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeAbout extends Model
{
    protected $table = 'home_abouts';

    protected $fillable = [
        'kicker',
        'title',
        'body',
        'about_images',
        'cta_primary_label',
        'cta_primary_route',
        'cta_secondary_label',
        'cta_secondary_route',
    ];

    protected function casts(): array
    {
        return [
            'about_images' => 'array',
        ];
    }

    public static function instance(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create([
            'kicker' => 'Tentang masjid',
            'title' => 'Tentang Masjid',
            'body' => '',
            'cta_primary_label' => 'Selengkapnya',
            'cta_primary_route' => 'profile',
            'cta_secondary_label' => 'Donasi',
            'cta_secondary_route' => 'donation',
        ]);
    }
}

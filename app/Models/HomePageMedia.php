<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePageMedia extends Model
{
    protected $table = 'home_page_media';

    protected $fillable = [
        'video_section_title',
        'video_url',
        'video_file',
        'video_embed_html',
        'map_section_title',
        'map_embed_url',
    ];

    public static function instance(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create([
            'video_section_title' => 'Video desain & progres',
            'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'map_section_title' => 'Lokasi masjid',
            'map_embed_url' => 'https://maps.google.com/maps?q=-6.200000,106.816666&z=15&output=embed',
        ]);
    }
}

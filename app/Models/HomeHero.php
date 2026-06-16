<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeHero extends Model
{
    protected $table = 'home_heroes';

    protected $fillable = [
        'hero_kicker',
        'hero_subtitle',
        'hero_image',
        'hero_verse_translation',
        'hero_verse_ref',
        'hero_verse_arabic',
        'hero_title',
        'hero_cta_label',
        'hero_cta_route',
    ];

    public static function instance(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create([
            'hero_kicker' => 'Welcome',
            'hero_subtitle' => 'Pusat ibadah, kajian, dan kegiatan sosial umat.',
            'hero_verse_translation' => '“Dan Allah mengundang ke Darussalam (surga).”',
            'hero_verse_ref' => 'Yunus: 25',
            'hero_verse_arabic' => 'وَاللَّهُ يَدْعُو إِلَىٰ دَارِ السَّلَامِ',
            'hero_title' => 'Selamat Datang di Masjid Jami Arrahmah',
            'hero_cta_label' => 'Kenali kami',
            'hero_cta_route' => 'profile',
        ]);
    }
}

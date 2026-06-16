<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeDonationPitch extends Model
{
    protected $table = 'home_donation_pitches';

    protected $fillable = [
        'kicker',
        'title',
        'body',
        'cta_primary_label',
        'cta_primary_route',
        'cta_secondary_label',
        'cta_secondary_route',
    ];

    public static function instance(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create([
            'kicker' => 'Donasi',
            'title' => 'Sedekah Jariyah untuk Pembangunan Masjid',
            'body' => 'Dukungan Anda akan menjadi amal yang terus mengalir pahalanya.',
            'cta_primary_label' => 'Donasi sekarang',
            'cta_primary_route' => 'donation',
            'cta_secondary_label' => 'Tanya admin',
            'cta_secondary_route' => 'contact',
        ]);
    }
}

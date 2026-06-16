<?php

namespace App\Models;

use App\Support\CmsStorage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class HomePageContent extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'hero_kicker',
        'hero_verse_translation',
        'hero_verse_ref',
        'hero_verse_arabic',
        'hero_cta_label',
        'about_title',
        'about_body',
        'about_images',
        'officers',
        'activities',
        'upcoming_events',
        'monthly_construction_amount',
        'monthly_construction_percent',
        'monthly_activities',
        'donation_motivation_title',
        'donation_motivation_text',
        'donor_count',
        'donation_total',
        'video_url',
        'map_url',
        'video_embed_html',
        'activities_kicker',
        'activities_heading',
        'events_kicker',
        'events_heading',
        'events_image',
        'support_kicker',
        'support_heading',
        'support_image',
        'support_cards',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'about_images' => 'array',
            'officers' => 'array',
            'activities' => 'array',
            'upcoming_events' => 'array',
            'monthly_activities' => 'array',
            'support_cards' => 'array',
        ];
    }

    public static function instance(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create(self::defaultAttributes());
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultAttributes(): array
    {
        return [
            'hero_title' => 'Selamat Datang di Masjid Jami Arrahmah',
            'hero_subtitle' => 'Pusat ibadah, kajian, dan kegiatan sosial umat.',
            'hero_image' => null,
            'hero_kicker' => 'Welcome',
            'hero_verse_translation' => '“Dan Allah mengundang ke Darussalam (surga).”',
            'hero_verse_ref' => 'Yunus: 25',
            'hero_verse_arabic' => 'وَاللَّهُ يَدْعُو إِلَىٰ دَارِ السَّلَامِ',
            'hero_cta_label' => 'Get to Know Us',
            'about_title' => 'Tentang Masjid',
            'about_body' => 'Masjid Jami Arrahmah bukan sekadar tempat bersujud, melainkan pusat peradaban dan syiar Islam di lingkungan setempat. Kami berkomitmen untuk menghadirkan pengelolaan masjid yang modern, transparan, dan akuntabel.',
            'about_images' => null,
            'officers' => [
                'subuh' => ['imam' => 'Ust. Ahmad', 'muadzin' => 'Bpk. Fajar'],
                'dzuhur' => ['imam' => 'Ust. Yusuf', 'muadzin' => 'Sdr. Hendra'],
                'ashar' => ['imam' => 'Ust. Ali', 'muadzin' => 'Bpk. Salim'],
                'maghrib' => ['imam' => 'Ust. Hamzah', 'muadzin' => 'Sdr. Rafi'],
                'isya' => ['imam' => 'Ust. Salman', 'muadzin' => 'Bpk. Naufal'],
            ],
            'activities' => [
                [
                    'image' => 'img/kegiatan1.jpg',
                    'title' => 'Maulid Nabi',
                    'desc' => 'Kajian rutin mingguan tentang akhlak dan kehidupan sehari-hari.',
                    'link' => '',
                ],
                [
                    'image' => 'img/kegiatan2.jpg',
                    'title' => 'Pengajian Rutin Bapak',
                    'desc' => 'Pengajian rutin mingguan tentang akhlak dan kehidupan sehari-hari.',
                    'link' => '',
                ],
                [
                    'image' => 'img/kegiatan3.jpg',
                    'title' => 'Santunan Anak Yatim',
                    'desc' => 'Program sosial bulanan: santunan dan pembinaan.',
                    'link' => '',
                ],
                [
                    'image' => 'img/kegiatan4.jpg',
                    'title' => 'Kajian Ibu ibu',
                    'desc' => 'Majelis ilmu akhir pekan dengan pembahasan fiqih, adab, dan keluarga.',
                    'link' => '',
                ],
            ],
            'upcoming_events' => [
                ['title' => 'Kajian Kitab Riyadhus Shalihin', 'date' => date('Y-m-d 20:00:00'), 'summary' => 'Bab Ikhlas & Niat', 'link' => ''],
                ['title' => 'Pelatihan Tahsin Al-Qur\'an', 'date' => date('Y-m-d 09:00:00', strtotime('+2 days')), 'summary' => 'Makharijul Huruf', 'link' => ''],
                ['title' => 'Santunan Yatim', 'date' => date('Y-m-d 10:00:00', strtotime('+9 days')), 'summary' => 'Program bulanan', 'link' => ''],
            ],
            'monthly_construction_amount' => 'Rp 45.300.000',
            'monthly_construction_percent' => 30,
            'monthly_activities' => [
                '4 Kajian Rutin pekanan',
                '1 Pelatihan Tahsin',
                '1 Kegiatan Sosial',
            ],
            'donation_motivation_title' => 'Sedekah Jariyah untuk Pembangunan Masjid',
            'donation_motivation_text' => 'Dukungan Anda akan menjadi amal yang terus mengalir pahalanya. Mari bantu selesaikan pembangunan.',
            'donor_count' => 128,
            'donation_total' => 'Rp 210.750.000',
            'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'map_url' => 'https://maps.google.com/maps?q=-6.200000,106.816666&z=15&output=embed',
            'video_embed_html' => null,
            'activities_kicker' => 'Activities',
            'activities_heading' => 'Kegiatan Kami',
            'events_kicker' => 'Nearest',
            'events_heading' => 'Kegiatan Terdekat',
            'events_image' => 'img/hero1.jpg',
            'support_kicker' => 'Need Help For',
            'support_heading' => 'Support us, we need your help.',
            'support_image' => 'img/about1.jpg',
            'support_cards' => [
                [
                    'image' => 'img/kegiatan2.jpg',
                    'title' => 'Infaq',
                    'desc' => 'Dukungan operasional masjid dan layanan jamaah.',
                    'cta_label' => 'Donate Now',
                    'cta_link' => '',
                ],
                [
                    'image' => 'img/kegiatan3.jpg',
                    'title' => 'Pembangunan',
                    'desc' => 'Perbaikan & pengembangan fasilitas masjid.',
                    'cta_label' => 'Donate Now',
                    'cta_link' => '',
                ],
                [
                    'image' => 'img/kegiatan1.jpg',
                    'title' => 'Santunan Yatim',
                    'desc' => 'Program santunan dan pembinaan anak yatim.',
                    'cta_label' => 'Donate Now',
                    'cta_link' => '',
                ],
            ],
        ];
    }

    /**
     * Data untuk view `home` (nama variabel mengikuti blade yang ada).
     *
     * @return array<string, mixed>
     */
    public function toPublicViewArray(): array
    {
        $defaults = self::defaultAttributes();

        return [
            'heroTitle' => $this->hero_title ?: $defaults['hero_title'],
            'heroSubtitle' => $this->hero_subtitle ?: $defaults['hero_subtitle'],
            'heroBackgroundUrl' => $this->heroBackgroundPublicUrl(),
            'heroKicker' => $this->hero_kicker ?: $defaults['hero_kicker'],
            'heroVerseTranslation' => $this->hero_verse_translation ?: $defaults['hero_verse_translation'],
            'heroVerseRef' => $this->hero_verse_ref ?: $defaults['hero_verse_ref'],
            'heroVerseArabic' => $this->hero_verse_arabic ?: $defaults['hero_verse_arabic'],
            'heroCtaLabel' => $this->hero_cta_label ?: $defaults['hero_cta_label'],
            'aboutTitle' => $this->about_title ?: $defaults['about_title'],
            'briefInfo' => $this->about_body ?: $defaults['about_body'],
            'aboutImages' => $this->resolvedAboutImages(),
            'officersByPrayer' => $this->resolvedOfficers(),
            'activities' => $this->resolvedActivities(),
            'activitiesKicker' => $this->activities_kicker ?: $defaults['activities_kicker'],
            'activitiesHeading' => $this->activities_heading ?: $defaults['activities_heading'],
            'upcomingEvents' => $this->resolvedUpcomingEvents(),
            'eventsKicker' => $this->events_kicker ?: $defaults['events_kicker'],
            'eventsHeading' => $this->events_heading ?: $defaults['events_heading'],
            'eventsImageUrl' => self::publicUrlForPath($this->events_image ?: $defaults['events_image']),
            'supportKicker' => $this->support_kicker ?: $defaults['support_kicker'],
            'supportHeading' => $this->support_heading ?: $defaults['support_heading'],
            'supportImageUrl' => self::publicUrlForPath($this->support_image ?: $defaults['support_image']),
            'supportCards' => $this->resolvedSupportCards(),
            'monthlyConstructionAmount' => $this->monthly_construction_amount ?: $defaults['monthly_construction_amount'],
            'monthlyConstructionPercent' => (int) ($this->monthly_construction_percent ?: $defaults['monthly_construction_percent']),
            'monthlyActivities' => $this->resolvedMonthlyActivities(),
            'donationMotivationTitle' => $this->donation_motivation_title ?: $defaults['donation_motivation_title'],
            'donationMotivationText' => $this->donation_motivation_text ?: $defaults['donation_motivation_text'],
            'donorCount' => (int) ($this->donor_count ?: $defaults['donor_count']),
            'donationTotal' => $this->donation_total ?: $defaults['donation_total'],
            'videoUrl' => $this->video_url ?: $defaults['video_url'],
            'mapUrl' => $this->map_url ?: $defaults['map_url'],
            'videoEmbedHtml' => $this->video_embed_html,
        ];
    }

    /**
     * @return list<array{image: string, title: string, desc: string, ctaLabel: string, ctaLink: string}>
     */
    protected function resolvedSupportCards(): array
    {
        $rows = is_array($this->support_cards) ? $this->support_cards : [];
        $defaults = self::defaultAttributes()['support_cards'];
        $out = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $out[] = [
                'image' => self::publicUrlForPath((string) ($row['image'] ?? '')),
                'title' => (string) ($row['title'] ?? ''),
                'desc' => (string) ($row['desc'] ?? ''),
                'ctaLabel' => (string) (($row['cta_label'] ?? '') ?: 'Donate Now'),
                'ctaLink' => (string) (($row['cta_link'] ?? '') ?: route('donation')),
            ];
        }

        if ($out === []) {
            return collect($defaults)->map(function (array $row): array {
                return [
                    'image' => self::publicUrlForPath((string) ($row['image'] ?? '')),
                    'title' => (string) ($row['title'] ?? ''),
                    'desc' => (string) ($row['desc'] ?? ''),
                    'ctaLabel' => (string) (($row['cta_label'] ?? '') ?: 'Donate Now'),
                    'ctaLink' => (string) (($row['cta_link'] ?? '') ?: route('donation')),
                ];
            })->all();
        }

        return array_slice($out, 0, 3);
    }

    public function heroBackgroundPublicUrl(): string
    {
        if (filled($this->hero_image)) {
            return self::publicUrlForPath($this->hero_image);
        }

        return asset('img/hero1.jpg');
    }

    /**
     * @return list<string>
     */
    protected function resolvedAboutImages(): array
    {
        $images = $this->about_images;
        if (! is_array($images) || $images === []) {
            return [
                asset('img/about1.jpg'),
                asset('img/about2.jpg'),
                asset('img/about3.jpg'),
            ];
        }

        return array_values(array_filter(array_map(
            fn (mixed $p): string => self::publicUrlForPath(is_string($p) ? $p : ''),
            $images
        )));
    }

    /**
     * @return array<string, array{imam: string, muadzin: string}>
     */
    protected function resolvedOfficers(): array
    {
        $keys = ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'];
        $defaults = self::defaultAttributes()['officers'];
        $src = is_array($this->officers) ? $this->officers : [];
        $out = [];
        foreach ($keys as $key) {
            $pair = $src[$key] ?? $defaults[$key] ?? ['imam' => '-', 'muadzin' => '-'];
            $out[$key] = [
                'imam' => (string) ($pair['imam'] ?? '-'),
                'muadzin' => (string) ($pair['muadzin'] ?? '-'),
            ];
        }

        return $out;
    }

    /**
     * @return list<array{image: string, title: string, desc: string, link: string}>
     */
    protected function resolvedActivities(): array
    {
        $rows = is_array($this->activities) ? $this->activities : [];
        $page = ActivitiesPageContent::instance();

        // New format (recommended): each row references an activity that exists in Activities page.
        // Example: { "type": "routine", "id": "tafsir-pagi" }
        $out = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $type = (string) ($row['type'] ?? $row['source_type'] ?? '');
            $id = (string) ($row['id'] ?? $row['source_id'] ?? '');
            if ($type !== '' && $id !== '') {
                $item = $page->findItem($type, $id);
                if ($item === null) {
                    continue;
                }

                $image = (string) (($item['image'] ?? '') ?: ($item['images'][0] ?? ''));
                $out[] = [
                    'image' => $image !== '' ? $image : self::publicUrlForPath('img/kegiatan1.jpg'),
                    'title' => (string) ($item['title'] ?? ''),
                    'desc' => (string) (($item['desc'] ?? '') ?: ($item['summary'] ?? '')),
                    'link' => route('activities.show', ['type' => $type, 'id' => $id]),
                ];

                if (count($out) >= 4) {
                    break;
                }

                continue;
            }

            // Backward-compat: old manual format (image/title/desc/link). Still supported,
            // but it may not be linked to the Activities page.
            $link = trim((string) ($row['link'] ?? ''));
            $out[] = [
                'image' => self::publicUrlForPath((string) ($row['image'] ?? '')),
                'title' => (string) ($row['title'] ?? ''),
                'desc' => (string) ($row['desc'] ?? ''),
                'link' => $link !== '' ? $link : route('activities'),
            ];

            if (count($out) >= 4) {
                break;
            }
        }

        // If no configured items, default to first 4 routine programs from Activities page.
        if ($out === []) {
            $fallback = [];
            foreach ($page->rawRoutinePrograms() as $p) {
                if (! is_array($p)) {
                    continue;
                }
                $pid = (string) ($p['id'] ?? '');
                if ($pid === '') {
                    continue;
                }
                $item = $page->findItem('routine', $pid);
                if ($item === null) {
                    continue;
                }
                $image = (string) (($item['image'] ?? '') ?: ($item['images'][0] ?? ''));
                $fallback[] = [
                    'image' => $image !== '' ? $image : self::publicUrlForPath('img/kegiatan1.jpg'),
                    'title' => (string) ($item['title'] ?? ''),
                    'desc' => (string) (($item['desc'] ?? '') ?: ($item['summary'] ?? '')),
                    'link' => route('activities.show', ['type' => 'routine', 'id' => $pid]),
                ];
                if (count($fallback) >= 4) {
                    break;
                }
            }

            return $fallback !== [] ? $fallback : collect(self::defaultAttributes()['activities'])->map(function (array $row): array {
                return [
                    'image' => self::publicUrlForPath($row['image']),
                    'title' => $row['title'],
                    'desc' => $row['desc'],
                    'link' => $row['link'] !== '' ? $row['link'] : route('activities'),
                ];
            })->all();
        }

        return array_slice($out, 0, 4);
    }

    protected function resolvedUpcomingEvents(): array
    {
        $rows = is_array($this->upcoming_events) ? $this->upcoming_events : [];
        $out = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $rawDate = $row['date'] ?? '';
            $dt = self::tryParseDateTime($rawDate);
            $label = $dt ? $dt->translatedFormat('l, H:i') : (string) $rawDate;

            $out[] = [
                'title' => (string) ($row['title'] ?? ''),
                'date' => $label,
                'summary' => (string) ($row['summary'] ?? ''),
                'link' => (string) ($row['link'] ?? ''),
                'day' => $dt ? $dt->format('d') : '',
                'month' => $dt ? strtoupper($dt->translatedFormat('M')) : '',
            ];
        }

        if ($out === []) {
            $fallback = [];
            foreach (self::defaultAttributes()['upcoming_events'] as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $rawDate = $row['date'] ?? '';
                $dt = self::tryParseDateTime($rawDate);
                $label = $dt ? $dt->translatedFormat('l, H:i') : (string) $rawDate;

                $fallback[] = [
                    'title' => (string) ($row['title'] ?? ''),
                    'date' => $label,
                    'summary' => (string) ($row['summary'] ?? ''),
                    'link' => (string) ($row['link'] ?? ''),
                    'day' => $dt ? $dt->format('d') : '',
                    'month' => $dt ? strtoupper($dt->translatedFormat('M')) : '',
                ];
            }

            return $fallback;
        }

        return $out;
    }

    protected static function tryParseDateTime(mixed $value): ?Carbon
    {
        if ($value === null) {
            return null;
        }
        $s = trim((string) $value);
        if ($s === '') {
            return null;
        }
        try {
            return Carbon::parse($s);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @return list<string>
     */
    protected function resolvedMonthlyActivities(): array
    {
        $lines = is_array($this->monthly_activities) ? $this->monthly_activities : [];
        $flat = [];
        foreach ($lines as $line) {
            if (is_string($line) && $line !== '') {
                $flat[] = $line;
            } elseif (is_array($line) && isset($line['line']) && is_string($line['line']) && $line['line'] !== '') {
                $flat[] = $line['line'];
            }
        }

        return $flat !== [] ? $flat : self::defaultAttributes()['monthly_activities'];
    }

    public static function publicUrlForPath(string $path): string
    {
        return CmsStorage::publicUrl($path);
    }
}

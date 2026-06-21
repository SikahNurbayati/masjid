<?php

namespace App\ViewModels;

use App\Models\HomeAbout;
use App\Models\HomeActivitySection;
use App\Models\HomeConstructionHighlight;
use App\Models\HomeDonationPitch;
use App\Models\HomeEventSection;
use App\Models\HomeHero;
use App\Models\HomeOfficerRoster;
use App\Models\HomePageMedia;
use App\Models\HomeSupportSection;
use App\Models\SiteSettings;
use App\Support\CmsMediaPath;
use App\Support\CmsStorage;
use App\Support\DonationTotals;
use App\Support\MapEmbedUrl;
use App\Support\PublicPageCache;
use App\Support\VideoEmbedUrl;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

final class HomePublicView
{
    /**
     * @return array<string, mixed>
     */
    public static function data(): array
    {
        /** @var array<string, mixed> $payload */
        $payload = Cache::remember(
            PublicPageCache::homeViewKey(),
            PublicPageCache::HOME_VIEW_SECONDS,
            fn (): array => self::buildData()
        );

        return $payload;
    }

    /**
     * @return array<string, mixed>
     */
    protected static function buildData(): array
    {
        $hero = HomeHero::instance();
        $about = HomeAbout::instance();
        $officers = HomeOfficerRoster::instance();
        $actSection = HomeActivitySection::instance();
        $actSection->load('items');
        $support = HomeSupportSection::instance();
        $support->load('cards');
        $events = HomeEventSection::instance();
        $events->load('events');
        $construction = HomeConstructionHighlight::instance();
        $pitch = HomeDonationPitch::instance();
        $media = HomePageMedia::instance();

        $donationSummary = DonationTotals::cachedSummaryForHome();
        $constructionTotal = $donationSummary['construction'];
        $constructionGoal = max(1, (int) $construction->goal_amount);
        $constructionPercentRaw = $constructionTotal < 1
            ? 0.0
            : min(100.0, ($constructionTotal / $constructionGoal) * 100);
        $constructionPercentLabel = DonationTotals::formatProgressPercent($constructionPercentRaw);
        $constructionBarPercent = DonationTotals::progressBarWidthPercent($constructionPercentRaw, $constructionTotal);

        $site = SiteSettings::instance();

        return [
            'heroTitle' => $hero->hero_title,
            'heroSubtitle' => $hero->hero_subtitle,
            'heroBackgroundUrl' => CmsStorage::publicHeroBackgroundUrl($hero->hero_image),
            'heroKicker' => $hero->hero_kicker,
            'heroVerseTranslation' => $hero->hero_verse_translation,
            'heroVerseRef' => $hero->hero_verse_ref,
            'heroVerseArabic' => $hero->hero_verse_arabic,
            'heroCtaLabel' => $hero->hero_cta_label,
            'heroCtaUrl' => self::safeRoute($hero->hero_cta_route ?? 'profile'),

            'aboutKicker' => $about->kicker,
            'aboutTitle' => $about->title,
            'briefInfo' => $about->body,
            'aboutImages' => self::resolveAboutImages($about),
            'aboutCtaPrimaryLabel' => $about->cta_primary_label,
            'aboutCtaPrimaryUrl' => self::safeRoute($about->cta_primary_route ?? 'profile'),
            'aboutCtaSecondaryLabel' => $about->cta_secondary_label,
            'aboutCtaSecondaryUrl' => self::safeRoute($about->cta_secondary_route ?? 'donation'),

            'officersSectionKicker' => $officers->section_kicker,
            'officersSectionTitle' => $officers->section_title,
            'officersByPrayer' => self::resolveOfficers($officers->officers),

            'activitiesKicker' => $actSection->kicker,
            'activitiesHeading' => $actSection->heading,
            'activities' => $actSection->items->map(function ($item): array {
                $t = (string) ($item->activity_type ?? 'general');
                $typeLabel = match ($t) {
                    'routine' => 'Pengajian rutin',
                    'holiday' => 'Hari besar',
                    default => 'Umum',
                };

                return [
                    'image' => CmsStorage::publicUrl((string) ($item->image ?? '')),
                    'title' => (string) $item->title,
                    'desc' => (string) $item->description,
                    'type' => $t,
                    'typeLabel' => $typeLabel,
                    'link' => route('activities'),
                ];
            })->all(),

            'supportKicker' => self::nonEmpty($support->kicker, 'Butuh bantuan'),
            'supportHeading' => self::nonEmpty($support->heading, 'Dukung kami'),
            'supportImageUrl' => CmsStorage::publicUrl((string) ($support->side_image ?: 'img/about1.jpg')),
            'supportCards' => self::resolveSupportCards($support),

            'eventsKicker' => $events->kicker,
            'eventsHeading' => $events->heading,
            'eventsImageUrl' => CmsStorage::publicUrl((string) ($events->side_image ?: 'img/hero1.jpg')),
            'upcomingEvents' => $events->events->map(function ($e): array {
                $dt = $e->starts_at;
                if ($dt) {
                    $localized = $dt->copy()->locale('id');
                    $day = $localized->format('d');
                    $month = strtoupper($localized->translatedFormat('M'));
                    $label = $localized->translatedFormat('l, d M Y').', pkl. '.$localized->format('H:i');
                } else {
                    $day = '—';
                    $month = '';
                    $label = 'Jadwal & waktu menyusun';
                }

                return [
                    'title' => (string) $e->title,
                    'date' => $label,
                    'summary' => (string) ($e->summary ?? ''),
                    'day' => $day,
                    'month' => $month,
                ];
            })->all(),

            'constructionKicker' => $construction->kicker,
            'constructionHeading' => $construction->heading,
            'constructionTotalCaption' => $construction->total_caption,
            'monthlyConstructionAmount' => DonationTotals::formattedRupiahFromInt($constructionTotal),
            'constructionGoalAmountFormatted' => DonationTotals::formattedRupiahFromInt((int) $construction->goal_amount),
            'monthlyConstructionPercent' => $constructionPercentRaw,
            'monthlyConstructionPercentLabel' => $constructionPercentLabel,
            'monthlyConstructionBarPercent' => $constructionBarPercent,
            'constructionCtaLabel' => $construction->cta_label ?? 'Donasi',
            'constructionCtaUrl' => route('donation'),

            // Jadwal salat dimuat async via /api/prayer-times agar beranda tidak menunggu API eksternal.
            'prayerTimes' => null,

            'donationPitchKicker' => $pitch->kicker,
            'donationMotivationTitle' => $pitch->title,
            'donationMotivationText' => $pitch->body,
            'donateCtaPrimaryLabel' => $pitch->cta_primary_label,
            'donateCtaPrimaryUrl' => self::safeRoute($pitch->cta_primary_route ?? 'donation'),
            'donateCtaSecondaryLabel' => $pitch->cta_secondary_label,
            'donateCtaSecondaryUrl' => self::safeRoute($pitch->cta_secondary_route ?? 'contact'),
            'donorCount' => $donationSummary['donors'],
            'donationTotal' => DonationTotals::formattedRupiahFromInt($donationSummary['all']),

            'videoSectionTitle' => $media->video_section_title,
            'mapSectionTitle' => $media->map_section_title,
            'videoUrl' => VideoEmbedUrl::iframeSrcFromStoredUrl($media->video_url),
            'videoFileUrl' => self::resolveVideoFilePublicUrl($media->video_file),
            'videoEmbedHtml' => self::normalizedVideoEmbedHtml($media->video_embed_html),
            'mapUrl' => MapEmbedUrl::forIframe($site, $media->map_embed_url),
        ];
    }

    protected static function resolveVideoFilePublicUrl(mixed $stored): ?string
    {
        $path = CmsMediaPath::normalizeStoredPath($stored);

        return $path !== null ? CmsStorage::publicUrl($path) : null;
    }

    /**
     * Perbaiki iframe yang masih memakai link tonton YouTube (akan ditolak browser).
     */
    protected static function normalizedVideoEmbedHtml(?string $raw): ?string
    {
        if (! CmsMediaPath::hasEmbedHtml($raw)) {
            return null;
        }

        $html = trim((string) $raw);
        $out = preg_replace_callback(
            '#https?://(?:www\.|m\.)?youtube\.com/watch\?[^\s"\'<>]+#i',
            static fn (array $m): string => VideoEmbedUrl::iframeSrcFromStoredUrl($m[0]),
            $html
        );
        $out = preg_replace_callback(
            '#https?://youtu\.be/[^\s"\'<>]+#i',
            static fn (array $m): string => VideoEmbedUrl::iframeSrcFromStoredUrl($m[0]),
            is_string($out) ? $out : $html
        );
        $final = is_string($out) ? $out : $html;

        if (! preg_match('/\sloading=/i', $final)) {
            $final = preg_replace('/<iframe/i', '<iframe loading="lazy"', $final) ?? $final;
        }

        return $final;
    }

    protected static function safeRoute(string $name): string
    {
        return Route::has($name) ? route($name) : url('/');
    }

    protected static function nonEmpty(?string $value, string $fallback): string
    {
        $t = trim((string) $value);

        return $t !== '' ? $t : $fallback;
    }

    /**
     * @return list<array{image: string, title: string, desc: string, ctaLabel: string, ctaLink: string}>
     */
    protected static function resolveSupportCards(HomeSupportSection $support): array
    {
        $mapped = $support->cards->map(function ($card): array {
            $link = trim((string) ($card->cta_link ?? ''));

            return [
                'image' => CmsStorage::publicUrl((string) ($card->image ?? '')),
                'title' => (string) $card->title,
                'desc' => (string) $card->description,
                'ctaLabel' => (string) (($card->cta_label ?? '') ?: 'Donasi'),
                'ctaLink' => $link !== '' ? $link : route('donation'),
            ];
        })->all();

        if ($mapped !== []) {
            return $mapped;
        }

        return [
            [
                'image' => CmsStorage::publicUrl('img/kegiatan2.jpg'),
                'title' => 'Infaq',
                'desc' => 'Dukungan operasional masjid dan layanan jamaah.',
                'ctaLabel' => 'Donasi',
                'ctaLink' => route('donation'),
            ],
            [
                'image' => CmsStorage::publicUrl('img/kegiatan3.jpg'),
                'title' => 'Pembangunan',
                'desc' => 'Perbaikan & pengembangan fasilitas masjid.',
                'ctaLabel' => 'Donasi',
                'ctaLink' => route('donation'),
            ],
            [
                'image' => CmsStorage::publicUrl('img/kegiatan1.jpg'),
                'title' => 'Santunan Yatim',
                'desc' => 'Program santunan dan pembinaan anak yatim.',
                'ctaLabel' => 'Donasi',
                'ctaLink' => route('donation'),
            ],
        ];
    }

    /**
     * @return array<string, array{imam: string, muadzin: string}>
     */
    protected static function resolveOfficers(?array $src): array
    {
        $keys = ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'];
        $out = [];
        foreach ($keys as $key) {
            $pair = is_array($src) ? ($src[$key] ?? null) : null;
            $out[$key] = [
                'imam' => is_array($pair) ? (string) ($pair['imam'] ?? '-') : '-',
                'muadzin' => is_array($pair) ? (string) ($pair['muadzin'] ?? '-') : '-',
            ];
        }

        return $out;
    }

    /**
     * @return list<string>
     */
    protected static function resolveAboutImages(HomeAbout $about): array
    {
        $images = $about->about_images;
        if (! is_array($images) || $images === []) {
            return [
                asset('img/about1.jpg'),
                asset('img/about2.jpg'),
                asset('img/about3.jpg'),
            ];
        }

        return array_values(array_filter(array_map(
            fn (mixed $p): string => CmsStorage::publicUrl(is_string($p) ? $p : ''),
            $images
        )));
    }
}

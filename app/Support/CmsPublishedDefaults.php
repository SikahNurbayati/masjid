<?php

namespace App\Support;

use App\Models\ActivitiesPageContent;
use App\Models\DonationPageContent;
use App\Support\HomeBerandaSeedDefaults;
use App\Models\ProfilePageContent;
use App\Models\SiteSettings;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

/**
 * Konten bawaan website (sumber: database setelah disimpan admin, atau nilai awal model).
 * Dipakai untuk mengisi form konten manajemen dan mencegah field penting dikosongkan.
 */
final class CmsPublishedDefaults
{
    /**
     * @param  array<string, mixed>  $current
     * @param  array<string, mixed>  $defaults
     * @return array<string, mixed>
     */
    public static function mergeFormState(array $current, array $defaults): array
    {
        foreach ($defaults as $key => $defaultValue) {
            if (! array_key_exists($key, $current)) {
                $current[$key] = $defaultValue;

                continue;
            }

            $currentValue = $current[$key];

            if (self::isBlank($currentValue)) {
                $current[$key] = $defaultValue;

                continue;
            }

            if (is_array($currentValue) && is_array($defaultValue)) {
                if ($currentValue === [] && $defaultValue !== []) {
                    $current[$key] = $defaultValue;

                    continue;
                }

                if (! array_is_list($defaultValue)) {
                    $current[$key] = self::mergeFormState($currentValue, $defaultValue);
                }
            }
        }

        return $current;
    }

    /**
     * @param  array<string, mixed>  $state
     * @param  array<string, string>  $fields  dot-notation => label
     */
    public static function assertRequiredStrings(array $state, array $fields): void
    {
        $errors = [];

        foreach ($fields as $path => $label) {
            if (! self::filled(data_get($state, $path))) {
                $errors[$path] = "{$label} wajib diisi dan tidak boleh dikosongkan.";
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    /**
     * @param  array<string, mixed>  $state
     * @param  array<string, array{min: int, label: string}>  $repeaters
     */
    public static function assertRequiredRepeaters(array $state, array $repeaters): void
    {
        $errors = [];

        foreach ($repeaters as $path => $config) {
            $items = data_get($state, $path);
            $min = (int) ($config['min'] ?? 1);
            $label = (string) ($config['label'] ?? $path);
            $count = is_array($items)
                ? count(array_filter($items, function (mixed $row): bool {
                    if (is_string($row)) {
                        return self::filled($row);
                    }

                    if (! is_array($row)) {
                        return false;
                    }

                    return collect($row)->contains(fn (mixed $v): bool => self::filled($v));
                }))
                : 0;

            if ($count < $min) {
                $errors[$path] = "{$label} minimal harus memiliki {$min} item.";
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public static function berandaFormDefaults(): array
    {
        $d = HomeBerandaSeedDefaults::attributes();

        return [
            'hero_kicker' => $d['hero_kicker'],
            'hero_subtitle' => $d['hero_subtitle'],
            'hero_image' => $d['hero_image'],
            'hero_verse_translation' => $d['hero_verse_translation'],
            'hero_verse_ref' => $d['hero_verse_ref'],
            'hero_verse_arabic' => $d['hero_verse_arabic'],
            'hero_title' => $d['hero_title'],
            'hero_cta_label' => $d['hero_cta_label'],
            'hero_cta_route' => 'profile',

            'about_kicker' => 'Tentang masjid',
            'about_title' => $d['about_title'],
            'about_body' => $d['about_body'],
            'about_images' => $d['about_images'],
            'about_cta_primary_label' => 'Selengkapnya',
            'about_cta_primary_route' => 'profile',
            'about_cta_secondary_label' => 'Donasi',
            'about_cta_secondary_route' => 'donation',

            'officers_section_kicker' => 'Harian',
            'officers_section_title' => 'Petugas Harian',
            'officers' => $d['officers'],

            'activities_kicker' => $d['activities_kicker'],
            'activities_heading' => $d['activities_heading'],
            'activities' => collect($d['activities'])->map(fn (array $row): array => [
                'activity_type' => 'general',
                'image' => (string) ($row['image'] ?? ''),
                'title' => (string) ($row['title'] ?? ''),
                'description' => (string) ($row['desc'] ?? ''),
            ])->values()->all(),

            'support_kicker' => $d['support_kicker'],
            'support_heading' => $d['support_heading'],
            'support_image' => $d['support_image'],
            'support_cards' => collect($d['support_cards'])->map(fn (array $row): array => [
                'image' => (string) ($row['image'] ?? ''),
                'title' => (string) ($row['title'] ?? ''),
                'description' => (string) ($row['desc'] ?? ''),
                'cta_label' => (string) ($row['cta_label'] ?? 'Donasi'),
                'cta_link' => (string) ($row['cta_link'] ?? ''),
            ])->values()->all(),

            'events_kicker' => $d['events_kicker'],
            'events_heading' => $d['events_heading'],
            'events_image' => $d['events_image'],
            'upcoming_events' => collect($d['upcoming_events'])->map(fn (array $row): array => [
                'title' => (string) ($row['title'] ?? ''),
                'starts_at' => (string) ($row['date'] ?? ''),
                'summary' => (string) ($row['summary'] ?? ''),
            ])->values()->all(),

            'construction_kicker' => 'Donasi pembangunan',
            'construction_heading' => 'Progres Donasi Pembangunan',
            'construction_total_caption' => 'Total donasi pembangunan yang telah terkumpul.',
            'construction_goal_amount' => 500_000_000,
            'construction_cta_label' => 'Donasi',

            'donation_pitch_kicker' => 'Donasi',
            'donation_pitch_title' => $d['donation_motivation_title'],
            'donation_pitch_body' => $d['donation_motivation_text'],
            'donation_cta_primary_label' => 'Donasi sekarang',
            'donation_cta_primary_route' => 'donation',
            'donation_cta_secondary_label' => 'Tanya admin',
            'donation_cta_secondary_route' => 'contact',

            'video_section_title' => 'Video desain & progres',
            'video_url' => $d['video_url'],
            'video_file' => null,
            'video_embed_html' => $d['video_embed_html'],
            'map_section_title' => 'Lokasi masjid',
            'map_embed_url' => $d['map_url'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function berandaRequiredStringFields(): array
    {
        return [
            'hero_kicker' => 'Welcome (teks kecil)',
            'hero_subtitle' => 'Deskripsi singkat hero',
            'hero_verse_translation' => 'Arti / terjemahan dalil',
            'hero_verse_ref' => 'Referensi dalil',
            'hero_verse_arabic' => 'Dalil (Arab)',
            'hero_title' => 'Teks selamat datang',
            'hero_cta_label' => 'Label tombol CTA hero',
            'about_kicker' => 'Teks kecil tentang masjid',
            'about_title' => 'Judul tentang masjid',
            'about_body' => 'Isi tentang masjid',
            'about_cta_primary_label' => 'Label CTA utama tentang masjid',
            'about_cta_secondary_label' => 'Label CTA sekunder tentang masjid',
            'officers_section_kicker' => 'Kicker petugas harian',
            'officers_section_title' => 'Judul petugas harian',
            'activities_kicker' => 'Kicker kegiatan',
            'activities_heading' => 'Judul kegiatan',
            'support_kicker' => 'Kicker support us',
            'support_heading' => 'Judul support us',
            'events_kicker' => 'Kicker kegiatan terdekat',
            'events_heading' => 'Judul kegiatan terdekat',
            'construction_kicker' => 'Kicker progres pembangunan',
            'construction_heading' => 'Judul progres pembangunan',
            'construction_total_caption' => 'Teks di bawah nominal pembangunan',
            'construction_cta_label' => 'Label CTA pembangunan',
            'donation_pitch_kicker' => 'Kicker ajakan donasi',
            'donation_pitch_title' => 'Judul ajakan donasi',
            'donation_pitch_body' => 'Teks ajakan donasi',
            'donation_cta_primary_label' => 'Label tombol donasi utama',
            'donation_cta_secondary_label' => 'Label tombol donasi sekunder',
            'video_section_title' => 'Judul blok video',
            'video_url' => 'URL video',
            'map_section_title' => 'Judul blok peta',
            'map_embed_url' => 'URL embed peta',
        ];
    }

    /**
     * @return array<string, array{min: int, label: string}>
     */
    public static function berandaRequiredRepeaters(): array
    {
        return [
            'activities' => ['min' => 1, 'label' => 'Daftar kegiatan beranda'],
            'support_cards' => ['min' => 1, 'label' => 'Kartu support us'],
            'upcoming_events' => ['min' => 1, 'label' => 'Agenda kegiatan terdekat'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function profileFormDefaults(): array
    {
        $d = ProfilePageContent::defaultAttributes();

        return [
            ...$d,
            'missions' => collect($d['missions'] ?? [])
                ->filter(fn ($m): bool => is_string($m) && $m !== '')
                ->values()
                ->all(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function profileRequiredStringFields(): array
    {
        return [
            'hero_kicker' => 'Kicker hero profil',
            'mosque_name' => 'Nama masjid',
            'address_short' => 'Alamat singkat',
            'history_story_kicker' => 'Kicker sejarah',
            'history_section_title' => 'Judul blok sejarah',
            'history_summary_card_title' => 'Judul kartu ringkasan sejarah',
            'history_timeline_card_title' => 'Judul kartu timeline sejarah',
            'history' => 'Teks ringkasan sejarah',
            'vision_section_kicker' => 'Kicker visi & misi',
            'vision_section_title' => 'Judul visi & misi',
            'vision' => 'Visi',
            'vision_note' => 'Catatan visi',
            'structure_section_kicker' => 'Kicker struktur organisasi',
            'structure_section_title' => 'Judul struktur organisasi',
            'structure_subnote' => 'Penjelasan struktur organisasi',
        ];
    }

    /**
     * @return array<string, array{min: int, label: string}>
     */
    public static function profileRequiredRepeaters(): array
    {
        return [
            'history_timeline' => ['min' => 1, 'label' => 'Timeline sejarah'],
            'missions' => ['min' => 1, 'label' => 'Poin misi'],
            'structure' => ['min' => 1, 'label' => 'Struktur organisasi'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function activitiesFormDefaults(): array
    {
        return ActivitiesPageContent::defaultAttributes();
    }

    /**
     * @return array<string, string>
     */
    public static function activitiesRequiredStringFields(): array
    {
        return [
            'page_kicker' => 'Kicker halaman kegiatan',
            'page_title' => 'Judul halaman kegiatan',
            'routine_description' => 'Deskripsi halaman kegiatan',
            'routine_tab_label' => 'Label tab pengajian rutin',
            'holiday_tab_label' => 'Label tab hari besar',
        ];
    }

    /**
     * @return array<string, array{min: int, label: string}>
     */
    public static function activitiesRequiredRepeaters(): array
    {
        return [
            'routine_programs' => ['min' => 1, 'label' => 'Program pengajian rutin'],
            'holiday_events' => ['min' => 1, 'label' => 'Acara hari besar'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function donationFormDefaults(): array
    {
        return DonationPageContent::defaultAttributes();
    }

    /**
     * @return array<string, string>
     */
    public static function donationRequiredStringFields(): array
    {
        return [
            'page_title' => 'Judul halaman donasi',
            'intro_kicker' => 'Kicker panel pengantar',
            'intro_title' => 'Judul panel pengantar',
            'intro_lead' => 'Paragraf pengantar donasi',
            'intro_mini_payment_label' => 'Label info pembayaran',
            'intro_mini_payment_value' => 'Nilai info pembayaran',
            'intro_mini_confirm_label' => 'Label info konfirmasi',
            'intro_mini_confirm_value' => 'Nilai info konfirmasi',
            'form_kicker' => 'Kicker form donasi',
            'form_title' => 'Judul form donasi',
            'payment_section_kicker' => 'Kicker metode pembayaran',
            'payment_section_title' => 'Judul metode pembayaran',
        ];
    }

    /**
     * @return array<string, array{min: int, label: string}>
     */
    public static function donationRequiredRepeaters(): array
    {
        return [
            'categories' => ['min' => 1, 'label' => 'Kategori donasi'],
            'payment_methods' => ['min' => 1, 'label' => 'Metode pembayaran'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function siteSettingsFormDefaults(): array
    {
        return SiteSettings::defaultAttributes();
    }

    /**
     * @return array<string, string>
     */
    public static function siteSettingsRequiredStringFields(): array
    {
        return [
            'brand_primary' => 'Brand (kata 1)',
            'brand_secondary' => 'Brand (kata 2)',
            'phone' => 'Telepon / WhatsApp',
            'email' => 'Email',
            'address_short' => 'Alamat singkat',
            'address_full' => 'Alamat lengkap',
            'map_url' => 'URL embed peta',
            'footer_tagline' => 'Tagline footer',
        ];
    }

    /**
     * @return array<string, array{min: int, label: string}>
     */
    public static function siteSettingsRequiredRepeaters(): array
    {
        return [
            'main_navigation' => ['min' => 1, 'label' => 'Item menu navigasi'],
            'page_headers' => ['min' => 1, 'label' => 'Header per halaman'],
        ];
    }

    /**
     * @param  array<int, mixed>  $navigation
     */
    public static function assertNavigationItems(array $navigation): void
    {
        $errors = [];
        $routes = [];

        foreach ($navigation as $index => $row) {
            if (! is_array($row)) {
                continue;
            }

            $route = trim((string) ($row['route'] ?? ''));

            if (! self::filled($row['route'] ?? null)) {
                $errors["main_navigation.{$index}.route"] = 'Halaman menu navigasi wajib dipilih.';
            } elseif (in_array($route, $routes, true)) {
                $errors["main_navigation.{$index}.route"] = 'Halaman ini sudah dipakai di menu lain.';
            } else {
                $routes[] = $route;
            }

            if (! self::filled($row['label'] ?? null)) {
                $errors["main_navigation.{$index}.label"] = 'Teks tampil menu navigasi wajib diisi.';
            }

            if ($route !== '' && ! array_key_exists($route, SiteSettings::mainNavigationRouteOptions())) {
                $errors["main_navigation.{$index}.route"] = 'Halaman menu tidak valid.';
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    public static function filled(mixed $value): bool
    {
        if ($value === null) {
            return false;
        }

        if (is_string($value)) {
            return trim($value) !== '';
        }

        if (is_numeric($value)) {
            return true;
        }

        if (is_array($value)) {
            return $value !== [];
        }

        return true;
    }

    private static function isBlank(mixed $value): bool
    {
        if ($value === null) {
            return true;
        }

        if (is_string($value)) {
            return trim($value) === '';
        }

        if (is_array($value)) {
            return $value === [];
        }

        return false;
    }
}

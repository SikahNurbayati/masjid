<?php

namespace App\Support;

/**
 * Nilai bawaan form beranda (bukan sumber data runtime; beranda aktif pakai tabel section terpisah).
 */
final class HomeBerandaSeedDefaults
{
    /**
     * @return array<string, mixed>
     */
    public static function attributes(): array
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
}

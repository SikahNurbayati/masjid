<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('site_settings', 'phone')) {
                $table->string('phone')->nullable()->after('logo_path');
            }
            if (! Schema::hasColumn('site_settings', 'email')) {
                $table->string('email')->nullable()->after('phone');
            }
            if (! Schema::hasColumn('site_settings', 'address_short')) {
                $table->string('address_short')->nullable()->after('email');
            }
            if (! Schema::hasColumn('site_settings', 'address_full')) {
                $table->text('address_full')->nullable()->after('address_short');
            }
            if (! Schema::hasColumn('site_settings', 'map_url')) {
                $table->string('map_url')->nullable()->after('address_full');
            }
            if (! Schema::hasColumn('site_settings', 'footer_tagline')) {
                $table->string('footer_tagline')->nullable()->after('map_url');
            }
            if (! Schema::hasColumn('site_settings', 'main_navigation')) {
                $table->json('main_navigation')->nullable()->after('footer_tagline');
            }
            if (! Schema::hasColumn('site_settings', 'arisma_whatsapp')) {
                $table->string('arisma_whatsapp')->nullable()->after('main_navigation');
            }
            if (! Schema::hasColumn('site_settings', 'arisma_email')) {
                $table->string('arisma_email')->nullable()->after('arisma_whatsapp');
            }
        });

        Schema::create('home_heroes', function (Blueprint $table) {
            $table->id();
            $table->string('hero_kicker')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_image')->nullable();
            $table->text('hero_verse_translation')->nullable();
            $table->string('hero_verse_ref')->nullable();
            $table->text('hero_verse_arabic')->nullable();
            $table->string('hero_title')->nullable();
            $table->string('hero_cta_label')->nullable();
            $table->string('hero_cta_route')->nullable();
            $table->timestamps();
        });

        Schema::create('home_abouts', function (Blueprint $table) {
            $table->id();
            $table->string('kicker')->nullable();
            $table->string('title')->nullable();
            $table->text('body')->nullable();
            $table->json('about_images')->nullable();
            $table->string('cta_primary_label')->nullable();
            $table->string('cta_primary_route')->nullable();
            $table->string('cta_secondary_label')->nullable();
            $table->string('cta_secondary_route')->nullable();
            $table->timestamps();
        });

        Schema::create('home_officer_rosters', function (Blueprint $table) {
            $table->id();
            $table->string('section_kicker')->nullable();
            $table->string('section_title')->nullable();
            $table->json('officers')->nullable();
            $table->timestamps();
        });

        Schema::create('home_activity_sections', function (Blueprint $table) {
            $table->id();
            $table->string('kicker')->nullable();
            $table->string('heading')->nullable();
            $table->timestamps();
        });

        Schema::create('home_activity_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_activity_section_id')->constrained('home_activity_sections')->cascadeOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('activity_type')->nullable();
            $table->string('image')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('home_support_sections', function (Blueprint $table) {
            $table->id();
            $table->string('kicker')->nullable();
            $table->string('heading')->nullable();
            $table->string('side_image')->nullable();
            $table->timestamps();
        });

        Schema::create('home_support_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_support_section_id')->constrained('home_support_sections')->cascadeOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('image')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('cta_label')->nullable();
            $table->string('cta_link')->nullable();
            $table->timestamps();
        });

        Schema::create('home_event_sections', function (Blueprint $table) {
            $table->id();
            $table->string('kicker')->nullable();
            $table->string('heading')->nullable();
            $table->string('side_image')->nullable();
            $table->timestamps();
        });

        Schema::create('home_upcoming_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_event_section_id')->constrained('home_event_sections')->cascadeOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('title')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->text('summary')->nullable();
            $table->timestamps();
        });

        Schema::create('home_construction_highlights', function (Blueprint $table) {
            $table->id();
            $table->string('kicker')->nullable();
            $table->string('heading')->nullable();
            $table->text('total_caption')->nullable();
            $table->unsignedBigInteger('goal_amount')->default(500_000_000);
            $table->string('cta_label')->nullable();
            $table->timestamps();
        });

        Schema::create('home_donation_pitches', function (Blueprint $table) {
            $table->id();
            $table->string('kicker')->nullable();
            $table->string('title')->nullable();
            $table->text('body')->nullable();
            $table->string('cta_primary_label')->nullable();
            $table->string('cta_primary_route')->nullable();
            $table->string('cta_secondary_label')->nullable();
            $table->string('cta_secondary_route')->nullable();
            $table->timestamps();
        });

        Schema::create('home_page_media', function (Blueprint $table) {
            $table->id();
            $table->string('video_section_title')->nullable();
            $table->string('video_url')->nullable();
            $table->string('video_file')->nullable();
            $table->text('video_embed_html')->nullable();
            $table->string('map_section_title')->nullable();
            $table->string('map_embed_url')->nullable();
            $table->timestamps();
        });

        $this->seedDefaultsFromLegacy();
    }

    public function down(): void
    {
        Schema::dropIfExists('home_page_media');
        Schema::dropIfExists('home_donation_pitches');
        Schema::dropIfExists('home_construction_highlights');
        Schema::dropIfExists('home_upcoming_events');
        Schema::dropIfExists('home_event_sections');
        Schema::dropIfExists('home_support_cards');
        Schema::dropIfExists('home_support_sections');
        Schema::dropIfExists('home_activity_items');
        Schema::dropIfExists('home_activity_sections');
        Schema::dropIfExists('home_officer_rosters');
        Schema::dropIfExists('home_abouts');
        Schema::dropIfExists('home_heroes');

        Schema::table('site_settings', function (Blueprint $table) {
            foreach ([
                'phone', 'email', 'address_short', 'address_full', 'map_url',
                'footer_tagline', 'main_navigation', 'arisma_whatsapp', 'arisma_email',
            ] as $col) {
                if (Schema::hasColumn('site_settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }

    protected function seedDefaultsFromLegacy(): void
    {
        $legacy = Schema::hasTable('home_page_contents')
            ? DB::table('home_page_contents')->orderBy('id')->first()
            : null;
        $now = now();

        $defaultNav = [
            ['route' => 'home', 'label' => 'Beranda'],
            ['route' => 'profile', 'label' => 'Tentang masjid'],
            ['route' => 'activities', 'label' => 'Kegiatan'],
            ['route' => 'contact', 'label' => 'Kontak'],
            ['route' => 'donation', 'label' => 'Donasi'],
        ];

        foreach (DB::table('site_settings')->orderBy('id')->get() as $row) {
            $patch = [];
            if (empty($row->main_navigation)) {
                $patch['main_navigation'] = json_encode($defaultNav);
            }
            if (empty($row->footer_tagline)) {
                $patch['footer_tagline'] = 'Informasi kegiatan, donasi, dan layanan jamaah—dengan tampilan yang ringan dan mudah dibaca.';
            }
            if ($patch !== []) {
                DB::table('site_settings')->where('id', $row->id)->update($patch);
            }
        }

        if (! DB::table('home_heroes')->exists()) {
            DB::table('home_heroes')->insert([
                'hero_kicker' => $legacy?->hero_kicker ?? 'Welcome',
                'hero_subtitle' => $legacy?->hero_subtitle ?? 'Pusat ibadah, kajian, dan kegiatan sosial umat.',
                'hero_image' => $legacy?->hero_image,
                'hero_verse_translation' => $legacy?->hero_verse_translation ?? '“Dan Allah mengundang ke Darussalam (surga).”',
                'hero_verse_ref' => $legacy?->hero_verse_ref ?? 'Yunus: 25',
                'hero_verse_arabic' => $legacy?->hero_verse_arabic ?? 'وَاللَّهُ يَدْعُو إِلَىٰ دَارِ السَّلَامِ',
                'hero_title' => $legacy?->hero_title ?? 'Selamat Datang di Masjid Jami Arrahmah',
                'hero_cta_label' => $legacy?->hero_cta_label ?? 'Kenali kami',
                'hero_cta_route' => 'profile',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if (! DB::table('home_abouts')->exists()) {
            $aboutImages = $legacy && isset($legacy->about_images) ? json_decode($legacy->about_images, true) : null;
            DB::table('home_abouts')->insert([
                'kicker' => 'Tentang masjid',
                'title' => $legacy?->about_title ?? 'Tentang Masjid',
                'body' => $legacy?->about_body ?? 'Masjid Jami Arrahmah bukan sekadar tempat bersujud, melainkan pusat peradaban dan syiar Islam di lingkungan setempat.',
                'about_images' => json_encode(is_array($aboutImages) ? $aboutImages : null),
                'cta_primary_label' => 'Selengkapnya',
                'cta_primary_route' => 'profile',
                'cta_secondary_label' => 'Donasi',
                'cta_secondary_route' => 'donation',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if (! DB::table('home_officer_rosters')->exists()) {
            $officers = $legacy && isset($legacy->officers) ? json_decode($legacy->officers, true) : null;
            DB::table('home_officer_rosters')->insert([
                'section_kicker' => 'Harian',
                'section_title' => 'Petugas Harian',
                'officers' => json_encode(is_array($officers) ? $officers : [
                    'subuh' => ['imam' => 'Ust. Ahmad', 'muadzin' => 'Bpk. Fajar'],
                    'dzuhur' => ['imam' => 'Ust. Yusuf', 'muadzin' => 'Sdr. Hendra'],
                    'ashar' => ['imam' => 'Ust. Ali', 'muadzin' => 'Bpk. Salim'],
                    'maghrib' => ['imam' => 'Ust. Hamzah', 'muadzin' => 'Sdr. Rafi'],
                    'isya' => ['imam' => 'Ust. Salman', 'muadzin' => 'Bpk. Naufal'],
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if (! DB::table('home_activity_sections')->exists()) {
            $actSectionId = DB::table('home_activity_sections')->insertGetId([
                'kicker' => $legacy?->activities_kicker ?? 'Kegiatan',
                'heading' => $legacy?->activities_heading ?? 'Kegiatan Kami',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $activities = $legacy && isset($legacy->activities) ? json_decode($legacy->activities, true) : [];
            $order = 0;
            if (is_array($activities)) {
                foreach ($activities as $row) {
                    if (! is_array($row)) {
                        continue;
                    }
                    $type = (string) ($row['type'] ?? $row['source_type'] ?? 'umum');
                    if ($type === '') {
                        $type = 'umum';
                    }
                    DB::table('home_activity_items')->insert([
                        'home_activity_section_id' => $actSectionId,
                        'sort_order' => $order++,
                        'activity_type' => $type,
                        'image' => (string) ($row['image'] ?? ''),
                        'title' => (string) ($row['title'] ?? ''),
                        'description' => (string) ($row['desc'] ?? ''),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }

        if (! DB::table('home_support_sections')->exists()) {
            $supId = DB::table('home_support_sections')->insertGetId([
                'kicker' => $legacy?->support_kicker ?? 'Butuh bantuan',
                'heading' => $legacy?->support_heading ?? 'Dukung kami',
                'side_image' => $legacy?->support_image ?? 'img/about1.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $cards = $legacy && isset($legacy->support_cards) ? json_decode($legacy->support_cards, true) : [];
            if (is_array($cards)) {
                $o = 0;
                foreach ($cards as $c) {
                    if (! is_array($c)) {
                        continue;
                    }
                    DB::table('home_support_cards')->insert([
                        'home_support_section_id' => $supId,
                        'sort_order' => $o++,
                        'image' => (string) ($c['image'] ?? ''),
                        'title' => (string) ($c['title'] ?? ''),
                        'description' => (string) ($c['desc'] ?? ''),
                        'cta_label' => (string) ($c['cta_label'] ?? 'Donasi'),
                        'cta_link' => (string) ($c['cta_link'] ?? ''),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }

        if (! DB::table('home_event_sections')->exists()) {
            $evId = DB::table('home_event_sections')->insertGetId([
                'kicker' => $legacy?->events_kicker ?? 'Agenda',
                'heading' => $legacy?->events_heading ?? 'Kegiatan terdekat',
                'side_image' => $legacy?->events_image ?? 'img/hero1.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $evs = $legacy && isset($legacy->upcoming_events) ? json_decode($legacy->upcoming_events, true) : [];
            if (is_array($evs)) {
                $o = 0;
                foreach ($evs as $e) {
                    if (! is_array($e)) {
                        continue;
                    }
                    $raw = $e['date'] ?? null;
                    $starts = null;
                    if (is_string($raw) && $raw !== '') {
                        try {
                            $starts = Carbon::parse($raw);
                        } catch (Throwable) {
                            $starts = null;
                        }
                    }
                    DB::table('home_upcoming_events')->insert([
                        'home_event_section_id' => $evId,
                        'sort_order' => $o++,
                        'title' => (string) ($e['title'] ?? ''),
                        'starts_at' => $starts,
                        'summary' => (string) ($e['summary'] ?? ''),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }

        if (! DB::table('home_construction_highlights')->exists()) {
            DB::table('home_construction_highlights')->insert([
                'kicker' => 'Donasi pembangunan',
                'heading' => 'Progres Donasi Pembangunan',
                'total_caption' => 'Total donasi pembangunan yang telah terkumpul.',
                'goal_amount' => 500_000_000,
                'cta_label' => 'Donasi',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if (! DB::table('home_donation_pitches')->exists()) {
            DB::table('home_donation_pitches')->insert([
                'kicker' => 'Donasi',
                'title' => $legacy?->donation_motivation_title ?? 'Sedekah Jariyah untuk Pembangunan Masjid',
                'body' => $legacy?->donation_motivation_text ?? 'Dukungan Anda akan menjadi amal yang terus mengalir pahalanya.',
                'cta_primary_label' => 'Donasi sekarang',
                'cta_primary_route' => 'donation',
                'cta_secondary_label' => 'Tanya admin',
                'cta_secondary_route' => 'contact',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if (! DB::table('home_page_media')->exists()) {
            DB::table('home_page_media')->insert([
                'video_section_title' => 'Video desain & progres',
                'video_url' => $legacy?->video_url ?? 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'video_file' => null,
                'video_embed_html' => $legacy?->video_embed_html,
                'map_section_title' => 'Lokasi masjid',
                'map_embed_url' => $legacy?->map_url ?? 'https://maps.google.com/maps?q=-6.200000,106.816666&z=15&output=embed',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
};

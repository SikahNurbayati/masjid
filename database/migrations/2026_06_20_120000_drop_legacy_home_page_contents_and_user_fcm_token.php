<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('home_page_contents')) {
            Schema::drop('home_page_contents');
        }

        if (Schema::hasColumn('users', 'fcm_token')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('fcm_token');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('home_page_contents')) {
            Schema::create('home_page_contents', function (Blueprint $table) {
                $table->id();
                $table->string('hero_title')->nullable();
                $table->text('hero_subtitle')->nullable();
                $table->string('hero_image')->nullable();
                $table->string('hero_kicker')->nullable();
                $table->text('hero_verse_translation')->nullable();
                $table->string('hero_verse_ref')->nullable();
                $table->text('hero_verse_arabic')->nullable();
                $table->string('hero_cta_label')->nullable();
                $table->string('about_title')->nullable();
                $table->text('about_body')->nullable();
                $table->json('about_images')->nullable();
                $table->json('officers')->nullable();
                $table->json('activities')->nullable();
                $table->json('upcoming_events')->nullable();
                $table->string('monthly_construction_amount')->nullable();
                $table->unsignedTinyInteger('monthly_construction_percent')->nullable();
                $table->json('monthly_activities')->nullable();
                $table->string('donation_motivation_title')->nullable();
                $table->text('donation_motivation_text')->nullable();
                $table->unsignedInteger('donor_count')->nullable();
                $table->string('donation_total')->nullable();
                $table->string('video_url')->nullable();
                $table->text('map_url')->nullable();
                $table->text('video_embed_html')->nullable();
                $table->string('activities_kicker')->nullable();
                $table->string('activities_heading')->nullable();
                $table->string('events_kicker')->nullable();
                $table->string('events_heading')->nullable();
                $table->string('events_image')->nullable();
                $table->string('support_kicker')->nullable();
                $table->string('support_heading')->nullable();
                $table->string('support_image')->nullable();
                $table->json('support_cards')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('users', 'fcm_token')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('fcm_token')->nullable()->after('remember_token');
            });
        }
    }
};

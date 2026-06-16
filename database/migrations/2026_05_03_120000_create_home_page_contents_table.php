<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('about_title')->nullable();
            $table->text('about_body')->nullable();
            $table->json('about_images')->nullable();
            $table->json('officers')->nullable();
            $table->json('activities')->nullable();
            $table->json('upcoming_events')->nullable();
            $table->string('monthly_construction_amount')->nullable();
            $table->unsignedTinyInteger('monthly_construction_percent')->default(0);
            $table->json('monthly_activities')->nullable();
            $table->string('donation_motivation_title')->nullable();
            $table->text('donation_motivation_text')->nullable();
            $table->unsignedInteger('donor_count')->default(0);
            $table->string('donation_total')->nullable();
            $table->string('video_url')->nullable();
            $table->string('map_url')->nullable();
            $table->text('video_embed_html')->nullable();
            $table->string('activities_kicker')->nullable();
            $table->string('activities_heading')->nullable();
            $table->string('events_kicker')->nullable();
            $table->string('events_heading')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_page_contents');
    }
};

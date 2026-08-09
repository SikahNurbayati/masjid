<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('holiday_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activities_page_content_id')
                ->constrained('activities_page_contents')
                ->restrictOnDelete();

            // Identitas dari data JSON lama.
            $table->string('legacy_id')->unique();
            $table->string('slug')->unique();

            // Informasi utama hari besar.
            $table->string('title');
            $table->date('event_date')->nullable();
            $table->unsignedSmallInteger('event_year')->nullable();
            $table->text('summary')->nullable();

            // Galeri dan cover tetap menggunakan path storage lama.
            $table->string('cover_image')->nullable();
            $table->json('images')->nullable();

            // Pengaturan penayangan.
            $table->boolean('show_on_homepage')->default(false);
            $table->boolean('push_reminder_enabled')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            // Salinan objek JSON lama untuk audit dan pemulihan data.
            $table->json('legacy_payload')->nullable();

            $table->timestamps();

            $table->index(['is_active', 'show_on_homepage']);
            $table->index(['is_active', 'push_reminder_enabled']);
            $table->index(['is_active', 'event_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('holiday_events');
    }
};
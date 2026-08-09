<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routine_activities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activities_page_content_id')
                ->constrained('activities_page_contents')
                ->restrictOnDelete();

            // Identitas dari data JSON lama.
            $table->string('legacy_id')->unique();
            $table->string('slug')->unique();

            // Informasi utama kegiatan.
            $table->string('title');
            $table->unsignedSmallInteger('day_of_week')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();

            // Teks jadwal lama tetap disimpan selama proses transisi.
            $table->string('schedule_label')->nullable();

            $table->string('speaker')->nullable();
            $table->text('description')->nullable();

            // Galeri dan cover tetap menggunakan path storage lama.
            $table->string('cover_image')->nullable();
            $table->json('images')->nullable();

            // Pengaturan penayangan dan notifikasi.
            $table->boolean('show_on_homepage')->default(false);
            $table->boolean('push_reminder_enabled')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            // Salinan objek JSON lama untuk audit dan pemulihan data.
            $table->json('legacy_payload')->nullable();

            $table->timestamps();

            $table->index(['is_active', 'show_on_homepage']);
            $table->index(['is_active', 'push_reminder_enabled']);
            $table->index(['day_of_week', 'start_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routine_activities');
    }
};
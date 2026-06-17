<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('home_page_media') && Schema::hasColumn('home_page_media', 'map_embed_url')) {
            Schema::table('home_page_media', function (Blueprint $table) {
                $table->text('map_embed_url')->nullable()->change();
            });
        }

        if (Schema::hasTable('site_settings') && Schema::hasColumn('site_settings', 'map_url')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->text('map_url')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('home_page_media') && Schema::hasColumn('home_page_media', 'map_embed_url')) {
            Schema::table('home_page_media', function (Blueprint $table) {
                $table->string('map_embed_url')->nullable()->change();
            });
        }

        if (Schema::hasTable('site_settings') && Schema::hasColumn('site_settings', 'map_url')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->string('map_url')->nullable()->change();
            });
        }
    }
};

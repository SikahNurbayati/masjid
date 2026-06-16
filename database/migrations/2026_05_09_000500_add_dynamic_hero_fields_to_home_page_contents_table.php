<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_page_contents', function (Blueprint $table) {
            $table->string('hero_kicker')->nullable()->after('hero_image');
            $table->text('hero_verse_translation')->nullable()->after('hero_kicker');
            $table->string('hero_verse_ref')->nullable()->after('hero_verse_translation');
            $table->text('hero_verse_arabic')->nullable()->after('hero_verse_ref');
            $table->string('hero_cta_label')->nullable()->after('hero_verse_arabic');
        });
    }

    public function down(): void
    {
        Schema::table('home_page_contents', function (Blueprint $table) {
            $table->dropColumn([
                'hero_kicker',
                'hero_verse_translation',
                'hero_verse_ref',
                'hero_verse_arabic',
                'hero_cta_label',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profile_page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('hero_image')->nullable();
            $table->string('hero_kicker')->nullable();
            $table->string('mosque_name')->nullable();
            $table->string('address_short')->nullable();
            $table->text('history')->nullable();
            $table->json('history_timeline')->nullable();
            $table->string('history_story_kicker')->nullable();
            $table->string('history_section_title')->nullable();
            $table->string('history_summary_card_title')->nullable();
            $table->string('history_timeline_card_title')->nullable();
            $table->text('vision')->nullable();
            $table->text('vision_note')->nullable();
            $table->json('missions')->nullable();
            $table->string('vision_section_kicker')->nullable();
            $table->string('vision_section_title')->nullable();
            $table->json('structure')->nullable();
            $table->string('structure_section_kicker')->nullable();
            $table->string('structure_section_title')->nullable();
            $table->text('structure_subnote')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_page_contents');
    }
};

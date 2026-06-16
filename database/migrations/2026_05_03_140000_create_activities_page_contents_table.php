<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities_page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('page_kicker')->nullable();
            $table->string('page_title')->nullable();
            $table->text('routine_description')->nullable();
            $table->string('routine_tab_label')->nullable();
            $table->string('holiday_tab_label')->nullable();
            $table->json('routine_programs')->nullable();
            $table->json('holiday_events')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities_page_contents');
    }
};

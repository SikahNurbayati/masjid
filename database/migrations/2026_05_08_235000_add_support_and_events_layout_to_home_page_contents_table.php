<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_page_contents', function (Blueprint $table) {
            $table->string('support_kicker')->nullable()->after('events_heading');
            $table->string('support_heading')->nullable()->after('support_kicker');
            $table->string('support_image')->nullable()->after('support_heading');
            $table->json('support_cards')->nullable()->after('support_image');
            $table->string('events_image')->nullable()->after('support_cards');
        });
    }

    public function down(): void
    {
        Schema::table('home_page_contents', function (Blueprint $table) {
            $table->dropColumn(['support_kicker', 'support_heading', 'support_image', 'support_cards', 'events_image']);
        });
    }
};

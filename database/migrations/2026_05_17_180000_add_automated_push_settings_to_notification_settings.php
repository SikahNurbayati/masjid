<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notification_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('notification_settings', 'auto_weekly_pembangunan_enabled')) {
                $table->boolean('auto_weekly_pembangunan_enabled')->default(true)->after('prompt_on_load');
            }
            if (! Schema::hasColumn('notification_settings', 'auto_routine_reminder_enabled')) {
                $table->boolean('auto_routine_reminder_enabled')->default(true)->after('auto_weekly_pembangunan_enabled');
            }
        });
    }

    public function down(): void
    {
        Schema::table('notification_settings', function (Blueprint $table) {
            if (Schema::hasColumn('notification_settings', 'auto_routine_reminder_enabled')) {
                $table->dropColumn('auto_routine_reminder_enabled');
            }
            if (Schema::hasColumn('notification_settings', 'auto_weekly_pembangunan_enabled')) {
                $table->dropColumn('auto_weekly_pembangunan_enabled');
            }
        });
    }
};

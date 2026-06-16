<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notification_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('notification_settings', 'auto_weekly_pembangunan_time')) {
                $table->string('auto_weekly_pembangunan_time', 5)->default('09:00')->after('auto_weekly_pembangunan_enabled');
            }
            if (! Schema::hasColumn('notification_settings', 'auto_routine_reminder_time')) {
                $table->string('auto_routine_reminder_time', 5)->default('08:00')->after('auto_routine_reminder_enabled');
            }
        });
    }

    public function down(): void
    {
        Schema::table('notification_settings', function (Blueprint $table) {
            if (Schema::hasColumn('notification_settings', 'auto_routine_reminder_time')) {
                $table->dropColumn('auto_routine_reminder_time');
            }
            if (Schema::hasColumn('notification_settings', 'auto_weekly_pembangunan_time')) {
                $table->dropColumn('auto_weekly_pembangunan_time');
            }
        });
    }
};

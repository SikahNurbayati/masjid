<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('notification_settings', 'auto_weekly_pembangunan_day')) {
            Schema::table('notification_settings', function (Blueprint $table): void {
                $table->unsignedTinyInteger('auto_weekly_pembangunan_day')
                    ->default(5)
                    ->after('auto_weekly_pembangunan_enabled');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('notification_settings', 'auto_weekly_pembangunan_day')) {
            Schema::table('notification_settings', function (Blueprint $table): void {
                $table->dropColumn('auto_weekly_pembangunan_day');
            });
        }
    }
};

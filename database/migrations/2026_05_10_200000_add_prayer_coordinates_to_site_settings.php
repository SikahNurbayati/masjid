<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            if (! Schema::hasColumn('site_settings', 'prayer_latitude')) {
                $table->decimal('prayer_latitude', 10, 7)->nullable()->after('map_url');
            }
            if (! Schema::hasColumn('site_settings', 'prayer_longitude')) {
                $table->decimal('prayer_longitude', 10, 7)->nullable()->after('prayer_latitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            if (Schema::hasColumn('site_settings', 'prayer_longitude')) {
                $table->dropColumn('prayer_longitude');
            }
            if (Schema::hasColumn('site_settings', 'prayer_latitude')) {
                $table->dropColumn('prayer_latitude');
            }
        });
    }
};

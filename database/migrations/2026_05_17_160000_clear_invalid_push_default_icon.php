<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('notification_settings')
            ->whereIn('default_icon_url', ['/favicon.ico', 'favicon.ico'])
            ->update(['default_icon_url' => null]);
    }

    public function down(): void
    {
        // Tidak mengembalikan favicon.ico yang tidak valid.
    }
};

<?php

use App\Models\NotificationSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('notifications_enabled')->default(true);
            $table->boolean('prompt_on_load')->default(true);
            $table->string('default_target_audience', 40)->default('all');
            $table->string('default_click_action_url', 1000)->nullable();
            $table->string('default_icon_url', 1000)->nullable();
            $table->timestamps();
        });

        DB::table('notification_settings')->insert(array_merge(
            NotificationSetting::defaultAttributes(),
            [
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_settings');
    }
};

<?php

use App\Models\FcmToken;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fcm_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('token');
            $table->string('token_hash', 64)->unique();
            $table->text('user_agent')->nullable();
            $table->string('platform', 40)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });

        $legacyTokens = DB::table('users')
            ->select('id', 'fcm_token')
            ->whereNotNull('fcm_token')
            ->where('fcm_token', '!=', '')
            ->get();

        foreach ($legacyTokens as $legacyToken) {
            $token = trim((string) $legacyToken->fcm_token);

            if ($token === '') {
                continue;
            }

            DB::table('fcm_tokens')->updateOrInsert(
                ['token_hash' => FcmToken::hashToken($token)],
                [
                    'user_id' => $legacyToken->id,
                    'token' => $token,
                    'platform' => 'legacy',
                    'is_active' => true,
                    'last_seen_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('fcm_tokens');
    }
};

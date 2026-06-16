<?php

namespace Tests\Feature;

use App\Models\FcmToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FcmControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_token_registration_is_saved_in_fcm_tokens_table(): void
    {
        $response = $this->postJson(route('fcm.register'), [
            'token' => 'guest-device-token-123',
        ]);

        $response
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('fcm_tokens', [
            'token_hash' => FcmToken::hashToken('guest-device-token-123'),
            'user_id' => null,
            'is_active' => true,
        ]);
    }

    public function test_authenticated_user_token_registration_is_linked_to_the_user(): void
    {
        $user = User::query()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->postJson(route('fcm.register'), [
            'token' => 'admin-device-token-456',
        ]);

        $response
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('fcm_tokens', [
            'token_hash' => FcmToken::hashToken('admin-device-token-456'),
            'user_id' => $user->id,
            'is_active' => true,
        ]);
    }
}

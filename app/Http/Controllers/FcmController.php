<?php

namespace App\Http\Controllers;

use App\Models\FcmToken;
use App\Support\PushNotificationMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FcmController extends Controller
{
    public function config(): JsonResponse
    {
        $projectId = (string) config('services.firebase.project_id');

        $defaultIconPath = PushNotificationMedia::resolveDefaultIconPath();

        return response()->json([
            'apiKey' => config('services.firebase.api_key'),
            'authDomain' => $projectId !== '' ? $projectId.'.firebaseapp.com' : null,
            'projectId' => $projectId,
            'messagingSenderId' => config('services.firebase.messaging_sender_id'),
            'appId' => config('services.firebase.app_id'),
            'ready' => (bool) config('services.firebase.web_push_enabled'),
            'defaultIconUrl' => PushNotificationMedia::publicRelativeUrl($defaultIconPath),
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'max:4096'],
        ]);

        $token = trim($validated['token']);
        $hash = FcmToken::hashToken($token);

        FcmToken::query()->updateOrCreate(
            ['token_hash' => $hash],
            [
                'user_id' => Auth::id(),
                'token' => $token,
                'user_agent' => $request->userAgent(),
                'platform' => $this->resolvePlatform((string) $request->userAgent()),
                'is_active' => true,
                'last_seen_at' => now(),
            ],
        );

        return response()->json(['ok' => true]);
    }

    private function resolvePlatform(string $userAgent): ?string
    {
        $agent = strtolower($userAgent);

        return match (true) {
            str_contains($agent, 'android') => 'android',
            str_contains($agent, 'iphone'), str_contains($agent, 'ipad'), str_contains($agent, 'ios') => 'ios',
            str_contains($agent, 'mac os') => 'macos',
            str_contains($agent, 'windows') => 'windows',
            str_contains($agent, 'linux') => 'linux',
            default => null,
        };
    }
}

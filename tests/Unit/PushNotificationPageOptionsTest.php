<?php

namespace Tests\Unit;

use App\Support\PushNotificationPageOptions;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PushNotificationPageOptionsTest extends TestCase
{
    public function test_resolve_click_path_from_route_key(): void
    {
        $this->assertSame('/', PushNotificationPageOptions::resolveClickPath('home'));
        $this->assertSame('/profile', PushNotificationPageOptions::resolveClickPath('profile'));
    }

    public function test_route_key_from_legacy_full_url(): void
    {
        if (! Route::has('donation')) {
            $this->markTestSkipped('Route donation tidak terdaftar.');
        }

        $url = route('donation');
        $this->assertSame('donation', PushNotificationPageOptions::routeKeyFromStored($url));
    }

    public function test_automated_notification_paths(): void
    {
        $this->assertSame(
            '/donation?category=construction',
            PushNotificationPageOptions::donationWithCategoryPath('construction'),
        );
        $this->assertSame(
            '/donation?category=construction',
            PushNotificationPageOptions::resolveClickPath('/donation?category=construction'),
        );
        $this->assertStringStartsWith(
            '/activities/routine/',
            PushNotificationPageOptions::routineActivityPath('kajian-hadits'),
        );
    }
}

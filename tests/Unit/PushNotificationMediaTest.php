<?php

namespace Tests\Unit;

use App\Support\PushNotificationMedia;
use PHPUnit\Framework\TestCase;

class PushNotificationMediaTest extends TestCase
{
    public function test_public_relative_url_for_storage_and_img_paths(): void
    {
        $this->assertSame('/storage/push-notifications/logo.png', PushNotificationMedia::publicRelativeUrl('push-notifications/logo.png'));
        $this->assertSame('/img/push-default-icon.jpg', PushNotificationMedia::publicRelativeUrl('img/push-default-icon.jpg'));
    }

    public function test_favicon_is_never_used_as_push_media(): void
    {
        $this->assertFalse(PushNotificationMedia::isUsableMediaPath('/favicon.ico'));
        $this->assertFalse(PushNotificationMedia::isUsableMediaPath('favicon.ico'));
    }
}

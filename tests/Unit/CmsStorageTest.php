<?php

namespace Tests\Unit;

use App\Support\CmsStorage;
use PHPUnit\Framework\TestCase;

class CmsStorageTest extends TestCase
{
    public function test_public_url_uses_root_relative_storage_path(): void
    {
        $this->assertSame(
            '/storage/cms/home/hero.jpg',
            CmsStorage::publicUrl('cms/home/hero.jpg'),
        );
    }

    public function test_public_url_uses_root_relative_img_path(): void
    {
        $this->assertSame('/img/hero1.jpg', CmsStorage::publicUrl('img/hero1.jpg'));
    }

    public function test_public_hero_background_matches_storage_convention(): void
    {
        $this->assertSame(
            '/storage/cms/home/bg.jpg',
            CmsStorage::publicHeroBackgroundUrl('cms/home/bg.jpg'),
        );
    }
}

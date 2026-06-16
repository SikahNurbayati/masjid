<?php

namespace Tests\Unit;

use App\Models\SiteSettings;
use Tests\TestCase;

class SiteSettingsNavigationTest extends TestCase
{
    public function test_sanitize_strips_unknown_and_duplicates_without_restoring_deleted(): void
    {
        $sanitized = SiteSettings::sanitizeMainNavigation([
            ['route' => 'donation', 'label' => 'Infaq'],
            ['route' => 'home', 'label' => 'Utama'],
            ['route' => 'invalid', 'label' => 'X'],
            ['route' => 'home', 'label' => 'Duplikat'],
        ]);

        $this->assertCount(2, $sanitized);
        $this->assertSame('donation', $sanitized[0]['route']);
        $this->assertSame('home', $sanitized[1]['route']);
    }

    public function test_navigation_for_form_uses_defaults_when_empty(): void
    {
        $this->assertCount(5, SiteSettings::navigationForForm([]));
    }

    public function test_sanitize_page_headers_normalizes_upload_path(): void
    {
        $rows = SiteSettings::sanitizePageHeaders([
            [
                'route' => 'profile',
                'title' => 'Profil',
                'background_image' => ['cms/site/headers/test.jpg'],
            ],
        ]);

        $this->assertSame('cms/site/headers/test.jpg', $rows[0]['background_image']);
    }
}

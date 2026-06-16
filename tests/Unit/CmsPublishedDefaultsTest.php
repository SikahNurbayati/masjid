<?php

namespace Tests\Unit;

use App\Support\CmsPublishedDefaults;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CmsPublishedDefaultsTest extends TestCase
{
    public function test_merge_form_state_fills_blank_scalars(): void
    {
        $merged = CmsPublishedDefaults::mergeFormState(
            ['hero_title' => '', 'about_title' => 'Kustom'],
            ['hero_title' => 'Default judul', 'about_title' => 'Default about'],
        );

        $this->assertSame('Default judul', $merged['hero_title']);
        $this->assertSame('Kustom', $merged['about_title']);
    }

    public function test_merge_form_state_fills_empty_repeaters(): void
    {
        $defaults = ['activities' => [['title' => 'Kajian']]];

        $merged = CmsPublishedDefaults::mergeFormState(['activities' => []], $defaults);

        $this->assertSame($defaults['activities'], $merged['activities']);
    }

    public function test_assert_required_strings_rejects_blank(): void
    {
        $this->expectException(ValidationException::class);

        CmsPublishedDefaults::assertRequiredStrings(
            ['hero_title' => '   '],
            ['hero_title' => 'Judul hero'],
        );
    }

    public function test_beranda_defaults_include_support_cards(): void
    {
        $defaults = CmsPublishedDefaults::berandaFormDefaults();

        $this->assertNotEmpty($defaults['support_cards']);
        $this->assertNotSame('', trim((string) $defaults['hero_title']));
    }

    public function test_profile_form_defaults_use_flat_mission_strings(): void
    {
        $missions = CmsPublishedDefaults::profileFormDefaults()['missions'];

        $this->assertNotEmpty($missions);
        $this->assertTrue(is_string($missions[0]));
    }
}

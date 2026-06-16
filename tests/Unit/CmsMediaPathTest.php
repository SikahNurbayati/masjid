<?php

namespace Tests\Unit;

use App\Support\CmsMediaPath;
use PHPUnit\Framework\TestCase;

class CmsMediaPathTest extends TestCase
{
    public function test_normalizes_string_path(): void
    {
        $this->assertSame('cms/home/video/a.mp4', CmsMediaPath::normalizeStoredPath('  cms/home/video/a.mp4  '));
    }

    public function test_normalizes_single_element_array(): void
    {
        $this->assertSame('cms/a.mp4', CmsMediaPath::normalizeStoredPath(['cms/a.mp4']));
    }

    public function test_embed_html_blank_is_false(): void
    {
        $this->assertFalse(CmsMediaPath::hasEmbedHtml('   '));
        $this->assertFalse(CmsMediaPath::hasEmbedHtml(null));
        $this->assertTrue(CmsMediaPath::hasEmbedHtml('<iframe src="x"></iframe>'));
    }
}

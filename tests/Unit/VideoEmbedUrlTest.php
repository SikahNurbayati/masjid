<?php

namespace Tests\Unit;

use App\Support\VideoEmbedUrl;
use PHPUnit\Framework\TestCase;

class VideoEmbedUrlTest extends TestCase
{
    public function test_watch_url_becomes_embed(): void
    {
        $u = VideoEmbedUrl::iframeSrcFromStoredUrl('https://www.youtube.com/watch?v=dQw4w9WgXcQ');
        $this->assertSame('https://www.youtube.com/embed/dQw4w9WgXcQ', $u);
    }

    public function test_short_url_becomes_embed(): void
    {
        $u = VideoEmbedUrl::iframeSrcFromStoredUrl('https://youtu.be/dQw4w9WgXcQ');
        $this->assertSame('https://www.youtube.com/embed/dQw4w9WgXcQ', $u);
    }

    public function test_embed_url_kept(): void
    {
        $u = VideoEmbedUrl::iframeSrcFromStoredUrl('https://www.youtube.com/embed/dQw4w9WgXcQ');
        $this->assertSame('https://www.youtube.com/embed/dQw4w9WgXcQ', $u);
    }

    public function test_shorts_becomes_embed(): void
    {
        $u = VideoEmbedUrl::iframeSrcFromStoredUrl('https://www.youtube.com/shorts/abc12345678');
        $this->assertSame('https://www.youtube.com/embed/abc12345678', $u);
    }

    public function test_extracts_src_from_iframe_snippet(): void
    {
        $html = '<iframe width="560" src="https://www.youtube.com/watch?v=dQw4w9WgXcQ"></iframe>';
        $u = VideoEmbedUrl::iframeSrcFromStoredUrl($html);
        $this->assertSame('https://www.youtube.com/embed/dQw4w9WgXcQ', $u);
    }
}

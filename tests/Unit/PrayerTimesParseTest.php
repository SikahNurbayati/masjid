<?php

namespace Tests\Unit;

use App\Support\PrayerTimes;
use PHPUnit\Framework\TestCase;

class PrayerTimesParseTest extends TestCase
{
    public function test_parses_q_parameter(): void
    {
        $p = PrayerTimes::parseLatLngFromMapUrl('https://maps.google.com/maps?q=-6.2,106.82&z=15');
        $this->assertSame([-6.2, 106.82], $p);
    }

    public function test_parses_at_notation(): void
    {
        $p = PrayerTimes::parseLatLngFromMapUrl('https://www.google.com/maps/place/Foo/@-6.3850621,106.8306379,17z');
        $this->assertNotNull($p);
        $this->assertEqualsWithDelta(-6.3850621, $p[0], 0.000001);
        $this->assertEqualsWithDelta(106.8306379, $p[1], 0.000001);
    }

    public function test_parses_embed_3d2d_order(): void
    {
        $u = 'https://www.google.com/maps/embed?pb=!1m0!3d-6.38!2d106.83!5e0';
        $p = PrayerTimes::parseLatLngFromMapUrl($u);
        $this->assertNotNull($p);
        $this->assertEqualsWithDelta(-6.38, $p[0], 0.001);
        $this->assertEqualsWithDelta(106.83, $p[1], 0.001);
    }

    public function test_parses_embed_from_full_iframe_tag(): void
    {
        $html = '<iframe src="https://www.google.com/maps/embed?pb=!1m12!2d106.7817594!3d-6.4181759!5e0"></iframe>';
        $p = PrayerTimes::parseLatLngFromMapUrl($html);
        $this->assertNotNull($p);
        $this->assertEqualsWithDelta(-6.4181759, $p[0], 0.000001);
        $this->assertEqualsWithDelta(106.7817594, $p[1], 0.000001);
    }
}

<?php

namespace Tests\Unit;

use App\Support\DonationTotals;
use PHPUnit\Framework\TestCase;

class DonationTotalsPercentTest extends TestCase
{
    public function test_formats_small_percent_with_decimals(): void
    {
        $this->assertSame('0,003', DonationTotals::formatProgressPercent(0.003));
        $this->assertSame('0,02', DonationTotals::formatProgressPercent(0.023255));
        $this->assertSame('0,5', DonationTotals::formatProgressPercent(0.5));
    }

    public function test_progress_bar_floor_for_tiny_percent(): void
    {
        $this->assertSame(0.1, DonationTotals::progressBarWidthPercent(0.023, 1_300_000));
        $this->assertSame(0.0, DonationTotals::progressBarWidthPercent(0.023, 0));
    }
}

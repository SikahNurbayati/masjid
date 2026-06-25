<?php

namespace Tests\Unit;

use App\Support\Rupiah;
use PHPUnit\Framework\TestCase;

class RupiahTest extends TestCase
{
    public function test_format_uses_indonesian_thousand_separator(): void
    {
        $this->assertSame('90.000.000', Rupiah::format(90_000_000));
        $this->assertSame('1.500.000', Rupiah::format('1500000'));
        $this->assertSame('0', Rupiah::format(0));
    }

    public function test_parse_strips_formatting_characters(): void
    {
        $this->assertSame(90_000_000, Rupiah::parse('90.000.000'));
        $this->assertSame(1_500_000, Rupiah::parse('1.500.000'));
    }

    public function test_to_decimal_returns_float_value(): void
    {
        $this->assertSame(90_000_000.0, Rupiah::toDecimal('90.000.000'));
    }
}

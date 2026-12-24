<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers\Tests;

use MohmadDev\ArabicHelpers\Money;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    public function testFormatsWithThousandsSeparator(): void
    {
        self::assertSame('1,234.50 ج.م.', Money::formatEgp(1234.5));
        self::assertSame('1,000,000.00 ج.م.', Money::formatEgp(1000000));
    }

    public function testZeroAndNegative(): void
    {
        self::assertSame('0.00 ج.م.', Money::formatEgp(0));
        self::assertSame('-50.00 ج.م.', Money::formatEgp(-50));
    }

    public function testDecimalsOption(): void
    {
        self::assertSame('99 ج.م.', Money::formatEgp(99, decimals: 0));
        self::assertSame('99.900 ج.م.', Money::formatEgp(99.9, decimals: 3));
    }

    public function testRounding(): void
    {
        self::assertSame('10.01 ج.م.', Money::formatEgp(10.006));
        self::assertSame('10.00 ج.م.', Money::formatEgp(10.004));
    }

    public function testArabicDigitsAndSeparators(): void
    {
        self::assertSame('١٬٢٣٤٫٥٠ ج.م.', Money::formatEgp(1234.5, arabicDigits: true));
    }

    public function testCustomSymbol(): void
    {
        self::assertSame('99.00 EGP', Money::formatEgp(99, symbol: 'EGP'));
        self::assertSame('99.00', Money::formatEgp(99, symbol: ''));
    }

    public function testStringAmountWithCommasAndArabicDigits(): void
    {
        self::assertSame('1,234.50 ج.م.', Money::formatEgp('1,234.5'));
        self::assertSame('250.00 ج.م.', Money::formatEgp('٢٥٠'));
    }

    public function testPiasters(): void
    {
        self::assertSame('1.50 ج.م.', Money::formatPiasters(150));
        self::assertSame('٠٫٩٩ ج.م.', Money::formatPiasters(99, arabicDigits: true));
    }
}

<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers\Tests;

use MohmadDev\ArabicHelpers\Digits;
use PHPUnit\Framework\TestCase;

final class DigitsTest extends TestCase
{
    public function testArabicIndicToWestern(): void
    {
        self::assertSame('0123456789', Digits::toWestern('٠١٢٣٤٥٦٧٨٩'));
    }

    public function testExtendedArabicIndicToWestern(): void
    {
        self::assertSame('0123456789', Digits::toWestern('۰۱۲۳۴۵۶۷۸۹'));
    }

    public function testWesternToArabicIndic(): void
    {
        self::assertSame('٠١٢٣٤٥٦٧٨٩', Digits::toArabicIndic('0123456789'));
    }

    public function testWesternToExtendedArabicIndic(): void
    {
        self::assertSame('۰۱۲۳۴۵۶۷۸۹', Digits::toExtendedArabicIndic('0123456789'));
    }

    public function testMixedTextIsPreserved(): void
    {
        self::assertSame('السعر 250 جنيه', Digits::toWestern('السعر ٢٥٠ جنيه'));
        self::assertSame('السعر ٢٥٠ جنيه', Digits::toArabicIndic('السعر 250 جنيه'));
        self::assertSame('no digits here', Digits::toWestern('no digits here'));
        self::assertSame('', Digits::toWestern(''));
    }

    public function testRoundTrip(): void
    {
        $original = 'Order 12345 في 2026';
        self::assertSame($original, Digits::toWestern(Digits::toArabicIndic($original)));
    }

    public function testContainsArabicDigits(): void
    {
        self::assertTrue(Digits::containsArabicDigits('رقم ٥'));
        self::assertTrue(Digits::containsArabicDigits('۵'));
        self::assertFalse(Digits::containsArabicDigits('number 5'));
        self::assertFalse(Digits::containsArabicDigits(''));
    }
}

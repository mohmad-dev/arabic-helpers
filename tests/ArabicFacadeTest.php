<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers\Tests;

use MohmadDev\ArabicHelpers\Arabic;
use PHPUnit\Framework\TestCase;

final class ArabicFacadeTest extends TestCase
{
    public function testShortcuts(): void
    {
        self::assertSame('احمد', Arabic::normalizeText('أحمد'));
        self::assertSame('afdl-ayadat', Arabic::slug('أفضل عيادات'));
        self::assertSame('2026', Arabic::westernDigits('٢٠٢٦'));
        self::assertSame('٢٠٢٦', Arabic::arabicDigits('2026'));
        self::assertSame('+201012345678', Arabic::normalizeMobile('0101 234 5678'));
        self::assertTrue(Arabic::isValidMobile('01512345678'));
        self::assertFalse(Arabic::isValidMobile('01312345678'));
        self::assertSame('250.00 ج.م.', Arabic::egp(250));
        self::assertSame(
            '3 منتجات',
            Arabic::plural(3, ['few' => 'منتجات', 'many' => 'منتجًا', 'other' => 'منتج']),
        );
    }
}

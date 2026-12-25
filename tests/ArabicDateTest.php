<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers\Tests;

use DateTimeImmutable;
use InvalidArgumentException;
use MohmadDev\ArabicHelpers\ArabicDate;
use PHPUnit\Framework\TestCase;

final class ArabicDateTest extends TestCase
{
    public function testEgyptianMonthNames(): void
    {
        self::assertSame('يناير', ArabicDate::monthName(1));
        self::assertSame('ديسمبر', ArabicDate::monthName(12));
        self::assertSame('أغسطس', ArabicDate::monthName(8, 'egyptian'));
    }

    public function testStandardMonthNames(): void
    {
        self::assertSame('كانون الثاني', ArabicDate::monthName(1, 'standard'));
        self::assertSame('شباط', ArabicDate::monthName(2, 'standard'));
        self::assertSame('كانون الأول', ArabicDate::monthName(12, 'standard'));
    }

    public function testInvalidMonthThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ArabicDate::monthName(13);
    }

    public function testUnknownVariantThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ArabicDate::monthName(1, 'moroccan');
    }

    public function testFormatEgyptian(): void
    {
        $date = new DateTimeImmutable('2026-12-25');
        self::assertSame('25 ديسمبر 2026', ArabicDate::format($date));
    }

    public function testFormatWithWeekday(): void
    {
        // 2026-12-25 is a Friday.
        $date = new DateTimeImmutable('2026-12-25');
        self::assertSame('الجمعة', ArabicDate::weekdayName($date));
        self::assertSame('الجمعة، 25 ديسمبر 2026', ArabicDate::format($date, withWeekday: true));
    }

    public function testFormatStandardVariant(): void
    {
        $date = new DateTimeImmutable('2026-01-05');
        self::assertSame('5 كانون الثاني 2026', ArabicDate::format($date, variant: 'standard'));
    }

    public function testFormatArabicDigits(): void
    {
        $date = new DateTimeImmutable('2026-12-25');
        self::assertSame('٢٥ ديسمبر ٢٠٢٦', ArabicDate::format($date, arabicDigits: true));
    }
}

<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers\Tests;

use InvalidArgumentException;
use MohmadDev\ArabicHelpers\Plural;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PluralTest extends TestCase
{
    /** @var array{zero: string, one: string, two: string, few: string, many: string, other: string} */
    private array $forms = [
        'zero' => 'لا منتجات',
        'one' => 'منتج واحد',
        'two' => 'منتجان',
        'few' => 'منتجات',
        'many' => 'منتجًا',
        'other' => 'منتج',
    ];

    /** @return iterable<string, array{int|float, string}> */
    public static function categories(): iterable
    {
        yield 'zero' => [0, 'zero'];
        yield 'one' => [1, 'one'];
        yield 'two' => [2, 'two'];
        yield 'three' => [3, 'few'];
        yield 'ten' => [10, 'few'];
        yield 'eleven' => [11, 'many'];
        yield 'ninety-nine' => [99, 'many'];
        yield 'hundred' => [100, 'other'];
        yield 'hundred and one' => [101, 'other'];
        yield 'hundred and three' => [103, 'few'];
        yield 'hundred and eleven' => [111, 'many'];
        yield 'two hundred' => [200, 'other'];
        yield 'thousand' => [1000, 'other'];
        yield 'fraction' => [1.5, 'other'];
        yield 'negative few' => [-5, 'few'];
    }

    #[DataProvider('categories')]
    public function testCategory(int|float $count, string $expected): void
    {
        self::assertSame($expected, Plural::category($count));
    }

    public function testLabels(): void
    {
        self::assertSame('لا منتجات', Plural::label(0, $this->forms));
        self::assertSame('منتج واحد', Plural::label(1, $this->forms));
        self::assertSame('منتجان', Plural::label(2, $this->forms));
        self::assertSame('5 منتجات', Plural::label(5, $this->forms));
        self::assertSame('25 منتجًا', Plural::label(25, $this->forms));
        self::assertSame('100 منتج', Plural::label(100, $this->forms));
        self::assertSame('1,000 منتج', Plural::label(1000, $this->forms));
    }

    public function testLabelWithArabicDigits(): void
    {
        self::assertSame('٥ منتجات', Plural::label(5, $this->forms, arabicDigits: true));
        self::assertSame('١٬٠٠٠ منتج', Plural::label(1000, $this->forms, arabicDigits: true));
    }

    public function testAlwaysShowCount(): void
    {
        self::assertSame('1 منتج واحد', Plural::label(1, $this->forms, alwaysShowCount: true));
        self::assertSame('2 منتجان', Plural::label(2, $this->forms, alwaysShowCount: true));
    }

    public function testOptionalFormsFallBackToOther(): void
    {
        $forms = ['few' => 'منتجات', 'many' => 'منتجًا', 'other' => 'منتج'];
        self::assertSame('منتج', Plural::form(1, $forms));
        self::assertSame('0 منتج', Plural::label(0, $forms));
    }

    public function testMissingRequiredFormThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Plural::form(5, ['many' => 'منتجًا', 'other' => 'منتج']);
    }
}

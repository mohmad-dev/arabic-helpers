<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers\Tests;

use MohmadDev\ArabicHelpers\UaeMobile;
use PHPUnit\Framework\TestCase;

final class UaeMobileTest extends TestCase
{
    /** @dataProvider validNumbers */
    public function testNormalize(string $input, string $expected): void
    {
        self::assertSame($expected, UaeMobile::normalize($input));
        self::assertTrue(UaeMobile::isValid($input));
    }

    public static function validNumbers(): iterable
    {
        yield 'local' => ['0501234567', '+971501234567'];
        yield 'international' => ['+971501234567', '+971501234567'];
        yield '00971' => ['00971501234567', '+971501234567'];
        yield 'bare 971' => ['971501234567', '+971501234567'];
        yield 'bare national' => ['501234567', '+971501234567'];
        yield 'spaces and dashes' => ['+971 50-123 4567', '+971501234567'];
        yield 'parentheses' => ['(050) 123.4567', '+971501234567'];
        yield 'arabic-indic' => ['٠٥٠١٢٣٤٥٦٧', '+971501234567'];
        yield 'du 055' => ['0551234567', '+971551234567'];
        yield 'du 058' => ['0581234567', '+971581234567'];
    }

    /** @dataProvider invalidNumbers */
    public function testRejectsInvalid(?string $input): void
    {
        self::assertNull(UaeMobile::normalize($input));
        self::assertFalse(UaeMobile::isValid($input));
        self::assertNull(UaeMobile::operator($input));
    }

    public static function invalidNumbers(): iterable
    {
        yield 'null' => [null];
        yield 'empty' => [''];
        yield 'landline' => ['042345678'];
        yield 'unknown prefix 051' => ['0511234567'];
        yield 'unknown prefix 053' => ['0531234567'];
        yield 'unknown prefix 057' => ['0571234567'];
        yield 'unknown prefix 059' => ['0591234567'];
        yield 'too short' => ['050123456'];
        yield 'too long' => ['05012345678'];
        yield 'letters' => ['05012345ab'];
        yield 'saudi number' => ['+966501234567'];
    }

    public function testToLocalAndFormatting(): void
    {
        self::assertSame('0501234567', UaeMobile::toLocal('+971501234567'));
        self::assertSame('050 123 4567', UaeMobile::formatLocal('0501234567'));
        self::assertSame('+971 50 123 4567', UaeMobile::formatInternational('0501234567'));
        self::assertNull(UaeMobile::formatLocal('123'));
        self::assertNull(UaeMobile::formatInternational(null));
    }

    public function testOperator(): void
    {
        self::assertSame('e&', UaeMobile::operator('0501234567'));
        self::assertSame('e&', UaeMobile::operator('0521234567'));
        self::assertSame('e&', UaeMobile::operator('0541234567'));
        self::assertSame('e&', UaeMobile::operator('0561234567'));
        self::assertSame('du', UaeMobile::operator('0551234567'));
        self::assertSame('du', UaeMobile::operator('0581234567'));
    }
}

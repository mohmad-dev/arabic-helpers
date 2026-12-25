<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers\Tests;

use MohmadDev\ArabicHelpers\SaudiMobile;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SaudiMobileTest extends TestCase
{
    /** @return iterable<string, array{string, string}> */
    public static function validNumbers(): iterable
    {
        yield 'stc local' => ['0501234567', '+966501234567'];
        yield 'mobily local' => ['0541234567', '+966541234567'];
        yield 'zain local' => ['0581234567', '+966581234567'];
        yield 'virgin local' => ['0571234567', '+966571234567'];
        yield 'international spaced' => ['+966 50 123 4567', '+966501234567'];
        yield '00966 prefix' => ['00966501234567', '+966501234567'];
        yield 'bare country code' => ['966501234567', '+966501234567'];
        yield 'bare national' => ['501234567', '+966501234567'];
        yield 'arabic-indic digits' => ['٠٥٠١٢٣٤٥٦٧', '+966501234567'];
    }

    #[DataProvider('validNumbers')]
    public function testNormalizeValidNumbers(string $input, string $expected): void
    {
        self::assertSame($expected, SaudiMobile::normalize($input));
        self::assertTrue(SaudiMobile::isValid($input));
    }

    /** @return iterable<string, array{?string}> */
    public static function invalidNumbers(): iterable
    {
        yield 'null' => [null];
        yield 'empty' => [''];
        yield 'egyptian number' => ['01012345678'];
        yield 'unknown prefix 051' => ['0511234567'];
        yield 'unknown prefix 052' => ['0521234567'];
        yield 'too short' => ['050123456'];
        yield 'landline' => ['0112345678'];
        yield 'letters' => ['050123456a'];
    }

    #[DataProvider('invalidNumbers')]
    public function testInvalidNumbers(?string $input): void
    {
        self::assertNull(SaudiMobile::normalize($input));
        self::assertFalse(SaudiMobile::isValid($input));
        self::assertNull(SaudiMobile::operator($input));
    }

    public function testOperatorLookup(): void
    {
        self::assertSame('STC', SaudiMobile::operator('0551234567'));
        self::assertSame('Mobily', SaudiMobile::operator('0561234567'));
        self::assertSame('Zain', SaudiMobile::operator('0591234567'));
        self::assertSame('Virgin Mobile', SaudiMobile::operator('0571234567'));
    }

    public function testFormatting(): void
    {
        self::assertSame('0501 234 567', SaudiMobile::formatLocal('0501234567'));
        self::assertSame('+966 50 123 4567', SaudiMobile::formatInternational('0501234567'));
        self::assertNull(SaudiMobile::formatLocal('123'));
    }
}

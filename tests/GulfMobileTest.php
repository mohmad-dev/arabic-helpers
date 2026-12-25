<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers\Tests;

use MohmadDev\ArabicHelpers\GulfMobile;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class GulfMobileTest extends TestCase
{
    /** @return iterable<string, array{string, ?string, string}> */
    public static function validNumbers(): iterable
    {
        yield 'uae local trunk' => ['0501234567', 'AE', '+971501234567'];
        yield 'uae du prefix' => ['0581234567', 'AE', '+971581234567'];
        yield 'uae international no country arg' => ['+971 52 123 4567', null, '+971521234567'];
        yield 'kuwait local' => ['51234567', 'KW', '+96551234567'];
        yield 'kuwait 41 range' => ['41234567', 'kw', '+96541234567'];
        yield 'kuwait 00965' => ['0096591234567', null, '+96591234567'];
        yield 'qatar local' => ['31234567', 'QA', '+97431234567'];
        yield 'qatar international' => ['+97471234567', null, '+97471234567'];
        yield 'bahrain local' => ['39123456', 'BH', '+97339123456'];
        yield 'oman 9 range' => ['91234567', 'OM', '+96891234567'];
        yield 'oman 71 range' => ['71234567', 'OM', '+96871234567'];
        yield 'arabic-indic digits' => ['٠٥٠١٢٣٤٥٦٧', 'AE', '+971501234567'];
        yield 'bare calling code with country' => ['96551234567', 'KW', '+96551234567'];
    }

    #[DataProvider('validNumbers')]
    public function testNormalizeValidNumbers(string $input, ?string $country, string $expected): void
    {
        self::assertSame($expected, GulfMobile::normalize($input, $country));
        self::assertTrue(GulfMobile::isValid($input, $country));
    }

    /** @return iterable<string, array{?string, ?string}> */
    public static function invalidNumbers(): iterable
    {
        yield 'null' => [null, 'AE'];
        yield 'empty' => ['', 'KW'];
        yield 'bare local without country is ambiguous' => ['51234567', null];
        yield 'uae unknown prefix' => ['0511234567', 'AE'];
        yield 'kuwait fixed line range' => ['21234567', 'KW'];
        yield 'qatar wrong length' => ['3123456', 'QA'];
        yield 'bahrain outside mobile blocks' => ['17123456', 'BH'];
        yield 'oman unallocated 73' => ['73123456', 'OM'];
        yield 'saudi handled elsewhere' => ['+966501234567', null];
        yield 'unsupported country' => ['0501234567', 'EG'];
        yield 'letters' => ['050123456a', 'AE'];
        yield 'mismatched country arg' => ['+971501234567', 'KW'];
    }

    #[DataProvider('invalidNumbers')]
    public function testInvalidNumbers(?string $input, ?string $country): void
    {
        self::assertNull(GulfMobile::normalize($input, $country));
        self::assertFalse(GulfMobile::isValid($input, $country));
    }

    public function testDetectCountry(): void
    {
        self::assertSame('AE', GulfMobile::detectCountry('+971501234567'));
        self::assertSame('KW', GulfMobile::detectCountry('0096551234567'));
        self::assertSame('OM', GulfMobile::detectCountry('+96891234567'));
        self::assertNull(GulfMobile::detectCountry('51234567'));
        self::assertNull(GulfMobile::detectCountry('+201012345678'));
    }

    public function testFormatting(): void
    {
        self::assertSame('+971 50 123 4567', GulfMobile::formatInternational('0501234567', 'AE'));
        self::assertSame('+965 5123 4567', GulfMobile::formatInternational('51234567', 'KW'));
        self::assertNull(GulfMobile::formatInternational('123', 'KW'));
    }

    public function testCountriesList(): void
    {
        self::assertSame(['AE', 'KW', 'QA', 'BH', 'OM'], GulfMobile::countries());
    }
}

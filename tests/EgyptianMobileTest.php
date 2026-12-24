<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers\Tests;

use MohmadDev\ArabicHelpers\EgyptianMobile;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class EgyptianMobileTest extends TestCase
{
    /** @return iterable<string, array{string, string}> */
    public static function validNumbers(): iterable
    {
        yield 'vodafone local' => ['01012345678', '+201012345678'];
        yield 'etisalat local' => ['01112345678', '+201112345678'];
        yield 'orange local' => ['01212345678', '+201212345678'];
        yield 'we local' => ['01512345678', '+201512345678'];
        yield 'international spaced' => ['+20 101 234 5678', '+201012345678'];
        yield 'international dashed' => ['+20-101-234-5678', '+201012345678'];
        yield '0020 prefix' => ['00201012345678', '+201012345678'];
        yield 'bare country code' => ['201012345678', '+201012345678'];
        yield 'bare national' => ['1012345678', '+201012345678'];
        yield 'parentheses' => ['(010) 1234 5678', '+201012345678'];
        yield 'arabic-indic digits' => ['٠١٠١٢٣٤٥٦٧٨', '+201012345678'];
        yield 'surrounding whitespace' => ['  01012345678  ', '+201012345678'];
    }

    #[DataProvider('validNumbers')]
    public function testNormalizeValidNumbers(string $input, string $expected): void
    {
        self::assertSame($expected, EgyptianMobile::normalize($input));
        self::assertTrue(EgyptianMobile::isValid($input));
    }

    /** @return iterable<string, array{?string}> */
    public static function invalidNumbers(): iterable
    {
        yield 'null' => [null];
        yield 'empty' => [''];
        yield 'too short' => ['0101234567'];
        yield 'too long' => ['010123456789'];
        yield 'unknown prefix 013' => ['01312345678'];
        yield 'unknown prefix 014' => ['01412345678'];
        yield 'landline cairo' => ['0223456789'];
        yield 'letters' => ['0101234567a'];
        yield 'foreign number' => ['+966501234567'];
        yield 'starts with 02' => ['02123456789'];
    }

    #[DataProvider('invalidNumbers')]
    public function testRejectsInvalidNumbers(?string $input): void
    {
        self::assertNull(EgyptianMobile::normalize($input));
        self::assertNull(EgyptianMobile::toLocal($input));
        self::assertFalse(EgyptianMobile::isValid($input));
        self::assertNull(EgyptianMobile::operator($input));
    }

    public function testToLocal(): void
    {
        self::assertSame('01012345678', EgyptianMobile::toLocal('+20 101 234 5678'));
    }

    public function testOperator(): void
    {
        self::assertSame('Vodafone Egypt', EgyptianMobile::operator('01012345678'));
        self::assertSame('e& Egypt', EgyptianMobile::operator('01112345678'));
        self::assertSame('Orange Egypt', EgyptianMobile::operator('01212345678'));
        self::assertSame('WE', EgyptianMobile::operator('01512345678'));
    }

    public function testFormatting(): void
    {
        self::assertSame('0101 234 5678', EgyptianMobile::formatLocal('+201012345678'));
        self::assertSame('+20 101 234 5678', EgyptianMobile::formatInternational('01012345678'));
        self::assertNull(EgyptianMobile::formatLocal('123'));
        self::assertNull(EgyptianMobile::formatInternational(null));
    }
}

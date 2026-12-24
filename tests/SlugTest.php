<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers\Tests;

use MohmadDev\ArabicHelpers\Slug;
use PHPUnit\Framework\TestCase;

final class SlugTest extends TestCase
{
    public function testArabicTitle(): void
    {
        self::assertSame('afdl-ayadat-alasnan', Slug::slugify('أفضل عيادات الأسنان'));
    }

    public function testMixedArabicAndLatin(): void
    {
        self::assertSame('laravel-shrh-kaml', Slug::slugify('Laravel شرح كامل'));
    }

    public function testDigitsAndArabicDigits(): void
    {
        self::assertSame('ayada-2026', Slug::slugify('عيادة ٢٠٢٦'));
        self::assertSame('khsm-50', Slug::slugify('خصم 50%'));
    }

    public function testPunctuationCollapses(): void
    {
        self::assertSame('ahla-wshla-bkm', Slug::slugify('أهلاً... وسهلاً بكم!'));
    }

    public function testCustomSeparator(): void
    {
        self::assertSame('afdl_ayadat', Slug::slugify('أفضل عيادات', '_'));
    }

    public function testLatinLowercased(): void
    {
        self::assertSame('hello-world', Slug::slugify('Hello World'));
    }

    public function testEmptyAndSymbolsOnly(): void
    {
        self::assertSame('', Slug::slugify(''));
        self::assertSame('', Slug::slugify('!!! ؟؟؟'));
    }

    public function testDiacriticsAndTatweelIgnored(): void
    {
        self::assertSame('mhmd', Slug::slugify('مُحَمَّــد'));
    }

    public function testSlugIsAscii(): void
    {
        $slug = Slug::slugify('شركة مطرحي للتسويق العقاري في بني سويف الجديدة ٢٠٢٦');
        self::assertMatchesRegularExpression('/^[a-z0-9-]+$/', $slug);
    }
}

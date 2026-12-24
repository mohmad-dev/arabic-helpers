<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers\Tests;

use MohmadDev\ArabicHelpers\ArabicText;
use PHPUnit\Framework\TestCase;

final class ArabicTextTest extends TestCase
{
    public function testNormalizesAlefForms(): void
    {
        self::assertSame('احمد ابراهيم امن', ArabicText::normalize('أحمد إبراهيم آمن'));
    }

    public function testNormalizesYa(): void
    {
        self::assertSame('علي مصطفي', ArabicText::normalize('على مصطفى'));
    }

    public function testTaMarbutaKeptByDefault(): void
    {
        self::assertSame('مدرسة', ArabicText::normalize('مدرسة'));
    }

    public function testTaMarbutaOptional(): void
    {
        self::assertSame('مدرسه', ArabicText::normalize('مدرسة', normalizeTaMarbuta: true));
    }

    public function testRemovesDiacritics(): void
    {
        self::assertSame('بسم الله الرحمن', ArabicText::normalize('بِسْمِ اللَّهِ الرَّحْمَٰنِ'));
        self::assertSame('كتاب', ArabicText::removeDiacritics('كِتَابٌ'));
    }

    public function testRemovesTatweel(): void
    {
        self::assertSame('محمد', ArabicText::normalize('محمـــد'));
    }

    public function testNormalizesHamza(): void
    {
        self::assertSame('مومن سايل', ArabicText::normalize('مؤمن سائل'));
    }

    public function testOptionsCanBeDisabled(): void
    {
        self::assertSame(
            'أحمد على',
            ArabicText::normalize('أحمد على', normalizeAlef: false, normalizeYa: false),
        );
    }

    public function testDigitsOptional(): void
    {
        self::assertSame('سنة ٢٠٢٦', ArabicText::normalize('سنة ٢٠٢٦'));
        self::assertSame('سنة 2026', ArabicText::normalize('سنة ٢٠٢٦', normalizeDigits: true));
    }

    public function testCollapsesWhitespace(): void
    {
        self::assertSame('اهلا وسهلا', ArabicText::normalize("  أهلاً \n  وسهلاً  "));
    }

    public function testContainsArabic(): void
    {
        self::assertTrue(ArabicText::containsArabic('hello مرحبا'));
        self::assertFalse(ArabicText::containsArabic('hello 123'));
    }

    public function testArabicRatio(): void
    {
        self::assertSame(1.0, ArabicText::arabicRatio('مرحبا'));
        self::assertSame(0.0, ArabicText::arabicRatio('hello'));
        self::assertSame(0.0, ArabicText::arabicRatio('123 !'));
        self::assertEqualsWithDelta(0.5, ArabicText::arabicRatio('اب cd'), 0.001);
    }
}

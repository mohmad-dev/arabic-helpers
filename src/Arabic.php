<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers;

use DateTimeInterface;

/**
 * Convenience facade with short static shortcuts to the individual
 * helper classes. Use the dedicated classes when you need full options.
 */
final class Arabic
{
    public static function normalizeText(string $text): string
    {
        return ArabicText::normalize($text);
    }

    public static function slug(string $text, string $separator = '-'): string
    {
        return Slug::slugify($text, $separator);
    }

    public static function westernDigits(string $text): string
    {
        return Digits::toWestern($text);
    }

    public static function arabicDigits(string $text): string
    {
        return Digits::toArabicIndic($text);
    }

    public static function normalizeMobile(?string $number): ?string
    {
        return EgyptianMobile::normalize($number);
    }

    public static function isValidMobile(?string $number): bool
    {
        return EgyptianMobile::isValid($number);
    }

    public static function normalizeSaudiMobile(?string $number): ?string
    {
        return SaudiMobile::normalize($number);
    }

    /** Gulf mobile (AE/KW/QA/BH/OM); country may be omitted with an international prefix. */
    public static function normalizeGulfMobile(?string $number, ?string $country = null): ?string
    {
        return GulfMobile::normalize($number, $country);
    }

    public static function arabicDate(DateTimeInterface $date, bool $withWeekday = false): string
    {
        return ArabicDate::format($date, withWeekday: $withWeekday);
    }

    public static function egp(int|float|string $amount, bool $arabicDigits = false): string
    {
        return Money::formatEgp($amount, arabicDigits: $arabicDigits);
    }

    /**
     * @param array{zero?: string, one?: string, two?: string, few: string, many: string, other: string} $forms
     */
    public static function plural(int|float $count, array $forms, bool $arabicDigits = false): string
    {
        return Plural::label($count, $forms, arabicDigits: $arabicDigits);
    }
}

<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers;

/**
 * Convert between Western digits (0-9), Arabic-Indic digits (٠١٢٣٤٥٦٧٨٩,
 * U+0660..U+0669) and Extended Arabic-Indic digits (۰۱۲۳۴۵۶۷۸۹, U+06F0..U+06F9).
 */
final class Digits
{
    private const WESTERN = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

    private const ARABIC_INDIC = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

    private const EXTENDED_ARABIC_INDIC = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

    /**
     * Convert any Arabic-Indic or Extended Arabic-Indic digits in $value
     * to Western digits. All other characters are left untouched.
     */
    public static function toWestern(string $value): string
    {
        $value = str_replace(self::ARABIC_INDIC, self::WESTERN, $value);

        return str_replace(self::EXTENDED_ARABIC_INDIC, self::WESTERN, $value);
    }

    /**
     * Convert Western digits in $value to Arabic-Indic digits (٠١٢٣…).
     * All other characters are left untouched.
     */
    public static function toArabicIndic(string $value): string
    {
        return str_replace(self::WESTERN, self::ARABIC_INDIC, $value);
    }

    /**
     * Convert Western digits in $value to Extended Arabic-Indic digits (۰۱۲۳…),
     * as commonly used in Persian and Urdu.
     */
    public static function toExtendedArabicIndic(string $value): string
    {
        return str_replace(self::WESTERN, self::EXTENDED_ARABIC_INDIC, $value);
    }

    /**
     * Whether $value contains at least one Arabic-Indic or
     * Extended Arabic-Indic digit.
     */
    public static function containsArabicDigits(string $value): bool
    {
        return (bool) preg_match('/[\x{0660}-\x{0669}\x{06F0}-\x{06F9}]/u', $value);
    }
}

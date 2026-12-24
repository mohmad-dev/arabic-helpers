<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers;

/**
 * Normalize and validate Egyptian mobile numbers.
 *
 * Valid Egyptian mobile numbers are 11 digits locally (01xxxxxxxxx) where
 * the third digit identifies the original operator range:
 * 010 Vodafone Egypt, 011 e& Egypt (Etisalat), 012 Orange Egypt, 015 WE.
 * Note that mobile number portability means the prefix no longer guarantees
 * the current operator.
 */
final class EgyptianMobile
{
    /** @var array<string, string> */
    private const OPERATORS = [
        '010' => 'Vodafone Egypt',
        '011' => 'e& Egypt',
        '012' => 'Orange Egypt',
        '015' => 'WE',
    ];

    /**
     * Normalize a number to E.164 format (+20 followed by 10 digits),
     * or return null when it is not a valid Egyptian mobile number.
     *
     * Accepts local (01012345678), international (+20 101 234 5678),
     * 0020-prefixed and bare country-code (201012345678) forms, with
     * spaces, dashes, dots, parentheses and Arabic-Indic digits.
     */
    public static function normalize(?string $number): ?string
    {
        $local = self::toLocal($number);

        return $local === null ? null : '+20' . substr($local, 1);
    }

    /**
     * Normalize a number to local format (01xxxxxxxxx, 11 digits),
     * or return null when it is not a valid Egyptian mobile number.
     */
    public static function toLocal(?string $number): ?string
    {
        if ($number === null) {
            return null;
        }

        $digits = Digits::toWestern(trim($number));
        $digits = str_replace([' ', '-', '.', '(', ')', "\u{00A0}"], '', $digits);

        if (str_starts_with($digits, '+')) {
            $digits = substr($digits, 1);
        }

        if (!ctype_digit($digits)) {
            return null;
        }

        // 0020 1xxxxxxxxx -> 1xxxxxxxxx
        if (str_starts_with($digits, '0020')) {
            $digits = substr($digits, 4);
        } elseif (str_starts_with($digits, '20') && strlen($digits) === 12) {
            // 20 1xxxxxxxxx -> 1xxxxxxxxx
            $digits = substr($digits, 2);
        }

        // Bare national number without trunk 0: 1xxxxxxxxx -> 01xxxxxxxxx
        if (strlen($digits) === 10 && str_starts_with($digits, '1')) {
            $digits = '0' . $digits;
        }

        if (strlen($digits) !== 11 || !str_starts_with($digits, '01')) {
            return null;
        }

        if (!isset(self::OPERATORS[substr($digits, 0, 3)])) {
            return null;
        }

        return $digits;
    }

    public static function isValid(?string $number): bool
    {
        return self::toLocal($number) !== null;
    }

    /**
     * The operator the number range was originally allocated to,
     * or null for invalid numbers. Portability may have moved the
     * number to another operator since.
     */
    public static function operator(?string $number): ?string
    {
        $local = self::toLocal($number);

        return $local === null ? null : self::OPERATORS[substr($local, 0, 3)];
    }

    /**
     * Human-readable local grouping, e.g. "0101 234 5678".
     * Returns null for invalid numbers.
     */
    public static function formatLocal(?string $number): ?string
    {
        $local = self::toLocal($number);

        if ($local === null) {
            return null;
        }

        return substr($local, 0, 4) . ' ' . substr($local, 4, 3) . ' ' . substr($local, 7);
    }

    /**
     * Human-readable international grouping, e.g. "+20 101 234 5678".
     * Returns null for invalid numbers.
     */
    public static function formatInternational(?string $number): ?string
    {
        $local = self::toLocal($number);

        if ($local === null) {
            return null;
        }

        $national = substr($local, 1);

        return '+20 ' . substr($national, 0, 3) . ' ' . substr($national, 3, 3) . ' ' . substr($national, 6);
    }
}

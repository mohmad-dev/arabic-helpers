<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers;

/**
 * Normalize and validate UAE mobile numbers.
 *
 * Valid UAE mobile numbers are 10 digits locally (05xxxxxxxx).
 * The third digit identifies the original operator range:
 * 050/052/054/056 e& (Etisalat), 055/058 du.
 * Mobile number portability means the prefix no longer guarantees
 * the current operator.
 */
final class UaeMobile
{
    /** @var array<string, string> */
    private const OPERATORS = [
        '050' => 'e&', '052' => 'e&', '054' => 'e&', '056' => 'e&',
        '055' => 'du', '058' => 'du',
    ];

    /**
     * Normalize to E.164 (+971 followed by 9 digits), or null when
     * the number is not a valid UAE mobile number. Accepts local
     * (0501234567), +971, 00971 and bare 971 forms, with spaces,
     * dashes, dots, parentheses and Arabic-Indic digits.
     */
    public static function normalize(?string $number): ?string
    {
        $local = self::toLocal($number);

        return $local === null ? null : '+971' . substr($local, 1);
    }

    /** Normalize to local format (05xxxxxxxx, 10 digits), or null. */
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

        if (str_starts_with($digits, '00971')) {
            $digits = substr($digits, 5);
        } elseif (str_starts_with($digits, '971') && strlen($digits) === 12) {
            $digits = substr($digits, 3);
        }

        // Bare national number without trunk 0: 5xxxxxxxx -> 05xxxxxxxx
        if (strlen($digits) === 9 && str_starts_with($digits, '5')) {
            $digits = '0' . $digits;
        }

        if (strlen($digits) !== 10 || !str_starts_with($digits, '05')) {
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
     * Operator the range was originally allocated to, or null for
     * invalid numbers. Portability may have moved the number since.
     */
    public static function operator(?string $number): ?string
    {
        $local = self::toLocal($number);

        return $local === null ? null : self::OPERATORS[substr($local, 0, 3)];
    }

    /** Human-readable local grouping, e.g. "050 123 4567". */
    public static function formatLocal(?string $number): ?string
    {
        $local = self::toLocal($number);

        return $local === null ? null
            : substr($local, 0, 3) . ' ' . substr($local, 3, 3) . ' ' . substr($local, 6);
    }

    /** Human-readable international grouping, e.g. "+971 50 123 4567". */
    public static function formatInternational(?string $number): ?string
    {
        $local = self::toLocal($number);

        if ($local === null) {
            return null;
        }

        $national = substr($local, 1);

        return '+971 ' . substr($national, 0, 2) . ' ' . substr($national, 2, 3) . ' ' . substr($national, 5);
    }
}

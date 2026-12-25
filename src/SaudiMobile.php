<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers;

/**
 * Normalize and validate Saudi mobile numbers.
 *
 * Valid Saudi mobile numbers are 10 digits locally (05xxxxxxxx).
 * The third digit identifies the original operator range:
 * 050/053/055 STC, 054/056 Mobily, 058/059 Zain, 057 Virgin Mobile.
 * Mobile number portability means the prefix no longer guarantees
 * the current operator.
 */
final class SaudiMobile
{
    /** @var array<string, string> */
    private const OPERATORS = [
        '050' => 'STC', '053' => 'STC', '055' => 'STC',
        '054' => 'Mobily', '056' => 'Mobily',
        '058' => 'Zain', '059' => 'Zain',
        '057' => 'Virgin Mobile',
    ];

    /**
     * Normalize to E.164 (+966 followed by 9 digits), or null when
     * the number is not a valid Saudi mobile number. Accepts local
     * (0512345678), +966, 00966 and bare 966 forms, with spaces,
     * dashes, dots, parentheses and Arabic-Indic digits.
     */
    public static function normalize(?string $number): ?string
    {
        $local = self::toLocal($number);

        return $local === null ? null : '+966' . substr($local, 1);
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

        if (str_starts_with($digits, '00966')) {
            $digits = substr($digits, 5);
        } elseif (str_starts_with($digits, '966') && strlen($digits) === 12) {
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

    /** Human-readable local grouping, e.g. "0512 345 678". */
    public static function formatLocal(?string $number): ?string
    {
        $local = self::toLocal($number);

        return $local === null ? null
            : substr($local, 0, 4) . ' ' . substr($local, 4, 3) . ' ' . substr($local, 7);
    }

    /** Human-readable international grouping, e.g. "+966 51 234 5678". */
    public static function formatInternational(?string $number): ?string
    {
        $local = self::toLocal($number);

        if ($local === null) {
            return null;
        }

        $national = substr($local, 1);

        return '+966 ' . substr($national, 0, 2) . ' ' . substr($national, 2, 3) . ' ' . substr($national, 5);
    }
}

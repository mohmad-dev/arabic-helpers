<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers;

/**
 * Normalize and validate Gulf (GCC) mobile numbers beyond Saudi Arabia,
 * which has its own SaudiMobile helper: UAE, Kuwait, Qatar, Bahrain
 * and Oman.
 *
 * Local forms are ambiguous across the 8-digit countries (a bare
 * 51234567 could be Kuwaiti or Qatari), so a country code is required
 * unless the number itself carries its international prefix
 * (+971, 00965, ...). Prefix ranges follow the mobile allocations
 * regulators publish with the ITU; allocations change over time, so
 * treat a rejection of a brand-new range as "not allocated yet"
 * rather than proof the number cannot exist.
 */
final class GulfMobile
{
    /**
     * country => [calling code, national length, valid leading prefixes]
     *
     * @var array<string, array{string, int, list<string>}>
     */
    private const COUNTRIES = [
        // 9-digit national number, dialled locally with trunk 0 (050...).
        'AE' => ['971', 9, ['50', '52', '54', '55', '56', '58']],
        // 8-digit, no trunk prefix.
        'KW' => ['965', 8, ['41', '5', '6', '9']],
        'QA' => ['974', 8, ['3', '5', '6', '7']],
        'BH' => ['973', 8, ['32', '33', '34', '35', '36', '37', '38', '39']],
        'OM' => ['968', 8, ['71', '72', '74', '75', '76', '77', '78', '79', '9']],
    ];

    /** @return list<string> Supported ISO country codes. */
    public static function countries(): array
    {
        return array_keys(self::COUNTRIES);
    }

    /**
     * Normalize to E.164 (+971501234567), or null when invalid.
     * $country is an ISO code (AE, KW, QA, BH, OM); it may be omitted
     * only when the number carries its international prefix.
     */
    public static function normalize(?string $number, ?string $country = null): ?string
    {
        $parsed = self::parse($number, $country);

        return $parsed === null ? null : '+' . $parsed[0] . $parsed[1];
    }

    public static function isValid(?string $number, ?string $country = null): bool
    {
        return self::parse($number, $country) !== null;
    }

    /**
     * ISO country code for a number with an international prefix,
     * or null when it has none or is not a valid Gulf mobile.
     */
    public static function detectCountry(?string $number): ?string
    {
        $parsed = self::parse($number, null);

        return $parsed[2] ?? null;
    }

    /** Human-readable grouping, e.g. "+971 50 123 4567" / "+965 5123 4567". */
    public static function formatInternational(?string $number, ?string $country = null): ?string
    {
        $parsed = self::parse($number, $country);

        if ($parsed === null) {
            return null;
        }

        [$code, $national] = $parsed;

        return strlen($national) === 9
            ? '+' . $code . ' ' . substr($national, 0, 2) . ' ' . substr($national, 2, 3) . ' ' . substr($national, 5)
            : '+' . $code . ' ' . substr($national, 0, 4) . ' ' . substr($national, 4);
    }

    /**
     * @return array{string, string, string}|null [calling code, national number, ISO country]
     */
    private static function parse(?string $number, ?string $country): ?array
    {
        if ($number === null) {
            return null;
        }

        $digits = Digits::toWestern(trim($number));
        $digits = str_replace([' ', '-', '.', '(', ')', "\u{00A0}"], '', $digits);

        $international = false;
        if (str_starts_with($digits, '+')) {
            $digits = substr($digits, 1);
            $international = true;
        } elseif (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
            $international = true;
        }

        if ($digits === '' || !ctype_digit($digits)) {
            return null;
        }

        if ($country !== null) {
            $country = strtoupper($country);
            if (!isset(self::COUNTRIES[$country])) {
                return null;
            }
            $candidates = [$country => self::COUNTRIES[$country]];
        } else {
            if (!$international) {
                return null; // bare local numbers are ambiguous
            }
            $candidates = self::COUNTRIES;
        }

        foreach ($candidates as $iso => [$code, $length, $prefixes]) {
            $national = $digits;

            if ($international || (str_starts_with($national, $code) && strlen($national) === strlen($code) + $length)) {
                if (!str_starts_with($national, $code)) {
                    continue;
                }
                $national = substr($national, strlen($code));
            }

            // UAE local form carries a trunk 0: 0501234567 -> 501234567
            if ($iso === 'AE' && strlen($national) === $length + 1 && str_starts_with($national, '0')) {
                $national = substr($national, 1);
            }

            if (strlen($national) !== $length) {
                continue;
            }

            foreach ($prefixes as $prefix) {
                if (str_starts_with($national, $prefix)) {
                    return [$code, $national, $iso];
                }
            }
        }

        return null;
    }
}

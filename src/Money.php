<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers;

/**
 * Egyptian pound (EGP) amount formatting for invoices, receipts and
 * storefronts. Formatting only — amounts stay float/string in your code;
 * use integer piasters or a money library for arithmetic.
 */
final class Money
{
    /**
     * Format an amount in EGP.
     *
     * Examples:
     *   Money::formatEgp(1234.5)                    -> "1,234.50 ج.م."
     *   Money::formatEgp(1234.5, arabicDigits: true)-> "١٬٢٣٤٫٥٠ ج.م."
     *   Money::formatEgp(99, decimals: 0)           -> "99 ج.م."
     *   Money::formatEgp(99, symbol: 'EGP')         -> "99.00 EGP"
     *   Money::formatEgp(-50)                       -> "-50.00 ج.م."
     */
    public static function formatEgp(
        int|float|string $amount,
        int $decimals = 2,
        bool $arabicDigits = false,
        string $symbol = 'ج.م.',
    ): string {
        $value = (float) Digits::toWestern(str_replace(',', '', (string) $amount));
        $decimals = max(0, $decimals);

        if ($arabicDigits) {
            // Arabic thousands separator ٬ (U+066C) and decimal separator ٫ (U+066B).
            $formatted = number_format($value, $decimals, "\u{066B}", "\u{066C}");
            $formatted = Digits::toArabicIndic($formatted);
        } else {
            $formatted = number_format($value, $decimals, '.', ',');
        }

        return $symbol === '' ? $formatted : $formatted . ' ' . $symbol;
    }

    /**
     * Convert piasters (قرش) to a formatted EGP string.
     * 100 piasters = 1 EGP.
     */
    public static function formatPiasters(int $piasters, bool $arabicDigits = false): string
    {
        return self::formatEgp($piasters / 100, arabicDigits: $arabicDigits);
    }
}

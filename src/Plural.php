<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers;

use InvalidArgumentException;

/**
 * Arabic pluralization following the CLDR plural categories for Arabic:
 *
 *   zero   n = 0                 "لا منتجات" / "0 منتج"
 *   one    n = 1                 "منتج واحد"
 *   two    n = 2                 "منتجان"
 *   few    n % 100 in 3..10      "5 منتجات"
 *   many   n % 100 in 11..99     "25 منتجًا"
 *   other  everything else       "100 منتج"
 */
final class Plural
{
    /**
     * The CLDR plural category for a count: zero|one|two|few|many|other.
     */
    public static function category(int|float $count): string
    {
        $n = abs($count);

        if ($n == 0) {
            return 'zero';
        }
        if ($n == 1) {
            return 'one';
        }
        if ($n == 2) {
            return 'two';
        }

        if (floor((float) $n) !== (float) $n) {
            return 'other';
        }

        $mod100 = ((int) $n) % 100;

        if ($mod100 >= 3 && $mod100 <= 10) {
            return 'few';
        }
        if ($mod100 >= 11 && $mod100 <= 99) {
            return 'many';
        }

        return 'other';
    }

    /**
     * Pick the right word form for a count, without the number.
     *
     * $forms must provide at least 'few', 'many' and 'other';
     * 'zero', 'one' and 'two' fall back to 'other' when omitted.
     *
     * @param array{zero?: string, one?: string, two?: string, few: string, many: string, other: string} $forms
     */
    public static function form(int|float $count, array $forms): string
    {
        foreach (['few', 'many', 'other'] as $required) {
            if (!isset($forms[$required])) {
                throw new InvalidArgumentException("Plural forms must include '{$required}'.");
            }
        }

        return $forms[self::category($count)] ?? $forms['other'];
    }

    /**
     * A full count label, e.g. "منتج واحد", "منتجان", "5 منتجات",
     * "25 منتجًا", "100 منتج".
     *
     * For one/two the number is omitted when the form already implies it
     * (pass $alwaysShowCount to force "1 منتج" style output).
     *
     * @param array{zero?: string, one?: string, two?: string, few: string, many: string, other: string} $forms
     */
    public static function label(
        int|float $count,
        array $forms,
        bool $arabicDigits = false,
        bool $alwaysShowCount = false,
    ): string {
        $category = self::category($count);
        $form = self::form($count, $forms);

        if (!$alwaysShowCount && ($category === 'one' || $category === 'two'
            || ($category === 'zero' && isset($forms['zero'])))) {
            return $form;
        }

        $number = self::formatCount($count, $arabicDigits);

        return $number . ' ' . $form;
    }

    private static function formatCount(int|float $count, bool $arabicDigits): string
    {
        $formatted = floor((float) $count) === (float) $count
            ? number_format($count, 0, '.', ',')
            : rtrim(rtrim(number_format($count, 2, '.', ','), '0'), '.');

        if ($arabicDigits) {
            $formatted = str_replace(',', "\u{066C}", $formatted);
            $formatted = str_replace('.', "\u{066B}", $formatted);
            $formatted = Digits::toArabicIndic($formatted);
        }

        return $formatted;
    }
}

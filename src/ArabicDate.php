<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers;

use DateTimeInterface;
use InvalidArgumentException;

/**
 * Arabic Gregorian month and weekday names, with Egyptian dialect
 * month variants (يناير، فبراير، مارس...) alongside the standard
 * Levantine/Gulf names (كانون الثاني، شباط، آذار...).
 *
 * This formats Gregorian dates only; it does not convert to Hijri.
 */
final class ArabicDate
{
    /** @var array<int, string> Standard (Levantine/Gulf) month names, 1-12. */
    private const MONTHS_STANDARD = [
        1 => 'كانون الثاني', 2 => 'شباط', 3 => 'آذار', 4 => 'نيسان',
        5 => 'أيار', 6 => 'حزيران', 7 => 'تموز', 8 => 'آب',
        9 => 'أيلول', 10 => 'تشرين الأول', 11 => 'تشرين الثاني', 12 => 'كانون الأول',
    ];

    /** @var array<int, string> Egyptian month names, 1-12. */
    private const MONTHS_EGYPTIAN = [
        1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
        5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
        9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر',
    ];

    /** @var array<int, string> Weekday names keyed by ISO-8601 day (1 = Monday). */
    private const WEEKDAYS = [
        1 => 'الاثنين', 2 => 'الثلاثاء', 3 => 'الأربعاء', 4 => 'الخميس',
        5 => 'الجمعة', 6 => 'السبت', 7 => 'الأحد',
    ];

    /**
     * Arabic name of a Gregorian month (1-12).
     *
     * @param string $variant 'egyptian' (default) or 'standard'
     */
    public static function monthName(int $month, string $variant = 'egyptian'): string
    {
        $names = match ($variant) {
            'egyptian' => self::MONTHS_EGYPTIAN,
            'standard' => self::MONTHS_STANDARD,
            default => throw new InvalidArgumentException(
                "Unknown variant '{$variant}', expected 'egyptian' or 'standard'."
            ),
        };

        if (!isset($names[$month])) {
            throw new InvalidArgumentException("Month must be between 1 and 12, got {$month}.");
        }

        return $names[$month];
    }

    /** Arabic weekday name for a date, e.g. "الجمعة". */
    public static function weekdayName(DateTimeInterface $date): string
    {
        return self::WEEKDAYS[(int) $date->format('N')];
    }

    /**
     * Format a date in Arabic, e.g. "25 ديسمبر 2026" or, with
     * $withWeekday, "الجمعة، 25 ديسمبر 2026". Pass $arabicDigits
     * for Arabic-Indic digits: "٢٥ ديسمبر ٢٠٢٦".
     */
    public static function format(
        DateTimeInterface $date,
        string $variant = 'egyptian',
        bool $withWeekday = false,
        bool $arabicDigits = false,
    ): string {
        $text = $date->format('j') . ' '
            . self::monthName((int) $date->format('n'), $variant) . ' '
            . $date->format('Y');

        if ($withWeekday) {
            $text = self::weekdayName($date) . '، ' . $text;
        }

        return $arabicDigits ? Digits::toArabicIndic($text) : $text;
    }
}

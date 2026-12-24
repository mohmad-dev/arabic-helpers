<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers;

/**
 * URL slugs from Arabic (and mixed Arabic/Latin) titles.
 *
 * Arabic letters are transliterated to Latin so slugs stay ASCII and
 * shareable; the transliteration is a practical approximation aimed at
 * readable URLs, not a scholarly romanization.
 */
final class Slug
{
    /** @var array<string, string> */
    private const TRANSLITERATION = [
        'ا' => 'a', 'إ' => 'i', 'أ' => 'a', 'آ' => 'a', 'ٱ' => 'a',
        'ب' => 'b', 'ت' => 't', 'ث' => 'th', 'ج' => 'j', 'ح' => 'h',
        'خ' => 'kh', 'د' => 'd', 'ذ' => 'dh', 'ر' => 'r', 'ز' => 'z',
        'س' => 's', 'ش' => 'sh', 'ص' => 's', 'ض' => 'd', 'ط' => 't',
        'ظ' => 'z', 'ع' => 'a', 'غ' => 'gh', 'ف' => 'f', 'ق' => 'q',
        'ك' => 'k', 'ل' => 'l', 'م' => 'm', 'ن' => 'n', 'ه' => 'h',
        'ة' => 'a', 'و' => 'w', 'ؤ' => 'w', 'ي' => 'y', 'ى' => 'a',
        'ئ' => 'y', 'ء' => '', 'پ' => 'p', 'چ' => 'ch', 'ڤ' => 'v',
        'گ' => 'g', 'ژ' => 'zh',
    ];

    /**
     * Build an ASCII slug, e.g. "أفضل عيادات الأسنان في بني سويف"
     * becomes "afdl-ayadat-alasnan-fy-bny-swyf".
     *
     * Latin text is lowercased, Arabic-Indic digits become Western
     * digits, and anything that is not [a-z0-9] collapses into the
     * separator. Returns an empty string when nothing usable remains.
     */
    public static function slugify(string $text, string $separator = '-'): string
    {
        $text = ArabicText::removeDiacritics($text);
        $text = str_replace("\u{0640}", '', $text); // tatweel
        $text = Digits::toWestern($text);
        $text = strtr($text, self::TRANSLITERATION);
        $text = mb_strtolower($text, 'UTF-8');

        $quoted = preg_quote($separator, '/');
        $text = (string) preg_replace('/[^a-z0-9]+/', $separator, $text);
        $text = (string) preg_replace('/' . $quoted . '+/', $separator, $text);

        return trim($text, $separator);
    }
}

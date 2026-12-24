<?php

declare(strict_types=1);

namespace MohmadDev\ArabicHelpers;

/**
 * Arabic text normalization, useful for search indexing and matching
 * user input typed with inconsistent letter forms.
 */
final class ArabicText
{
    /**
     * Normalize Arabic text.
     *
     * @param bool $normalizeAlef       إ أ آ ٱ -> ا
     * @param bool $normalizeYa         ى -> ي and ئ -> ي
     * @param bool $normalizeTaMarbuta  ة -> ه (off by default; changes meaning in some words)
     * @param bool $normalizeHamza      ؤ -> و
     * @param bool $removeDiacritics    strip tashkeel (fatha, damma, shadda, …)
     * @param bool $removeTatweel       strip kashida ـ
     * @param bool $normalizeDigits     Arabic-Indic digits -> Western digits
     * @param bool $collapseWhitespace  trim and collapse runs of whitespace to one space
     */
    public static function normalize(
        string $text,
        bool $normalizeAlef = true,
        bool $normalizeYa = true,
        bool $normalizeTaMarbuta = false,
        bool $normalizeHamza = true,
        bool $removeDiacritics = true,
        bool $removeTatweel = true,
        bool $normalizeDigits = false,
        bool $collapseWhitespace = true,
    ): string {
        if ($removeDiacritics) {
            $text = self::removeDiacritics($text);
        }

        if ($removeTatweel) {
            $text = str_replace("\u{0640}", '', $text);
        }

        $map = [];

        if ($normalizeAlef) {
            $map += ['إ' => 'ا', 'أ' => 'ا', 'آ' => 'ا', 'ٱ' => 'ا'];
        }

        if ($normalizeYa) {
            $map += ['ى' => 'ي', 'ئ' => 'ي'];
        }

        if ($normalizeTaMarbuta) {
            $map += ['ة' => 'ه'];
        }

        if ($normalizeHamza) {
            $map += ['ؤ' => 'و'];
        }

        if ($map !== []) {
            $text = strtr($text, $map);
        }

        if ($normalizeDigits) {
            $text = Digits::toWestern($text);
        }

        if ($collapseWhitespace) {
            $text = trim((string) preg_replace('/\s+/u', ' ', $text));
        }

        return $text;
    }

    /**
     * Remove tashkeel (vowel marks): fathatan..sukun, superscript alef,
     * and Quranic annotation marks in the common ranges.
     */
    public static function removeDiacritics(string $text): string
    {
        return (string) preg_replace(
            '/[\x{064B}-\x{065F}\x{0670}\x{06D6}-\x{06DC}\x{06DF}-\x{06E4}\x{06E7}\x{06E8}\x{06EA}-\x{06ED}]/u',
            '',
            $text,
        );
    }

    /**
     * Whether the string contains at least one Arabic letter.
     */
    public static function containsArabic(string $text): bool
    {
        return (bool) preg_match('/[\x{0600}-\x{06FF}]/u', $text);
    }

    /**
     * Ratio of Arabic letters to all letters in the string (0.0–1.0).
     * Returns 0.0 when the string contains no letters.
     */
    public static function arabicRatio(string $text): float
    {
        $letters = preg_match_all('/\p{L}/u', $text);
        if ($letters === 0 || $letters === false) {
            return 0.0;
        }

        $arabic = preg_match_all('/[\x{0621}-\x{064A}\x{066E}-\x{06D3}]/u', $text);

        return ($arabic ?: 0) / $letters;
    }
}

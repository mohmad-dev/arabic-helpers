# arabic-helpers

Framework-agnostic PHP helpers for Arabic text and Egyptian data — the
small utilities every Arabic/RTL product ends up rewriting: Egyptian
Egyptian and Saudi mobile numbers, Arabic-Indic digits, Arabic slugs,
text normalization for search, EGP money formatting, correct Arabic
pluralization, and Arabic date/month names.

No framework dependency in the core. Works in plain PHP, Laravel,
Symfony, WordPress, or anywhere Composer runs.

## Requirements

- PHP 8.2+
- ext-mbstring

## Installation

```bash
composer require mohmad-dev/arabic-helpers
```

## Usage

### Egyptian mobile numbers

```php
use MohmadDev\ArabicHelpers\EgyptianMobile;

EgyptianMobile::normalize('0101 234 5678');        // "+201012345678"
EgyptianMobile::normalize('+20 111 234 5678');     // "+201112345678"
EgyptianMobile::normalize('٠١٢١٢٣٤٥٦٧٨');          // "+201212345678" (Arabic-Indic digits)
EgyptianMobile::normalize('01312345678');          // null (not a valid prefix)
EgyptianMobile::isValid('01512345678');            // true
EgyptianMobile::toLocal('+201012345678');          // "01012345678"
EgyptianMobile::formatLocal('01012345678');        // "0101 234 5678"
EgyptianMobile::formatInternational('01012345678');// "+20 101 234 5678"
EgyptianMobile::operator('01012345678');           // "Vodafone Egypt" (original range;
                                                   // portability may have moved it)
```

Valid prefixes: `010` Vodafone Egypt, `011` e& Egypt, `012` Orange
Egypt, `015` WE. Local, `+20`, `0020`, bare country-code and bare
national forms are all accepted, with spaces, dashes, dots,
parentheses, and Arabic-Indic digits.

### Digits

```php
use MohmadDev\ArabicHelpers\Digits;

Digits::toWestern('السعر ٢٥٠ جنيه');       // "السعر 250 جنيه"
Digits::toArabicIndic('سنة 2026');          // "سنة ٢٠٢٦"
Digits::toExtendedArabicIndic('2026');      // "۲۰۲۶"
Digits::containsArabicDigits('رقم ٥');      // true
```

### Arabic text normalization (for search & matching)

```php
use MohmadDev\ArabicHelpers\ArabicText;

ArabicText::normalize('أحمد إبراهيم آمن');                    // "احمد ابراهيم امن"
ArabicText::normalize('بِسْمِ اللَّهِ');                      // "بسم الله" (diacritics removed)
ArabicText::normalize('على مصطفى');                           // "علي مصطفي" (ى -> ي)
ArabicText::normalize('مدرسة', normalizeTaMarbuta: true);     // "مدرسه" (ة -> ه, opt-in)
ArabicText::normalize('سنة ٢٠٢٦', normalizeDigits: true);     // "سنة 2026"
ArabicText::containsArabic('hello مرحبا');                    // true
ArabicText::arabicRatio('اب cd');                             // 0.5
```

Every rule is an option: alef forms, ya, ta marbuta, hamza,
diacritics (tashkeel), tatweel, digits, whitespace collapsing.

### Slugs

```php
use MohmadDev\ArabicHelpers\Slug;

Slug::slugify('أفضل عيادات الأسنان');        // "afdl-ayadat-alasnan"
Slug::slugify('Laravel شرح كامل');            // "laravel-shrh-kaml"
Slug::slugify('عيادة ٢٠٢٦');                 // "ayada-2026"
Slug::slugify('أفضل عيادات', '_');            // "afdl_ayadat"
```

Arabic letters are transliterated so slugs stay ASCII and shareable.
It is a practical approximation for readable URLs, not scholarly
romanization.

### EGP money formatting

```php
use MohmadDev\ArabicHelpers\Money;

Money::formatEgp(1234.5);                          // "1,234.50 ج.م."
Money::formatEgp(1234.5, arabicDigits: true);      // "١٬٢٣٤٫٥٠ ج.م."
Money::formatEgp(99, decimals: 0);                 // "99 ج.م."
Money::formatEgp(99, symbol: 'EGP');               // "99.00 EGP"
Money::formatPiasters(150);                        // "1.50 ج.م."
```

Formatting only — keep amounts as integer piasters or use a money
library for arithmetic.

### Arabic pluralization

Arabic has six CLDR plural categories. `Plural` picks the right form
for any count:

```php
use MohmadDev\ArabicHelpers\Plural;

$forms = [
    'zero'  => 'لا منتجات',
    'one'   => 'منتج واحد',
    'two'   => 'منتجان',
    'few'   => 'منتجات',   // 3–10
    'many'  => 'منتجًا',   // 11–99
    'other' => 'منتج',     // 100, 101, 200, …
];

Plural::label(0, $forms);    // "لا منتجات"
Plural::label(1, $forms);    // "منتج واحد"
Plural::label(2, $forms);    // "منتجان"
Plural::label(5, $forms);    // "5 منتجات"
Plural::label(25, $forms);   // "25 منتجًا"
Plural::label(100, $forms);  // "100 منتج"
Plural::label(5, $forms, arabicDigits: true); // "٥ منتجات"
Plural::category(103);       // "few"
```

### Saudi mobile numbers

```php
use MohmadDev\ArabicHelpers\SaudiMobile;

SaudiMobile::normalize('0501 234 567');       // "+966501234567"
SaudiMobile::normalize('+966 54 123 4567');   // "+966541234567"
SaudiMobile::isValid('0511234567');           // false (unknown prefix)
SaudiMobile::operator('0581234567');          // "Zain" (original range)
SaudiMobile::formatInternational('0501234567'); // "+966 50 123 4567"
```

### Gulf mobile numbers (UAE, Kuwait, Qatar, Bahrain, Oman)

Bare local numbers are ambiguous across the 8-digit countries, so pass
the ISO country code — or use the international prefix and let it be
detected.

```php
use MohmadDev\ArabicHelpers\GulfMobile;

GulfMobile::normalize('0501234567', 'AE');    // "+971501234567"
GulfMobile::normalize('51234567', 'KW');      // "+96551234567"
GulfMobile::normalize('+974 7123 4567');      // "+97471234567"
GulfMobile::detectCountry('+96891234567');    // "OM"
GulfMobile::isValid('51234567');              // false (country required)
```

### Arabic dates

```php
use MohmadDev\ArabicHelpers\ArabicDate;

$date = new DateTimeImmutable('2026-12-25');
ArabicDate::format($date);                              // "25 ديسمبر 2026"
ArabicDate::format($date, withWeekday: true);           // "الجمعة، 25 ديسمبر 2026"
ArabicDate::format($date, arabicDigits: true);          // "٢٥ ديسمبر ٢٠٢٦"
ArabicDate::monthName(1, 'standard');                   // "كانون الثاني"
ArabicDate::monthName(1);                               // "يناير" (Egyptian, default)
```

Gregorian dates only — no Hijri conversion.

### Shortcuts

```php
use MohmadDev\ArabicHelpers\Arabic;

Arabic::normalizeText('أحمد');
Arabic::slug('أفضل عيادات');
Arabic::normalizeMobile('0101 234 5678');
Arabic::egp(250);
Arabic::plural(3, $forms);
Arabic::arabicDate(new DateTimeImmutable());
Arabic::normalizeSaudiMobile('0501234567');
Arabic::normalizeGulfMobile('51234567', 'KW');
```

## Development

```bash
composer install
composer test
```

## Contributing

Issues and pull requests are welcome — see
[CONTRIBUTING.md](CONTRIBUTING.md). Real-world edge cases (dialects,
number formats, plural forms) are especially valuable.

## License

MIT — see [LICENSE](LICENSE).

---

## بالعربي

مكتبة PHP خفيفة من غير أي اعتماد على فريمورك، بتجمع الأدوات اللي كل
منتج عربي بيحتاجها وبيعيد كتابتها كل مرة:

- **أرقام الموبايل المصرية**: تحويل أي صيغة (محلي، `+20`، `0020`،
  أرقام عربية ٠١٢) لصيغة موحدة `+20...` والتحقق من البادئات
  010 / 011 / 012 / 015.
- **الأرقام**: تحويل بين الأرقام الغربية (0123) والعربية (٠١٢٣).
- **تطبيع النص العربي** للبحث: توحيد الألف والياء، إزالة التشكيل
  والتطويل، وتحويل التاء المربوطة اختياريًا.
- **روابط (Slugs)** من عناوين عربية بحروف لاتينية قابلة للمشاركة.
- **تنسيق الجنيه المصري**: `1,234.50 ج.م.` أو بالأرقام العربية
  `١٬٢٣٤٫٥٠ ج.م.`.
- **الجمع العربي الصحيح** حسب قواعد CLDR: منتج واحد، منتجان،
  5 منتجات، 25 منتجًا، 100 منتج.

التثبيت:

```bash
composer require mohmad-dev/arabic-helpers
```

المساهمات مرحب بها، خصوصًا حالات حقيقية من لهجات وبلاد عربية مختلفة.


## UAE mobile numbers / أرقام موبايل الإمارات

```php
use MohmadDev\ArabicHelpers\UaeMobile;

UaeMobile::normalize('050 123 4567');        // "+971501234567"
UaeMobile::normalize('+971 55 123 4567');    // "+971551234567"
UaeMobile::normalize('٠٥٠١٢٣٤٥٦٧');          // "+971501234567" (Arabic-Indic digits)
UaeMobile::normalize('0511234567');          // null (not a valid prefix)
UaeMobile::isValid('0581234567');            // true
UaeMobile::toLocal('+971501234567');         // "0501234567"
UaeMobile::formatLocal('0501234567');        // "050 123 4567"
UaeMobile::formatInternational('0501234567');// "+971 50 123 4567"
UaeMobile::operator('0501234567');           // "e&" (original range; portability may have moved it)
```

Valid prefixes: `050`/`052`/`054`/`056` e& (Etisalat), `055`/`058` du. Local, `+971`, `00971`, bare country-code and bare national forms are all accepted, with spaces, dashes, dots, parentheses, and Arabic-Indic digits.

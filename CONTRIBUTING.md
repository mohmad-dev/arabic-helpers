# Contributing

Thanks for helping improve arabic-helpers! Contributions in English or
Arabic are both welcome.

## Getting started

```bash
git clone https://github.com/mohmad-dev/arabic-helpers.git
cd arabic-helpers
composer install
composer test
```

Requirements: PHP 8.2+ and ext-mbstring.

## Guidelines

- **Keep the core framework-agnostic.** No Laravel/Symfony dependencies
  in `src/`. Framework integrations belong in separate packages.
- **Every change needs tests.** Add cases to the matching file in
  `tests/`; bug fixes should include a test that fails before the fix.
- **Real-world examples win.** If you hit an edge case in production
  (a dialect spelling, a phone format, a plural form), include the
  exact input in your issue or test.
- **Match the existing style:** `declare(strict_types=1)`, final
  classes, static helpers, docblocks with examples.
- Run `composer test` before opening a pull request; CI runs the suite
  on PHP 8.2, 8.3 and 8.4.

## Reporting bugs

Open an issue with:

1. The input you passed (exact string).
2. What you expected.
3. What you got.
4. PHP version.

## Ideas especially welcome

- Phone number helpers for other Arab countries.
- Arabic date/number-to-words helpers.
- Hijri date formatting.
- Additional transliteration improvements for slugs.

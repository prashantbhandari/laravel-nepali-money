# Changelog

All notable changes to `laravel-nepali-money` will be documented in this file.

## v0.2.0 - 2026-12-21

- Add `NepaliMoney::words()` to write an amount in Nepali words, e.g. `NepaliMoney::words('123456.50')` returns "एक लाख तेइस हजार चार सय छपन्न रुपैयाँ पचास पैसा मात्र". Scale words go up to पद्म, and negative amounts start with "ऋण". The trailing "मात्र" is added by default; pass `matra: false` to leave it out.

## v0.1.0 - 2026-12-19

- Add `NepaliMoney::format()` with lakh/crore grouping and optional Devanagari digits.
- Add `trimZeroPaisa` option to `NepaliMoney::format()` to omit `.00` for whole-rupee amounts.
- Require PHP 8.3+ and Laravel 12 or 13 (Laravel 11 is no longer supported).

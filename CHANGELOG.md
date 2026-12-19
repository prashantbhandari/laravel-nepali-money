# Changelog

All notable changes to `laravel-nepali-money` will be documented in this file.

## v0.1.0 - 2026-12-19

- Add `NepaliMoney::format()` with lakh/crore grouping and optional Devanagari digits.
- Add `trimZeroPaisa` option to `NepaliMoney::format()` to omit `.00` for whole-rupee amounts.
- Require PHP 8.3+ and Laravel 12 or 13 (Laravel 11 is no longer supported).

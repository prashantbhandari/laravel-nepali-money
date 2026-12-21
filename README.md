# Laravel Nepali Money

[![Latest Version on Packagist](https://img.shields.io/packagist/v/prashantbhandari/laravel-nepali-money.svg?style=flat-square)](https://packagist.org/packages/prashantbhandari/laravel-nepali-money)
[![Tests](https://img.shields.io/github/actions/workflow/status/prashantbhandari/laravel-nepali-money/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/prashantbhandari/laravel-nepali-money/actions?query=workflow%3Arun-tests+branch%3Amain)
[![Code Style](https://img.shields.io/github/actions/workflow/status/prashantbhandari/laravel-nepali-money/fix-php-code-style-issues.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/prashantbhandari/laravel-nepali-money/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/prashantbhandari/laravel-nepali-money.svg?style=flat-square)](https://packagist.org/packages/prashantbhandari/laravel-nepali-money)

Format Nepali Rupee (NPR) amounts in Laravel with lakh/crore grouping, optional Devanagari digits and the amount in Nepali words.

```php
use NepaliMoney;

NepaliMoney::format(12345678);                  // "1,23,45,678.00"
NepaliMoney::format(123456, devanagari: true);  // "१,२३,४५६.००"
NepaliMoney::format(1500, trimZeroPaisa: true); // "1,500"
NepaliMoney::words('123456.50');                // "एक लाख तेइस हजार चार सय छपन्न रुपैयाँ पचास पैसा मात्र"
```

Amounts are never handled as floats. Every input is parsed into an integer number of paisa first, so there are no rounding errors.

## Requirements

- PHP 8.3 or newer
- Laravel 12 or 13

## Installation

```bash
composer require prashantbhandari/laravel-nepali-money
```

The service provider and the `NepaliMoney` facade are registered automatically.

## Usage

### Lakh/crore grouping

The last three rupee digits are grouped together, and every group before them has two digits. Two decimal places are shown by default.

```php
NepaliMoney::format(1000);         // "1,000.00"
NepaliMoney::format(100000);       // "1,00,000.00"
NepaliMoney::format(12345678);     // "1,23,45,678.00"
NepaliMoney::format(-123456);      // "-1,23,456.00"
```

### Accepted input

`format()` and `words()` accept an `int` or a `string`, given in **rupees**:

- An `int` is whole rupees: `1500` means रु 1,500.
- A `string` may include up to two decimal places, thousands commas, surrounding whitespace and a leading minus sign.

```php
NepaliMoney::format('1234567.5');  // "12,34,567.50"
NepaliMoney::format('1,234.50');   // "1,234.50"
NepaliMoney::format('0.05');       // "0.05"
```

Floats are not accepted. Pass the amount as a string instead, e.g. a value read from a `DECIMAL` database column.

A string with more than two decimal places, or anything that isn't a number, throws an `InvalidArgumentException`. The value is never rounded silently:

```php
NepaliMoney::format('12.345');     // throws InvalidArgumentException
NepaliMoney::words('abc');         // throws InvalidArgumentException
```

### Devanagari digits

```php
NepaliMoney::format(123456, devanagari: true);  // "१,२३,४५६.००"
```

### Hiding zero paisa

With `trimZeroPaisa: true`, `.00` is left off whole-rupee amounts. Amounts with paisa always keep both decimal places.

```php
NepaliMoney::format('1500.00', trimZeroPaisa: true);                  // "1,500"
NepaliMoney::format('1500.75', trimZeroPaisa: true);                  // "1,500.75"
NepaliMoney::format(1500, devanagari: true, trimZeroPaisa: true);     // "१,५००"
```

### Amount in words

`words()` writes an amount in Nepali words. It accepts the same input as `format()`.

```php
NepaliMoney::words('123456.50');  // "एक लाख तेइस हजार चार सय छपन्न रुपैयाँ पचास पैसा मात्र"
NepaliMoney::words(12345678);     // "एक करोड तेइस लाख पैंतालीस हजार छ सय अठहत्तर रुपैयाँ मात्र"
NepaliMoney::words('0.05');       // "पाँच पैसा मात्र"
NepaliMoney::words(0);            // "शून्य रुपैयाँ मात्र"
NepaliMoney::words(-25);          // "ऋण पच्चीस रुपैयाँ मात्र"
```

Scale words: सय, हजार, लाख, करोड, अर्ब, खर्ब, नील, पद्म. Each number from 1 to 99 has its own word in Nepali, so the words always read naturally (for example, छपन्न for 56, not "पचास छ").

How the words are built:

- Groups that are zero are skipped: `100005` is "एक लाख पाँच रुपैयाँ मात्र".
- Zero paisa is left out, and so are zero rupees when there is paisa: `'0.05'` is "पाँच पैसा मात्र".
- Zero is "शून्य रुपैयाँ मात्र".
- A negative amount starts with "ऋण" (minus).

The words end with "मात्र" ("only") by default, as on cheques and receipts. Pass `matra: false` to leave it out:

```php
NepaliMoney::words('123456.50', matra: false);  // "एक लाख तेइस हजार चार सय छपन्न रुपैयाँ पचास पैसा"
```

### Without the facade

`format()` and `words()` are static methods, so you can also call the class directly:

```php
use PrashantBhandari\NepaliMoney\NepaliMoney;

NepaliMoney::format(12345678);  // "1,23,45,678.00"
NepaliMoney::words(12345678);   // "एक करोड तेइस लाख पैंतालीस हजार छ सय अठहत्तर रुपैयाँ मात्र"
```

## Testing

```bash
composer test      # Pest
composer analyse   # PHPStan
composer format    # Pint
```

## Changelog

See [CHANGELOG](CHANGELOG.md) for what has changed recently.

## Security

Please report security vulnerabilities privately through [GitHub security advisories](../../security/advisories/new) rather than in a public issue.

## Credits

- [Prashant Bhandari](https://github.com/prashantbhandari)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). See the [License File](LICENSE.md) for more information.

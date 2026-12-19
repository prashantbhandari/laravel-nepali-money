<?php

namespace PrashantBhandari\NepaliMoney;

use PrashantBhandari\NepaliMoney\Support\Amount;
use PrashantBhandari\NepaliMoney\Support\Digits;
use PrashantBhandari\NepaliMoney\Support\Grouping;

/**
 * Formats Nepali rupee (NPR) amounts.
 */
class NepaliMoney
{
    /**
     * Format a rupee amount with lakh/crore grouping and two decimals.
     *
     * The input is parsed to integer paisa first (see Amount::parse), so no
     * floating-point arithmetic is involved.
     *
     * @param  int|string  $amount  Amount in rupees, e.g. 1234567, "1234567.5" or "1,234.50".
     * @param  bool  $devanagari  Render digits in Devanagari (१,२३,४५६.००) instead of ASCII.
     * @param  bool  $trimZeroPaisa  Omit ".00" when the amount is whole rupees ("1234.00" => "1,234");
     *                               non-zero paisa is always shown ("1234.5" => "1,234.50").
     * @return string e.g. "12,34,567.50".
     *
     * @throws \InvalidArgumentException If a string amount is invalid.
     */
    public static function format(int|string $amount, bool $devanagari = false, bool $trimZeroPaisa = false): string
    {
        $formatted = Grouping::format(Amount::parse($amount), $trimZeroPaisa);

        return $devanagari ? Digits::toDevanagari($formatted) : $formatted;
    }
}

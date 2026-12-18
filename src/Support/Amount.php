<?php

namespace PrashantBhandari\NepaliMoney\Support;

use InvalidArgumentException;

/**
 * Converts user-supplied rupee amounts into integer paisa.
 *
 * Money is never held in floats: every amount is normalised to an integer
 * number of paisa (1 rupee = 100 paisa) before any further processing.
 */
final class Amount
{
    /**
     * Parse a rupee amount into integer paisa.
     *
     * - An int is treated as whole rupees (5 => 500).
     * - A string may contain thousands commas, surrounding whitespace, a
     *   leading minus sign and at most two decimal places ("-1,234.5" => -123450).
     *
     * Input with more than two decimals is rejected rather than rounded, so no
     * precision is silently lost.
     *
     * @param  int|string  $input  Amount in rupees.
     * @return int Amount in paisa.
     *
     * @throws InvalidArgumentException If the string is not a valid amount.
     */
    public static function parse(int|string $input): int
    {
        // Whole rupees: just scale to paisa.
        if (is_int($input)) {
            return $input * 100;
        }

        // Normalise: drop surrounding whitespace and thousands separators.
        $value = str_replace(',', '', trim($input));

        // Capture groups: 1 = optional minus, 2 = rupees, 3 = optional 1-2 digit decimals.
        if (! preg_match('/^(-)?(\d+)(?:\.(\d{1,2}))?$/', $value, $m)) {
            throw new InvalidArgumentException("Invalid amount: '{$input}'.");
        }

        // Right-pad decimals to two digits so ".5" means 50 paisa, not 5.
        $paisa = (int) $m[2] * 100 + (int) str_pad($m[3] ?? '', 2, '0');

        // Apply the sign last so values such as "-0.07" keep their sign.
        return $m[1] === '-' ? -$paisa : $paisa;
    }
}

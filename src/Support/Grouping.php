<?php

namespace PrashantBhandari\NepaliMoney\Support;

/**
 * Formats integer paisa using the Nepali/Indian lakh-crore digit grouping.
 */
final class Grouping
{
    /**
     * Format integer paisa as rupees with lakh/crore grouping.
     *
     * The last three rupee digits form one group; every group before that has
     * two digits (1,23,45,678.00). Renders two decimal places, unless
     * $trimZeroPaisa is set and the paisa part is zero (1,23,45,678).
     *
     * Note: the argument is paisa, not rupees (100000 => "1,000.00").
     *
     * @param  int  $paisa  Amount in paisa; may be negative.
     * @param  bool  $trimZeroPaisa  Omit ".00" for whole-rupee amounts; non-zero paisa is always shown.
     * @return string e.g. "1,23,45,678.00" or "-1,23,456.00".
     */
    public static function format(int $paisa, bool $trimZeroPaisa = false): string
    {
        $negative = $paisa < 0;

        // Work on the absolute value as a string, left-padded to at least three
        // digits so amounts under one rupee still get a "0" rupee part ("0.05").
        $digits = str_pad((string) abs($paisa), 3, '0', STR_PAD_LEFT);

        // Split off the last two digits as paisa; the rest is rupees.
        $rupees = substr($digits, 0, -2);
        $decimals = substr($digits, -2);

        if (strlen($rupees) > 3) {
            // Last three rupee digits stay together (the thousands group)...
            $tail = substr($rupees, -3);
            $head = substr($rupees, 0, -3);

            // ...and the remainder is grouped in twos from the right. Reversing
            // lets str_split chunk from the right-hand side.
            $head = strrev(implode(',', str_split(strrev($head), 2)));

            $rupees = $head.','.$tail;
        }

        $sign = $negative ? '-' : '';

        if ($trimZeroPaisa && $decimals === '00') {
            return $sign.$rupees;
        }

        return $sign.$rupees.'.'.$decimals;
    }
}

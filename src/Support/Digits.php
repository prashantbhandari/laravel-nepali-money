<?php

namespace PrashantBhandari\NepaliMoney\Support;

/**
 * Digit-script conversion helpers.
 */
final class Digits
{
    /**
     * Replace ASCII digits (0-9) with Devanagari digits (०-९).
     *
     * Non-digit characters such as commas, dots and the minus sign are left
     * untouched, so a formatted amount can be passed straight in.
     *
     * @param  string  $value  e.g. "-1,23,456.07".
     * @return string e.g. "-१,२३,४५६.०७".
     */
    public static function toDevanagari(string $value): string
    {
        return strtr($value, [
            '0' => '०', '1' => '१', '2' => '२', '3' => '३', '4' => '४',
            '5' => '५', '6' => '६', '7' => '७', '8' => '८', '9' => '९',
        ]);
    }
}

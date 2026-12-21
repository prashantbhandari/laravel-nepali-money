<?php

namespace PrashantBhandari\NepaliMoney\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string format(int|string $amount, bool $devanagari = false, bool $trimZeroPaisa = false)
 * @method static string words(int|string $amount, bool $matra = true)
 *
 * @see \PrashantBhandari\NepaliMoney\NepaliMoney
 */
class NepaliMoney extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \PrashantBhandari\NepaliMoney\NepaliMoney::class;
    }
}

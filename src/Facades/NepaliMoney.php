<?php

namespace PrashantBhandari\NepaliMoney\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \PrashantBhandari\NepaliMoney\NepaliMoney
 */
class NepaliMoney extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \PrashantBhandari\NepaliMoney\NepaliMoney::class;
    }
}

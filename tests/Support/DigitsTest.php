<?php

use PrashantBhandari\NepaliMoney\Support\Digits;

it('converts ascii digits to Devanagari', function () {
    expect(Digits::toDevanagari('-1,23,456.07'))->toBe('-१,२३,४५६.०७');
});

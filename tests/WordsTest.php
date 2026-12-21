<?php

use PrashantBhandari\NepaliMoney\Facades\NepaliMoney as NepaliMoneyFacade;
use PrashantBhandari\NepaliMoney\NepaliMoney;

it('writes an amount in Nepali words', function (int|string $input, string $expected) {
    expect(NepaliMoney::words($input))->toBe($expected);
})->with([
    ['123456.50', 'एक लाख तेइस हजार चार सय छपन्न रुपैयाँ पचास पैसा मात्र'],
    ['1,23,456.5', 'एक लाख तेइस हजार चार सय छपन्न रुपैयाँ पचास पैसा मात्र'],
    [123456, 'एक लाख तेइस हजार चार सय छपन्न रुपैयाँ मात्र'],
    ['0.05', 'पाँच पैसा मात्र'],
    [0, 'शून्य रुपैयाँ मात्र'],
    [-25, 'ऋण पच्चीस रुपैयाँ मात्र'],
]);

it('rejects invalid input in words()', function (string $input) {
    NepaliMoney::words($input);
})->with(['abc', '1.234'])->throws(InvalidArgumentException::class);

it('is available through the facade', function () {
    expect(NepaliMoneyFacade::words(100))->toBe('एक सय रुपैयाँ मात्र');
});

it('adds मात्र by default', function () {
    expect(NepaliMoney::words(100))->toEndWith(' मात्र');
});

it('leaves out मात्र when matra is false', function () {
    expect(NepaliMoney::words('123456.50', matra: false))->toBe('एक लाख तेइस हजार चार सय छपन्न रुपैयाँ पचास पैसा')
        ->and(NepaliMoneyFacade::words(100, matra: false))->toBe('एक सय रुपैयाँ');
});

<?php

use PrashantBhandari\NepaliMoney\NepaliMoney;

it('groups in lakh/crore style', function (string|int $input, string $expected) {
    expect(NepaliMoney::format($input))->toBe($expected);
})->with([
    [0, '0.00'],
    [999, '999.00'],
    [1000, '1,000.00'],
    [100000, '1,00,000.00'],
    [12345678, '1,23,45,678.00'],
    ['1234567.5', '12,34,567.50'],
    [-123456, '-1,23,456.00'],
]);

it('converts to Devanagari digits', function () {
    expect(NepaliMoney::format(123456, devanagari: true))->toBe('१,२३,४५६.००');
});

it('drops zero paisa when trimZeroPaisa is set', function (string|int $input, string $expected) {
    expect(NepaliMoney::format($input, trimZeroPaisa: true))->toBe($expected);
})->with([
    [1234, '1,234'],
    ['1234', '1,234'],
    ['1234.00', '1,234'],
    ['1,234.0', '1,234'],
    ['1234.5', '1,234.50'],
    ['-0.07', '-0.07'],
    [0, '0'],
]);

it('keeps two decimals by default', function () {
    expect(NepaliMoney::format('1234.00'))->toBe('1,234.00');
});

it('combines trimZeroPaisa with Devanagari digits', function () {
    expect(NepaliMoney::format(123456, devanagari: true, trimZeroPaisa: true))->toBe('१,२३,४५६');
});

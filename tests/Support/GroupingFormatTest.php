<?php

use PrashantBhandari\NepaliMoney\Support\Grouping;

it('groups paisa in lakh/crore style', function (int $paisa, string $expected) {
    expect(Grouping::format($paisa))->toBe($expected);
})->with([
    [0, '0.00'],
    [5, '0.05'],
    [99900, '999.00'],
    [100000, '1,000.00'],
    [10000000, '1,00,000.00'],
    [1234567800, '1,23,45,678.00'],
    [-12345600, '-1,23,456.00'],
]);

it('drops zero paisa when trimZeroPaisa is set', function (int $paisa, string $expected) {
    expect(Grouping::format($paisa, trimZeroPaisa: true))->toBe($expected);
})->with([
    [0, '0'],
    [5, '0.05'],
    [100000, '1,000'],
    [1234567800, '1,23,45,678'],
    [123456750, '12,34,567.50'],
    [-12345600, '-1,23,456'],
    [-7, '-0.07'],
]);

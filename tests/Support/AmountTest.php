<?php

use PrashantBhandari\NepaliMoney\Support\Amount;

it('parses input into integer paisa', function (int|string $input, int $paisa) {
    expect(Amount::parse($input))->toBe($paisa);
})->with([
    [0, 0],
    [5, 500],
    [-5, -500],
    ['12', 1200],
    ['1234567.5', 123456750],
    ['0.07', 7],
    ['-1.25', -125],
    ['1,234.50', 123450],
    [' 10 ', 1000],
]);

it('rejects invalid or too precise input', function (string $input) {
    Amount::parse($input);
})->with(['abc', '', '1.234', '1.2.3', '--1'])->throws(InvalidArgumentException::class);

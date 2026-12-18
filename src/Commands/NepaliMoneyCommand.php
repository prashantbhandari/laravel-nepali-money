<?php

namespace PrashantBhandari\NepaliMoney\Commands;

use Illuminate\Console\Command;

class NepaliMoneyCommand extends Command
{
    public $signature = 'laravel-nepali-money';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}

<?php

namespace PrashantBhandari\NepaliMoney;

use PrashantBhandari\NepaliMoney\Commands\NepaliMoneyCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class NepaliMoneyServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('laravel-nepali-money')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_laravel_nepali_money_table')
            ->hasCommand(NepaliMoneyCommand::class);
    }
}

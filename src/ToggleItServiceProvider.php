<?php

namespace BTP\ToggleIt;

use BTP\ToggleIt\Commands\ToggleItCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class ToggleItServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('toggle-it')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_toggle_it_table')
            ->hasCommand(ToggleItCommand::class);
    }
}

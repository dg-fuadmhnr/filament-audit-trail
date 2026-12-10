<?php

namespace DgFuadmhnr\FilamentAuditTrail;

use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentAuditTrailServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-audit-trail')
            ->hasConfigFile()
            ->hasInstallCommand(function (InstallCommand $command): void {
                $command
                    ->startWith(function (InstallCommand $command): void {
                        $command->call('vendor:publish', [
                            '--provider' => 'Spatie\\Activitylog\\ActivitylogServiceProvider',
                            '--tag' => 'activitylog-migrations',
                        ]);
                    })
                    ->askToRunMigrations()
                    ->endWith(function (InstallCommand $command): void {
                        if (class_exists('BezhanSalleh\\FilamentShield\\FilamentShieldPlugin')
                            && $command->confirm('Generate Filament Shield permissions now?', true)) {
                            $command->call('shield:generate', ['--all' => true]);
                        }
                    })
                    ->askToStarRepoOnGitHub('dg-fuadmhnr/filament-audit-trail');
            });
    }
}

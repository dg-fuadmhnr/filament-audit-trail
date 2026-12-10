<?php

namespace DgFuadmhnr\FilamentAuditTrail;

use DgFuadmhnr\FilamentAuditTrail\Listeners\LogAuthenticationActivity;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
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

    public function packageBooted(): void
    {
        if (! config('filament-audit-trail.log_auth_events', true)) {
            return;
        }

        Event::listen(Login::class, [LogAuthenticationActivity::class, 'handleLogin']);
        Event::listen(Logout::class, [LogAuthenticationActivity::class, 'handleLogout']);
        Event::listen(Failed::class, [LogAuthenticationActivity::class, 'handleFailed']);
    }
}

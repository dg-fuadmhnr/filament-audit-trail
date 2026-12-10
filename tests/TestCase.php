<?php

namespace DgFuadmhnr\FilamentAuditTrail\Tests;

use AlizHarb\ActivityLog\ActivityLogServiceProvider;
use DgFuadmhnr\FilamentAuditTrail\FilamentAuditTrailServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Spatie\Activitylog\ActivitylogServiceProvider as SpatieActivitylogServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            SpatieActivitylogServiceProvider::class,
            ActivityLogServiceProvider::class,
            FilamentAuditTrailServiceProvider::class,
        ];
    }
}

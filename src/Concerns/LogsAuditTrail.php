<?php

namespace DgFuadmhnr\FilamentAuditTrail\Concerns;

use DgFuadmhnr\FilamentAuditTrail\Support\SetActivityContextTap;
use Spatie\Activitylog\Contracts\Activity;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

trait LogsAuditTrail
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function tapActivity(Activity $activity, string $eventName): void
    {
        app(SetActivityContextTap::class)(
            $activity,
            $eventName,
            $this
        );
    }
}

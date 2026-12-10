<?php

namespace DgFuadmhnr\FilamentAuditTrail\Filament\Resources\ActivityLogs\Pages;

use AlizHarb\ActivityLog\Resources\ActivityLogs\Pages\ListActivityLogs as BaseListActivityLogs;
use DgFuadmhnr\FilamentAuditTrail\Filament\Resources\ActivityLogs\ActivityLogResource;

class ListActivityLogs extends BaseListActivityLogs
{
    protected static string $resource = ActivityLogResource::class;
}

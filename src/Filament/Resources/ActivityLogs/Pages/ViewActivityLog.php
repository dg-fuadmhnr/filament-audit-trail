<?php

namespace DgFuadmhnr\FilamentAuditTrail\Filament\Resources\ActivityLogs\Pages;

use AlizHarb\ActivityLog\Resources\ActivityLogs\Pages\ViewActivityLog as BaseViewActivityLog;
use DgFuadmhnr\FilamentAuditTrail\Filament\Resources\ActivityLogs\ActivityLogResource;

class ViewActivityLog extends BaseViewActivityLog
{
    protected static string $resource = ActivityLogResource::class;
}

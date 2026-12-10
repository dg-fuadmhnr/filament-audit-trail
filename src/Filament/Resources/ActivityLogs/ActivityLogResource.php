<?php

namespace DgFuadmhnr\FilamentAuditTrail\Filament\Resources\ActivityLogs;

use AlizHarb\ActivityLog\Resources\ActivityLogs\ActivityLogResource as BaseActivityLogResource;
use DgFuadmhnr\FilamentAuditTrail\Filament\Resources\ActivityLogs\Pages\ListActivityLogs;
use DgFuadmhnr\FilamentAuditTrail\Filament\Resources\ActivityLogs\Pages\ViewActivityLog;
use DgFuadmhnr\FilamentAuditTrail\Filament\Resources\ActivityLogs\Schemas\ActivityLogInfolist;
use Filament\Schemas\Schema;
use UnitEnum;

class ActivityLogResource extends BaseActivityLogResource
{
    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return config('filament-audit-trail.navigation.group', 'Access Control');
    }

    public static function getModelLabel(): string
    {
        return config('filament-audit-trail.navigation.label', 'Audit Trail');
    }

    public static function getPluralModelLabel(): string
    {
        return config('filament-audit-trail.navigation.plural_label', 'Audit Trails');
    }

    public static function infolist(Schema $schema): Schema
    {
        return ActivityLogInfolist::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivityLogs::route('/'),
            'view' => ViewActivityLog::route('/{record}'),
        ];
    }
}

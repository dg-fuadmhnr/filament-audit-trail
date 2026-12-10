<?php

namespace DgFuadmhnr\FilamentAuditTrail;

use AlizHarb\ActivityLog\ActivityLogPlugin;
use DgFuadmhnr\FilamentAuditTrail\Filament\Resources\ActivityLogs\ActivityLogResource;
use Filament\Panel;

class AuditTrailPlugin extends ActivityLogPlugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'filament-audit-trail';
    }

    public function register(Panel $panel): void
    {
        $this
            ->label($this->getLabel() ?? config('filament-audit-trail.navigation.label', 'Audit Trail'))
            ->pluralLabel($this->getPluralLabel() ?? config('filament-audit-trail.navigation.plural_label', 'Audit Trails'))
            ->navigationGroup($this->getNavigationGroup() ?? config('filament-audit-trail.navigation.group', 'Access Control'));

        $panel->resources([
            ActivityLogResource::class,
        ]);
    }
}

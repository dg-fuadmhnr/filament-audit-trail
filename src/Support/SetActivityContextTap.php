<?php

namespace DgFuadmhnr\FilamentAuditTrail\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Activitylog\Contracts\Activity;

class SetActivityContextTap
{
    public function __invoke(
        Activity $activity,
        string $eventName,
        ?Model $subject = null,
        ?Model $causer = null,
        ?array $properties = null
    ): void {
        if (! config('filament-audit-trail.capture_context', true)) {
            return;
        }

        if (! app()->bound('request')) {
            return;
        }

        $request = request();

        $ipAddress = $request->ip()
            ?? $request->header('X-Forwarded-For')
            ?? $request->server('REMOTE_ADDR');

        if (is_string($ipAddress) && Str::contains($ipAddress, ',')) {
            $ipAddress = trim(Str::before($ipAddress, ','));
        }

        $userAgent = $request->userAgent() ?? $request->header('User-Agent');

        $context = array_filter([
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ], static fn ($value) => filled($value));

        if ($context === []) {
            return;
        }

        /** @var \Spatie\Activitylog\Models\Activity $activity */
        $activity->properties = $activity->properties->merge($context);
    }
}

<?php

namespace DgFuadmhnr\FilamentAuditTrail\Listeners;

use DgFuadmhnr\FilamentAuditTrail\Support\SetActivityContextTap;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Database\Eloquent\Model;

class LogAuthenticationActivity
{
    public function handleLogin(Login $event): void
    {
        $this->record('auth', 'login', 'User logged in', $event->user instanceof Model ? $event->user : null);
    }

    public function handleLogout(Logout $event): void
    {
        $this->record('auth', 'logout', 'User logged out', $event->user instanceof Model ? $event->user : null);
    }

    public function handleFailed(Failed $event): void
    {
        $email = $event->credentials['email'] ?? null;

        $this->record(
            'auth',
            'failed',
            'Failed login attempt',
            $event->user instanceof Model ? $event->user : null,
            array_filter(['email' => $email])
        );
    }

    /**
     * @param  array<string, mixed>  $properties
     */
    protected function record(
        string $logName,
        string $eventName,
        string $description,
        ?Model $user = null,
        array $properties = []
    ): void {
        if (! function_exists('activity')) {
            return;
        }

        $logger = activity($logName)
            ->event($eventName)
            ->withProperties($properties)
            ->tap(function ($activity) use ($eventName, $user): void {
                app(SetActivityContextTap::class)($activity, $eventName, $user, $user);
            });

        if ($user) {
            $logger->causedBy($user)->performedOn($user);
        }

        $logger->log($description);
    }
}

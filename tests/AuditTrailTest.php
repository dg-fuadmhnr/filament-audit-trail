<?php

use DgFuadmhnr\FilamentAuditTrail\AuditTrailPlugin;
use DgFuadmhnr\FilamentAuditTrail\Support\SetActivityContextTap;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

it('configures the AuditTrailPlugin id and disables dashboard widgets', function () {
    $plugin = AuditTrailPlugin::make();

    expect($plugin->getId())->toBe('filament-activity-log')
        ->and($plugin->getWidgets())->toBe([]);
});

it('captures ip_address and user_agent in activity properties', function () {
    $request = Request::create('/admin/posts', 'POST', [], [], [], [
        'REMOTE_ADDR' => '203.0.113.10',
        'HTTP_USER_AGENT' => 'PestTestBrowser/1.0',
    ]);

    app()->instance('request', $request);

    $activity = new Activity([
        'properties' => collect([]),
    ]);

    app(SetActivityContextTap::class)($activity, 'created');

    expect($activity->properties->get('ip_address'))->toBe('203.0.113.10')
        ->and($activity->properties->get('user_agent'))->toBe('PestTestBrowser/1.0');
});

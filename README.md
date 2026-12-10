# Filament Audit Trail (`dg-fuadmhnr/filament-audit-trail`)

Audit Trail plugin for **Filament 4 / 5** built on `spatie/laravel-activitylog` and `alizharb/filament-activity-log` with:
- Automatic **IP address & User-Agent** context capture (`SetActivityContextTap`)
- Safe JSON / nested array diff rendering in `ActivityLogInfolist`
- Pre-configured **Audit Trail** resource under **Access Control**
- One-command installer with **Filament Shield** RBAC support

---

## Requirements

- PHP **8.2+**
- Laravel **11.x / 12.x / 13.x**
- Filament **4.x / 5.x**

---

## Installation

### 1. Require the package

```bash
composer require dg-fuadmhnr/filament-audit-trail
```

### 2. Register the Plugin in `PanelProvider`

Open `app/Providers/Filament/AdminPanelProvider.php` and add `AuditTrailPlugin::make()`:

```php
use DgFuadmhnr\FilamentAuditTrail\AuditTrailPlugin;
use Filament\Panel;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugins([
            AuditTrailPlugin::make(),
        ]);
}
```

### 3. Run the Installer

```bash
php artisan audit-trail:install
```

*(This publishes Spatie's `activity_log` migrations, prompts to run `php artisan migrate`, and optionally runs `php artisan shield:generate --all`.)*

---

## What Gets Logged Automatically

- **All `dg-fuadmhnr/bilingual-*` CMS models** (`Category`, `Post`, `Page`) automatically log `created`, `updated`, and `deleted` events (including `attributes`, `old`, `ip_address`, and `user_agent`) whenever `filament-audit-trail` is installed.
- **Authentication events** (`Login`, `Logout`, `Failed`) are logged automatically with `ip_address` and `user_agent` (configurable via `log_auth_events` in `config/filament-audit-trail.php`).

## Logging Additional Custom Models

Use the `LogsAuditTrail` trait on any other Eloquent model (such as `App\Models\User`):

```php
use DgFuadmhnr\FilamentAuditTrail\Concerns\LogsAuditTrail;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use LogsAuditTrail;
}
```

If you use `dg-fuadmhnr/bilingual-*` packages, enable activity logging in `config/bilingual-core.php`:

```php
'enable_activity_log' => true,
```

---

## Configuration (Optional)

```bash
php artisan vendor:publish --tag="filament-audit-trail-config"
```

```php
return [
    'navigation' => [
        'group' => 'Access Control',
        'label' => 'Audit Trail',
        'plural_label' => 'Audit Trails',
        'sort' => null,
    ],
    'capture_context' => true,
];
```

---

## License

MIT

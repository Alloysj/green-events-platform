# Deployment runbook

Use a dedicated demo deployment with separate databases and storage.

## Environment

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://bank-2.<demo-domain>
APP_DOMAIN=<demo-domain>
DEMO_ENABLED=true
SESSION_DRIVER=file
SESSION_DOMAIN=.<demo-domain>
DB_CONNECTION=pgsql
```

Serve the tenant at `https://bank-2.<demo-domain>/app`.

Use PostgreSQL, matching the documented deployment architecture. Keep one application instance with persistent file session storage. Scope session cookies to the tenant host.

## Provisioning

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan system:migrate
php artisan demo:provision --domain=bank-2.<demo-domain>
npm ci
npm run build
php artisan optimize
```

`demo:provision` creates the Bank-2 tenant if needed and ensures the presenter account exists.

## Smoke checks

1. `GET /up` succeeds.
2. `https://bank-2.<demo-domain>/tenant/ping` returns `bank-2`.
3. Presenter login opens the populated dashboard.
4. Event, vendor, evidence, and report screens load fictional records.
5. JSON, sample PDF, evidence, and report preview downloads succeed from the presenter session without a PDF binary.
6. Reset restores the baseline.
7. Application logs show no unexpected errors.

## Rollback

Retain the previous release. To roll back, restore that release, keep `DEMO_ENABLED` aligned with the intended mode, and reset the demo before the next presentation.

If demo mode must be withdrawn quickly, set `DEMO_ENABLED=false` and reload configuration. Operational Bank-2 screens then use database records again.

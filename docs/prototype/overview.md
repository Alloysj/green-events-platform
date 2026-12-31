# Bank-2 stakeholder prototype overview

This prototype presents the existing Bank-2 tenant workspace with fictional data. Presentation activity lives in the browser session. Operational tenant records are not used for demo screens.

## Scope

Included:

- Bank-2 tenant workspace only
- Dashboard, events and approvals, vendors, vendor categories, evidence, and reports
- One presenter account with TenantAdmin access
- Session persistence across navigation and refresh
- Reset, logout, and session expiry restore the baseline dataset

Excluded:

- System administration
- New waste, transport, or estimation screens
- Arbitrary evidence file upload
- External PDF generation

## Architecture

Demo mode is a separate presentation layer inside the current Laravel, Filament, Livewire, and tenancy application.

| Component | Responsibility |
|---|---|
| `config/demo.php` | `DEMO_ENABLED`, allowed tenant `bank-2`, presenter fixture credentials |
| `App\Demo\DemoDataset` | Initial fictional records and sample-file references |
| `App\Demo\DemoStateStore` | Session initialize, read, update, and reset |
| `App\Demo\DemoActions` | Workflow transitions, histories, and action results |
| Custom Filament demo pages | Familiar `/app` screens backed by the session store |

Operational Filament resources remain registered. When demo mode is active for Bank-2, requests to the familiar list/create/edit routes are served by the demo pages. Other tenants continue to use the operational resources.

Authenticated demo downloads, previews, and reset use tenant routes. Tenancy initializes before authentication on those routes so a presenter session can open the bundled files.

## Activation

Demo screens activate only when both are true:

1. `DEMO_ENABLED=true`
2. The resolved tenant is `bank-2`

`DEMO_ENABLED` defaults to `false`. Normal application mode and other tenants keep the existing implementation.

## Fixed presenter account

- Email: `presenter@bank-2.test`
- Password: `Bank2Demo!2026`
- Role: TenantAdmin

The account is provisioned with `php artisan demo:provision`. Authentication, logout, and tenant resolution stay in place. There is no global authentication bypass.

Provision the account only in a dedicated demo deployment or an explicitly enabled local demo environment.

## Session lifecycle

- State is stored under a versioned, tenant-specific session key. Changing the version starts a fresh baseline.
- Relative dates are anchored when the session dataset is initialized.
- Refresh and navigation keep the current session records.
- Separate browser sessions stay independent.
- Logout clears demo state. The next login initializes a fresh baseline.
- **Reset demo** restores the baseline and returns to the dashboard.
- Session expiry also drops the temporary dataset.

Use the existing file session configuration on a single demo application instance.

## Related documents

- [Feature tracker](feature-tracker.md)
- [Data and simulation catalogue](data-and-simulation-catalogue.md)
- [Presenter guide](presenter-guide.md)
- [Deployment runbook](deployment-runbook.md)
- [Production backlog](production-backlog.md)

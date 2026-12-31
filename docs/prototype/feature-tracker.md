# Feature tracker

Statuses: Planned, In Progress, Implemented, Verified, Deferred.

Capability types: existing functionality, demo-only functionality, simulated integration.

| ID | Screen / action | Type | Status | Implementation | Verification | Outstanding |
|---|---|---|---|---|---|---|
| F-01 | Demo activation for Bank-2 only | demo-only functionality | Verified | `config/demo.php`, `App\Demo\DemoMode` | `DemoPrototypeTest` activation cases | Hosted smoke check |
| F-02 | Fixed presenter login | existing functionality | Verified | `demo:provision`, normal Filament login | Login/logout test and local presenter login | Hosted login |
| F-03 | Session store, fixtures, reset | demo-only functionality | Verified | `DemoDataset`, `DemoStateStore`, reset route | Fixture/reset test; two local resets restored the baseline | Hosted reset |
| F-04 | Operational route guards | demo-only functionality | Verified | Path rewrite, resource `canViewAny`, download guards | Blocked operational download test | Hosted check of operational URLs |
| F-05 | Dashboard counters and activity | demo-only functionality | Verified | Tenant dashboard demo view | Dashboard count assertion after publication; local walkthrough counters | Hosted dashboard |
| F-06 | Event list/create/edit/detail | demo-only functionality | Verified | Demo event pages | Local walkthrough of Forum detail, history, and evidence | Hosted walkthrough |
| F-07 | Event approval workflow | simulated integration | Verified | `DemoActions` | Approval/rejection/publication test; two local Forum approval runs | Hosted walkthrough |
| F-08 | Vendor CRUD, badges, approve/revoke | demo-only functionality | Verified | Demo vendor pages | Local Harvest approval left Baobab revoked | Hosted walkthrough |
| F-09 | Category CRUD and delete protection | demo-only functionality | Verified | Demo category pages | Local delete of a referenced category was blocked with a clear message | Hosted walkthrough |
| F-10 | Evidence locker and sample download | simulated integration | Verified | Sample add action, demo download route | Evidence download test, session-auth download test, local sample add and download | Hosted download |
| F-11 | Report preview, JSON, sample PDF | simulated integration | Verified | Preview/JSON/PDF demo routes | JSON/PDF tests, session-auth preview test, local preview and downloads after publication | Hosted download |
| F-12 | Demo indicator and reset | demo-only functionality | Verified | Topbar chrome | Local indicator visible; reset returned 12 events, 15 evidence artifacts, and 2 published reports | Hosted reset |
| F-13 | Non-demo behaviour when disabled | existing functionality | Verified | Demo flag default false | Disabled-mode screen test plus related operational feature tests | Full suite on isolated test DB |

Vendor approval badges and actions described in `docs/vendordev.md` are present in the demo vendor screen. The current operational vendor resource still lacks those table badges, filters, and Approve/Revoke actions.

Operational report publication currently changes the event status only. Demo publication keeps the event and associated report statuses aligned.

## Local verification notes

- `DemoPrototypeTest`: 12 passed.
- Related operational tests: EvidenceAccess, ReportExport, TenantContextSwitching, TenantVendorGovernance, VendorApproval, and EventWorkflow passed. VendorsAccess failed once with `Permission denied` on SQLite file `database/bank-32`, then passed on rerun.
- Local presenter walkthrough succeeded twice with a reset between runs on `http://bank-2.localhost:8000/app`.
- Session-authenticated preview, JSON, PDF, evidence download, and reset required tenancy to initialize before authentication. That order is now enforced.
- Local `php artisan serve` requests often took several seconds; the two-second load target was not met on this machine.
- Hosted demo deployment and the hosted walkthrough were not run.

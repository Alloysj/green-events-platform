# Production backlog

These demo shortcuts need persistent workflows or integrations before operational use.

| Shortcut | Replacement work |
|---|---|
| Session-only records | Persist events, vendors, evidence, reports, and activity in the tenant database |
| Fixed presenter account | Use named tenant users, invitations, and role-separated approval duties |
| Presenter records every approval | Restore ESG Lead, Procurement, and Risk Reviewer decision rights |
| Sample evidence action | Restore authenticated file upload, virus scanning, and retained storage |
| Fixture procurement and waste link targets | Provide operational screens or pickers backed by real records |
| Immediate JSON download from session state | Keep the existing export job, signed download, and audit trail |
| Bundled sample PDF | Generate PDF from the current report HTML through the configured binary or service |
| Demo publication sync | Align operational event publication with report creation and published status |
| Vendor approval UI in demo only | Add approval badges, filters, Approve, Revoke, and Reverify to the operational vendor resource |
| Session reset | Replace with audited administrative data management |
| Single-instance file sessions | Use a shared session store before horizontal scaling |
| No environmental calculations | Add estimation only when the supporting methodology and screens exist |

## Inspection discrepancies

- `docs/vendordev.md` describes vendor approval badges, filters, and Approve/Revoke actions. The current operational `VendorResource` table still shows identity and contact columns only.
- Operational `EventLifecycle::publishReport()` marks the event as report published and does not create or publish a report record. Demo publication keeps those statuses aligned.
- The README previously showed `tenant:provision` with `--id` and `--domain`. The command expects positional `tenantId` and `domain` arguments.

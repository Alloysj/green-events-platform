# Presenter guide

## Login

1. Open `https://bank-2.<demo-domain>/app` or, locally, `http://bank-2.localhost:8000/app`.
2. Sign in with:
   - Email: `presenter@bank-2.test`
   - Password: `Bank2Demo!2026`

Confirm the discreet **Demo · Fictional data** indicator is visible.

## Walkthrough script

1. Review the populated dashboard: event totals, pending approvals, vendor expiry summary, evidence count, published reports, and recent activity.
2. Open **Bank-2 Sustainability Forum**.
3. Request approval, then record ESG, Procurement, and Risk decisions. Leave the decision form on Approve unless demonstrating rejection.
4. Open Vendors and approve a pending vendor such as Nairobi Harvest Kitchen. Optionally set an expiry date.
5. Open Evidence and use **Add sample evidence** to attach a bundled document to the Forum.
6. Return to the Forum, complete the event, and publish its report.
7. Preview the report, download JSON, and download the sample PDF. The PDF is an illustrative sample and does not reflect newly edited report content.
8. Refresh the browser and confirm the changes remain.
9. Use **Reset demo**, confirm, and verify the baseline Forum draft and dashboard counts return.

Repeat the same walkthrough after reset.

The local rehearsal completed this script twice, including sample downloads and reset. Hosted rehearsal remains a deployment step.

## Expected results

- Dashboard counters change after approval, completion, and publication.
- Rejection returns the Forum to Draft and remains visible in history.
- Downloads open a real bundled file.
- Reset restores 12 events, 10 vendors, 15 evidence artifacts, and 6 reports.

## Sample files

Bundled documents include agendas, menus, licences, attendance CSVs, and `illustrative-demo-report.pdf`.

## Reset and recovery

- **Reset demo** in the top bar restores the baseline.
- Logout, then login, also starts from the baseline.
- If a screen looks stale, refresh once. If the session expired, sign in again.

## Presentation notes

- Use a desktop-width window for the main walkthrough.
- The layout remains usable on a narrow mobile viewport, with stacked tables and wrapped actions.
- Do not upload operational files; the prototype only attaches bundled samples.

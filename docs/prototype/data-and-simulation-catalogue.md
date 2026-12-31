# Data and simulation catalogue

All records below are fictional and loaded into session state. Sample files live in `resources/demo/files`.

## Fixture pack

### Events (12)

| ID | Name | Status |
|---|---|---|
| `evt-forum` | Bank-2 Sustainability Forum | Draft (walkthrough record) |
| `evt-offsite` | Q1 Branch Managers Offsite | Draft |
| `evt-clinic` | Nairobi Green Procurement Clinic | Draft |
| `evt-client` | Westlands Client Appreciation Evening | Pending approval |
| `evt-mombasa` | Mombasa Coastal Resilience Roundtable | Pending approval |
| `evt-kisumu` | Kisumu Community Banking Day | Pending approval |
| `evt-nakuru` | Nakuru Supplier ESG Workshop | Approved |
| `evt-karen` | Karen Leadership Retreat | Approved |
| `evt-eldoret` | Eldoret Agri-Finance Field Day | Completed |
| `evt-thika` | Thika Road Staff Volunteer Day | Completed |
| `evt-assembly` | Bank-2 Annual Stakeholder Assembly | Report published |
| `evt-briefing` | Upper Hill Disclosure Briefing | Report published |

The Sustainability Forum requires Risk/Compliance approval.

### Vendor categories (5)

Catering, Venues, Transport, Waste Services, Event Supplies.

### Vendors (10)

Approved, pending, expired, approaching expiry, and revoked examples are included. Coastline Executive Transfers is expired. Lavington Garden Hall is approaching expiry. Nairobi Harvest Kitchen and CleanLoop Waste Partners are pending. Baobab Event Supplies is revoked and inactive.

### Evidence (15)

Each artifact points at a bundled sample file and one or more links covering events, vendors, compliance profiles, procurement artifacts, waste plans, and reports.

### Reports (6)

Two draft, two generated, and two published reports, associated with the matching events.

### Supporting fixture records

Procurement artifacts, waste plans, and vendor compliance profiles exist only as link targets. They do not have separate screens.

### Activity

Twenty initial activity entries cover creation, approvals, vendor decisions, evidence, and publication.

## Simulated actions

| Action | Session changes |
|---|---|
| Create / edit event | Adds or updates the event, history, and activity |
| Request approval | Creates pending ESG and Procurement decisions, plus Risk when required; event becomes Pending Approval |
| Record approval | Stores the decision; rejection returns the event to Draft and remains in history |
| Complete event | Allowed only from Approved |
| Publish report | Requires Completed; creates a report when none exists or publishes the selected associated report; event and report statuses stay aligned |
| Create / edit / delete vendor | Updates vendor records; deletion is blocked when evidence links exist |
| Approve / reverify / revoke vendor | Appends an approval decision with presenter, date, optional expiry, and notes. Existing vendor approval records are left intact. |
| Create / edit / delete category | Updates categories; deletion is blocked while vendors still use the category |
| Add sample evidence | Adds metadata and a bundled-file reference; optional initial link |
| Edit evidence links | Replaces link type, record, and report section tag |
| Create / edit report | Updates title and event association |
| Preview report | Renders HTML from current session state |
| Download JSON | Builds JSON from current session records, including linked evidence, and records the export |
| Download sample PDF | Returns the bundled illustrative PDF and records a sample export; the file does not reflect newly edited report content |
| Reset demo | Replaces the session dataset with the original fixture pack |

Success notifications are shown only after session state is updated.

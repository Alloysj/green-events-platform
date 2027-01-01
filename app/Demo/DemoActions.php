<?php

namespace App\Demo;

use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DemoActions
{
    public function __construct(private DemoStateStore $store)
    {
    }

    public function dashboard(): array
    {
        $state = $this->store->ensureInitialized();
        $events = array_values($state['events']);
        $vendors = array_values($state['vendors']);

        $byStatus = [
            'draft' => 0,
            'pending_approval' => 0,
            'approved' => 0,
            'completed' => 0,
            'report_published' => 0,
        ];

        foreach ($events as $event) {
            $byStatus[$event['status']] = ($byStatus[$event['status']] ?? 0) + 1;
        }

        $vendorSummary = [
            'approved' => 0,
            'pending' => 0,
            'expired' => 0,
            'approaching' => 0,
            'revoked' => 0,
        ];

        foreach ($vendors as $vendor) {
            $badge = $this->vendorBadge($vendor['id'], $state);
            $vendorSummary[$badge['key']] = ($vendorSummary[$badge['key']] ?? 0) + 1;
        }

        $publishedReports = count(array_filter($state['reports'], fn (array $report): bool => $report['status'] === 'published'));
        $generatedReports = count(array_filter($state['reports'], fn (array $report): bool => $report['status'] === 'generated'));
        $now = CarbonImmutable::now();
        $weekAgo = $now->subDays(7);

        $eventsRecent = count(array_filter(
            $events,
            fn (array $event): bool => CarbonImmutable::parse($event['created_at'])->greaterThanOrEqualTo($now->subDays(30))
        ));
        $evidenceThisWeek = count(array_filter(
            $state['evidence'],
            fn (array $item): bool => CarbonImmutable::parse($item['created_at'])->greaterThanOrEqualTo($weekAgo)
        ));

        $activities = array_values($state['activities']);
        usort($activities, fn (array $a, array $b): int => strcmp($b['at'], $a['at']));

        return [
            'event_total' => count($events),
            'events_by_status' => $byStatus,
            'pending_approvals' => $byStatus['pending_approval'],
            'vendor_summary' => $vendorSummary,
            'vendor_total' => count($vendors),
            'evidence_count' => count($state['evidence']),
            'published_reports' => $publishedReports,
            'generated_reports' => $generatedReports,
            'report_total' => count($state['reports']),
            'events_recent' => $eventsRecent,
            'evidence_this_week' => $evidenceThisWeek,
            'activities' => array_slice($activities, 0, 8),
        ];
    }

    public function createEvent(array $data): array
    {
        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            throw ValidationException::withMessages(['name' => 'Event name is required.']);
        }

        $id = $this->store->nextId('evt');
        $now = now()->toIso8601String();

        $this->store->update(function (array $state) use ($id, $name, $data, $now): array {
            $state['events'][$id] = [
                'id' => $id,
                'name' => $name,
                'status' => 'draft',
                'requires_risk_approval' => (bool) ($data['requires_risk_approval'] ?? false),
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $historyId = $this->nextPrefixedId($state, 'hist', 'hist-', 'event_histories');
            $state['event_histories'][$historyId] = [
                'id' => $historyId,
                'event_id' => $id,
                'from_status' => null,
                'to_status' => 'draft',
                'changed_by' => $this->actor(),
                'changed_at' => $now,
                'metadata' => [],
            ];
            $this->pushActivity($state, 'event.created', 'Created event '.$name, 'event', $id);

            return $state;
        });

        return $this->store->require('events', $id);
    }

    public function updateEvent(string $id, array $data): array
    {
        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            throw ValidationException::withMessages(['name' => 'Event name is required.']);
        }

        $this->store->update(function (array $state) use ($id, $name, $data): array {
            $event = $this->must($state, 'events', $id);
            $event['name'] = $name;
            $event['requires_risk_approval'] = (bool) ($data['requires_risk_approval'] ?? false);
            $event['updated_at'] = now()->toIso8601String();
            $state['events'][$id] = $event;
            $this->pushActivity($state, 'event.updated', 'Updated event '.$name, 'event', $id);

            return $state;
        });

        return $this->store->require('events', $id);
    }

    public function requestApproval(string $eventId): array
    {
        $this->store->update(function (array $state) use ($eventId): array {
            $event = $this->must($state, 'events', $eventId);
            if ($event['status'] !== 'draft') {
                throw ValidationException::withMessages(['status' => 'Only draft events can be submitted for approval.']);
            }

            $now = now()->toIso8601String();
            foreach ($this->approvalTypes($event) as $type) {
                $approvalId = $this->nextPrefixedId($state, 'eap', 'eap-', 'event_approvals');
                $state['event_approvals'][$approvalId] = [
                    'id' => $approvalId,
                    'event_id' => $eventId,
                    'type' => $type,
                    'status' => 'pending',
                    'requested_by' => $this->actor(),
                    'decided_by' => null,
                    'requested_at' => $now,
                    'decided_at' => null,
                    'notes' => null,
                ];
            }

            $this->transition($state, $event, 'pending_approval', ['requested_by' => $this->actor()]);
            $this->pushActivity($state, 'event.approval_requested', 'Requested approval for '.$event['name'], 'event', $eventId);

            return $state;
        });

        return $this->store->require('events', $eventId);
    }

    public function recordApproval(string $eventId, string $type, string $decision, ?string $notes = null): array
    {
        if (! in_array($decision, ['approve', 'reject'], true)) {
            throw ValidationException::withMessages(['decision' => 'Choose approve or reject.']);
        }

        $this->store->update(function (array $state) use ($eventId, $type, $decision, $notes): array {
            $event = $this->must($state, 'events', $eventId);
            if ($event['status'] !== 'pending_approval') {
                throw ValidationException::withMessages(['status' => 'This event is not pending approval.']);
            }

            if (! in_array($type, $this->approvalTypes($event), true)) {
                throw ValidationException::withMessages(['type' => 'That approval type is not required for this event.']);
            }

            $pending = null;
            foreach ($state['event_approvals'] as $approval) {
                if ($approval['event_id'] === $eventId && $approval['type'] === $type && $approval['status'] === 'pending') {
                    $pending = $approval;
                }
            }

            if (! $pending) {
                throw ValidationException::withMessages(['type' => 'No pending approval was found for this type.']);
            }

            $now = now()->toIso8601String();
            $pending['status'] = $decision === 'approve' ? 'approved' : 'rejected';
            $pending['decided_by'] = $this->actor();
            $pending['decided_at'] = $now;
            $pending['notes'] = $notes;
            $state['event_approvals'][$pending['id']] = $pending;

            if ($decision === 'reject') {
                $this->transition($state, $event, 'draft', ['rejected_type' => $type]);
                $this->pushActivity($state, 'event.rejected', 'Rejected '.$this->approvalLabel($type).' for '.$event['name'], 'event', $eventId);

                return $state;
            }

            $this->pushActivity($state, 'event.approval_recorded', 'Approved '.$this->approvalLabel($type).' for '.$event['name'], 'event', $eventId);

            if ($this->allRequiredApproved($state, $event)) {
                $event = $state['events'][$eventId];
                $this->transition($state, $event, 'approved', ['approved_by' => $this->actor()]);
                $this->pushActivity($state, 'event.approved', $event['name'].' is fully approved', 'event', $eventId);
            }

            return $state;
        });

        return $this->store->require('events', $eventId);
    }

    public function completeEvent(string $eventId): array
    {
        $this->store->update(function (array $state) use ($eventId): array {
            $event = $this->must($state, 'events', $eventId);
            if ($event['status'] !== 'approved') {
                throw ValidationException::withMessages(['status' => 'Only approved events can be completed.']);
            }

            $this->transition($state, $event, 'completed', ['completed_by' => $this->actor()]);
            $this->pushActivity($state, 'event.completed', 'Completed '.$event['name'], 'event', $eventId);

            return $state;
        });

        return $this->store->require('events', $eventId);
    }

    public function publishEventReport(string $eventId, ?string $reportId = null): array
    {
        $this->store->update(function (array $state) use ($eventId, $reportId): array {
            $event = $this->must($state, 'events', $eventId);
            if ($event['status'] !== 'completed') {
                throw ValidationException::withMessages(['status' => 'Publication requires a completed event.']);
            }

            $associated = array_values(array_filter($state['reports'], fn (array $report): bool => $report['event_id'] === $eventId));
            $report = null;

            if ($reportId) {
                $report = $this->must($state, 'reports', $reportId);
                if ($report['event_id'] !== $eventId) {
                    throw ValidationException::withMessages(['report_id' => 'Select a report associated with this event.']);
                }
            } elseif ($associated !== []) {
                $report = $associated[array_key_last($associated)];
            }

            $now = now()->toIso8601String();

            if (! $report) {
                $state['sequences']['rep'] = (int) ($state['sequences']['rep'] ?? 0) + 1;
                $newId = 'rep-new-'.$state['sequences']['rep'];
                $report = [
                    'id' => $newId,
                    'title' => $event['name'].' report',
                    'event_id' => $eventId,
                    'status' => 'published',
                    'generated_at' => $now,
                    'published_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            } else {
                $report['status'] = 'published';
                $report['generated_at'] = $report['generated_at'] ?: $now;
                $report['published_at'] = $now;
                $report['updated_at'] = $now;
            }

            $state['reports'][$report['id']] = $report;
            $this->transition($state, $event, 'report_published', ['published_by' => $this->actor(), 'report_id' => $report['id']]);
            $this->pushActivity($state, 'report.published', 'Published report for '.$event['name'], 'report', $report['id']);

            return $state;
        });

        return $this->store->require('events', $eventId);
    }

    public function createVendor(array $data): array
    {
        $this->validateVendor($data);
        $id = $this->store->nextId('ven');
        $now = now()->toIso8601String();

        $this->store->update(function (array $state) use ($id, $data, $now): array {
            $state['vendors'][$id] = $this->vendorPayload($id, $data, $now, $now);
            $approvalId = $this->nextPrefixedId($state, 'vap', 'vap-', 'vendor_approvals');
            $state['vendor_approvals'][$approvalId] = [
                'id' => $approvalId,
                'vendor_id' => $id,
                'status' => 'pending',
                'approved_by' => null,
                'approved_at' => null,
                'expires_at' => null,
                'notes' => 'Created in demo session.',
            ];
            $this->pushActivity($state, 'vendor.created', 'Created vendor '.$data['name'], 'vendor', $id);

            return $state;
        });

        return $this->store->require('vendors', $id);
    }

    public function updateVendor(string $id, array $data): array
    {
        $this->validateVendor($data);

        $this->store->update(function (array $state) use ($id, $data): array {
            $existing = $this->must($state, 'vendors', $id);
            $state['vendors'][$id] = $this->vendorPayload($id, $data, $existing['created_at'], now()->toIso8601String());
            $this->pushActivity($state, 'vendor.updated', 'Updated vendor '.$data['name'], 'vendor', $id);

            return $state;
        });

        return $this->store->require('vendors', $id);
    }

    public function approveVendor(string $id, ?string $expiresAt, ?string $notes, bool $renewal = false): array
    {
        $this->store->update(function (array $state) use ($id, $expiresAt, $notes, $renewal): array {
            $vendor = $this->must($state, 'vendors', $id);
            $approvalId = $this->nextPrefixedId($state, 'vap', 'vap-', 'vendor_approvals');
            $state['vendor_approvals'][$approvalId] = [
                'id' => $approvalId,
                'vendor_id' => $id,
                'status' => 'approved',
                'approved_by' => $this->actor(),
                'approved_at' => now()->toIso8601String(),
                'expires_at' => $expiresAt ?: null,
                'notes' => $notes,
            ];
            $action = $renewal ? 'vendor.reverified' : 'vendor.approved';
            $summary = ($renewal ? 'Renewed approval for ' : 'Approved ').$vendor['name'];
            $this->pushActivity($state, $action, $summary, 'vendor', $id);

            return $state;
        });

        return $this->store->require('vendors', $id);
    }

    public function revokeVendor(string $id, ?string $notes): array
    {
        $this->store->update(function (array $state) use ($id, $notes): array {
            $vendor = $this->must($state, 'vendors', $id);
            $approvalId = $this->nextPrefixedId($state, 'vap', 'vap-', 'vendor_approvals');
            $state['vendor_approvals'][$approvalId] = [
                'id' => $approvalId,
                'vendor_id' => $id,
                'status' => 'revoked',
                'approved_by' => $this->actor(),
                'approved_at' => now()->toIso8601String(),
                'expires_at' => null,
                'notes' => $notes,
            ];
            $this->pushActivity($state, 'vendor.revoked', 'Revoked approval for '.$vendor['name'], 'vendor', $id);

            return $state;
        });

        return $this->store->require('vendors', $id);
    }

    public function deleteVendor(string $id): void
    {
        $this->store->update(function (array $state) use ($id): array {
            $vendor = $this->must($state, 'vendors', $id);
            if ($this->vendorIsReferenced($state, $id)) {
                throw ValidationException::withMessages([
                    'vendor' => 'This vendor is linked to evidence or other records. Deactivate it instead of deleting.',
                ]);
            }
            unset($state['vendors'][$id]);
            $this->pushActivity($state, 'vendor.deleted', 'Deleted vendor '.$vendor['name'], 'vendor', $id);

            return $state;
        });
    }

    public function createCategory(array $data): array
    {
        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            throw ValidationException::withMessages(['name' => 'Category name is required.']);
        }

        $id = $this->store->nextId('cat');
        $now = now()->toIso8601String();
        $slug = Str::slug((string) ($data['slug'] ?? $name)) ?: Str::slug($name);

        $this->store->update(function (array $state) use ($id, $name, $slug, $data, $now): array {
            $this->assertUniqueSlug($state, $slug);
            $state['categories'][$id] = [
                'id' => $id,
                'name' => $name,
                'slug' => $slug,
                'description' => $data['description'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $this->pushActivity($state, 'category.created', 'Created category '.$name, 'category', $id);

            return $state;
        });

        return $this->store->require('categories', $id);
    }

    public function updateCategory(string $id, array $data): array
    {
        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            throw ValidationException::withMessages(['name' => 'Category name is required.']);
        }

        $slug = Str::slug((string) ($data['slug'] ?? $name)) ?: Str::slug($name);

        $this->store->update(function (array $state) use ($id, $name, $slug, $data): array {
            $this->must($state, 'categories', $id);
            $this->assertUniqueSlug($state, $slug, $id);
            $state['categories'][$id]['name'] = $name;
            $state['categories'][$id]['slug'] = $slug;
            $state['categories'][$id]['description'] = $data['description'] ?? null;
            $state['categories'][$id]['updated_at'] = now()->toIso8601String();
            $this->pushActivity($state, 'category.updated', 'Updated category '.$name, 'category', $id);

            return $state;
        });

        return $this->store->require('categories', $id);
    }

    public function deleteCategory(string $id): void
    {
        $this->store->update(function (array $state) use ($id): array {
            $category = $this->must($state, 'categories', $id);
            foreach ($state['vendors'] as $vendor) {
                if (($vendor['category_id'] ?? null) === $id) {
                    throw ValidationException::withMessages([
                        'category' => 'This category is assigned to one or more vendors and cannot be deleted.',
                    ]);
                }
            }
            unset($state['categories'][$id]);
            $this->pushActivity($state, 'category.deleted', 'Deleted category '.$category['name'], 'category', $id);

            return $state;
        });
    }

    public function addSampleEvidence(string $sampleKey, array $links = []): array
    {
        $samples = app(DemoDataset::class)->sampleFiles();
        if (! isset($samples[$sampleKey])) {
            throw ValidationException::withMessages(['sample_key' => 'Choose a bundled sample document.']);
        }

        $id = $this->store->nextId('ev');
        $sample = $samples[$sampleKey];
        $path = app(DemoDataset::class)->samplePath($sample['storage_name']);
        $now = now()->toIso8601String();

        $this->store->update(function (array $state) use ($id, $sample, $path, $now, $links, $sampleKey): array {
            $state['evidence'][$id] = [
                'id' => $id,
                'file_name' => $sample['file_name'],
                'storage_name' => $sample['storage_name'],
                'mime_type' => $sample['mime_type'],
                'file_size' => is_file($path) ? filesize($path) : 1200,
                'sample_key' => $sampleKey,
                'uploaded_by' => $this->actor(),
                'created_at' => $now,
                'updated_at' => $now,
                'links' => $this->normalizeLinks($state, $links),
            ];
            $this->pushActivity($state, 'evidence.added', 'Added sample evidence '.$sample['file_name'], 'evidence', $id);

            return $state;
        });

        return $this->store->require('evidence', $id);
    }

    public function updateEvidence(string $id, array $links): array
    {
        $this->store->update(function (array $state) use ($id, $links): array {
            $evidence = $this->must($state, 'evidence', $id);
            $evidence['links'] = $this->normalizeLinks($state, $links);
            $evidence['updated_at'] = now()->toIso8601String();
            $state['evidence'][$id] = $evidence;
            $this->pushActivity($state, 'evidence.updated', 'Updated links for '.$evidence['file_name'], 'evidence', $id);

            return $state;
        });

        return $this->store->require('evidence', $id);
    }

    public function createReport(array $data): array
    {
        $title = trim((string) ($data['title'] ?? ''));
        if ($title === '') {
            throw ValidationException::withMessages(['title' => 'Report title is required.']);
        }

        $id = $this->store->nextId('rep');
        $now = now()->toIso8601String();

        $this->store->update(function (array $state) use ($id, $title, $data, $now): array {
            $eventId = $data['event_id'] ?? null;
            if ($eventId) {
                $this->must($state, 'events', $eventId);
            }
            $state['reports'][$id] = [
                'id' => $id,
                'title' => $title,
                'event_id' => $eventId ?: null,
                'status' => 'draft',
                'generated_at' => null,
                'published_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $this->pushActivity($state, 'report.created', 'Created report '.$title, 'report', $id);

            return $state;
        });

        return $this->store->require('reports', $id);
    }

    public function updateReport(string $id, array $data): array
    {
        $title = trim((string) ($data['title'] ?? ''));
        if ($title === '') {
            throw ValidationException::withMessages(['title' => 'Report title is required.']);
        }

        $this->store->update(function (array $state) use ($id, $title, $data): array {
            $report = $this->must($state, 'reports', $id);
            $eventId = $data['event_id'] ?? null;
            if ($eventId) {
                $this->must($state, 'events', $eventId);
            }
            $report['title'] = $title;
            $report['event_id'] = $eventId ?: null;
            $report['updated_at'] = now()->toIso8601String();
            $state['reports'][$id] = $report;
            $this->pushActivity($state, 'report.updated', 'Updated report '.$title, 'report', $id);

            return $state;
        });

        return $this->store->require('reports', $id);
    }

    public function exportJson(string $reportId): array
    {
        $schema = $this->reportSchema($reportId);
        $exportId = '';

        $this->store->update(function (array $state) use ($reportId, &$exportId): array {
            $report = $this->must($state, 'reports', $reportId);
            $exportId = $this->nextPrefixedId($state, 'exp', 'exp-', 'exports');
            $now = now()->toIso8601String();
            $state['exports'][$exportId] = [
                'id' => $exportId,
                'report_id' => $reportId,
                'type' => 'json',
                'status' => 'complete',
                'created_at' => $now,
                'sample' => false,
            ];
            if ($report['status'] === 'draft') {
                $report['status'] = 'generated';
            }
            $report['generated_at'] = $report['generated_at'] ?: $now;
            $report['updated_at'] = $now;
            $state['reports'][$reportId] = $report;
            $this->pushActivity($state, 'report.exported', 'Exported JSON for '.$report['title'], 'report', $reportId);

            return $state;
        });

        return ['export_id' => $exportId, 'schema' => $schema];
    }

    public function exportPdf(string $reportId): array
    {
        $exportId = '';

        $this->store->update(function (array $state) use ($reportId, &$exportId): array {
            $report = $this->must($state, 'reports', $reportId);
            $exportId = $this->nextPrefixedId($state, 'exp', 'exp-', 'exports');
            $now = now()->toIso8601String();
            $state['exports'][$exportId] = [
                'id' => $exportId,
                'report_id' => $reportId,
                'type' => 'pdf',
                'status' => 'complete',
                'created_at' => $now,
                'sample' => true,
            ];
            if ($report['status'] === 'draft') {
                $report['status'] = 'generated';
            }
            $report['generated_at'] = $report['generated_at'] ?: $now;
            $report['updated_at'] = $now;
            $state['reports'][$reportId] = $report;
            $this->pushActivity($state, 'report.exported', 'Prepared sample PDF for '.$report['title'], 'report', $reportId);

            return $state;
        });

        return ['export_id' => $exportId];
    }

    public function reportSchema(string $reportId): array
    {
        $state = $this->store->ensureInitialized();
        $report = $this->must($state, 'reports', $reportId);
        $event = $report['event_id'] ? ($state['events'][$report['event_id']] ?? null) : null;

        $appendix = [];
        foreach ($state['evidence'] as $evidence) {
            foreach ($evidence['links'] as $link) {
                $matchesReport = $link['type'] === 'report' && $link['id'] === $reportId;
                $matchesEvent = $event && $link['type'] === 'event' && $link['id'] === $event['id'];
                if ($matchesReport || $matchesEvent) {
                    $appendix[] = [
                        'evidence_id' => $evidence['id'],
                        'file_name' => $evidence['file_name'],
                        'link_type' => $link['type'],
                        'link_id' => $link['id'],
                        'report_section_tag' => $link['tag'] ?? null,
                    ];
                }
            }
        }

        return [
            'demo' => true,
            'notice' => 'Fictional demo export generated from session state.',
            'report' => [
                'id' => $report['id'],
                'title' => $report['title'],
                'status' => $report['status'],
                'generated_at' => $report['generated_at'],
                'published_at' => $report['published_at'],
            ],
            'event' => $event ? [
                'id' => $event['id'],
                'name' => $event['name'],
                'status' => $event['status'],
            ] : null,
            'evidence_appendix' => $appendix,
        ];
    }

    public function vendorBadge(string $vendorId, ?array $state = null): array
    {
        $state ??= $this->store->ensureInitialized();
        $latest = $this->latestVendorApproval($state, $vendorId);

        if (! $latest || $latest['status'] === 'pending') {
            return ['key' => 'pending', 'label' => 'Pending', 'color' => 'warning'];
        }

        if ($latest['status'] === 'revoked') {
            return ['key' => 'revoked', 'label' => 'Revoked', 'color' => 'danger'];
        }

        if ($latest['status'] === 'approved' && ! empty($latest['expires_at'])) {
            $expires = CarbonImmutable::parse($latest['expires_at']);
            if ($expires->isPast()) {
                return ['key' => 'expired', 'label' => 'Expired', 'color' => 'danger'];
            }
            $days = (int) config('vendors.reverification_days', 30);
            if ($expires->lessThanOrEqualTo(now()->addDays($days))) {
                return ['key' => 'approaching', 'label' => 'Approaching expiry', 'color' => 'warning'];
            }
        }

        if ($latest['status'] === 'approved') {
            return ['key' => 'approved', 'label' => 'Approved', 'color' => 'success'];
        }

        return ['key' => 'pending', 'label' => 'Pending', 'color' => 'gray'];
    }

    public function latestVendorApproval(array $state, string $vendorId): ?array
    {
        $latest = null;
        foreach ($state['vendor_approvals'] as $approval) {
            if ($approval['vendor_id'] === $vendorId) {
                $latest = $approval;
            }
        }

        return $latest;
    }

    public function pendingApprovalTypes(array $event, array $state): array
    {
        $pending = [];
        foreach ($state['event_approvals'] as $approval) {
            if ($approval['event_id'] === $event['id'] && $approval['status'] === 'pending') {
                $pending[$approval['type']] = $this->approvalLabel($approval['type']);
            }
        }

        return $pending;
    }

    public function reset(): void
    {
        $this->store->reset();
    }

    private function validateVendor(array $data): void
    {
        if (trim((string) ($data['name'] ?? '')) === '') {
            throw ValidationException::withMessages(['name' => 'Vendor name is required.']);
        }
    }

    private function vendorPayload(string $id, array $data, string $created, string $updated): array
    {
        return [
            'id' => $id,
            'name' => trim((string) $data['name']),
            'category_id' => $data['category_id'] ?: null,
            'contact_name' => $data['contact_name'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'notes' => $data['notes'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
            'created_at' => $created,
            'updated_at' => $updated,
        ];
    }

    private function vendorIsReferenced(array $state, string $vendorId): bool
    {
        foreach ($state['evidence'] as $evidence) {
            foreach ($evidence['links'] as $link) {
                if ($link['type'] === 'vendor' && $link['id'] === $vendorId) {
                    return true;
                }
                if ($link['type'] === 'vendor_compliance') {
                    $profile = $state['compliance_profiles'][$link['id']] ?? null;
                    if (($profile['vendor_id'] ?? null) === $vendorId) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    private function normalizeLinks(array $state, array $links): array
    {
        $normalized = [];
        foreach ($links as $link) {
            $type = $link['type'] ?? $link['linkable_type'] ?? null;
            $id = $link['id'] ?? $link['linkable_id'] ?? null;
            if (! $type || ! $id) {
                continue;
            }
            $this->assertLinkTarget($state, $type, $id);
            $normalized[] = [
                'type' => $type,
                'id' => $id,
                'tag' => $type === 'report' ? ($link['tag'] ?? $link['report_section_tag'] ?? null) : null,
            ];
        }

        return $normalized;
    }

    private function assertLinkTarget(array $state, string $type, string $id): void
    {
        $map = [
            'event' => 'events',
            'vendor' => 'vendors',
            'vendor_compliance' => 'compliance_profiles',
            'procurement' => 'procurement_artifacts',
            'waste_plan' => 'waste_plans',
            'report' => 'reports',
        ];

        if (! isset($map[$type]) || ! isset($state[$map[$type]][$id])) {
            throw ValidationException::withMessages(['links' => 'One of the selected linked records is not available.']);
        }
    }

    private function assertUniqueSlug(array $state, string $slug, ?string $ignoreId = null): void
    {
        foreach ($state['categories'] as $category) {
            if ($category['slug'] === $slug && $category['id'] !== $ignoreId) {
                throw ValidationException::withMessages(['slug' => 'This slug is already in use.']);
            }
        }
    }

    private function approvalTypes(array $event): array
    {
        $types = ['esg', 'procurement'];
        if (! empty($event['requires_risk_approval'])) {
            $types[] = 'risk';
        }

        return $types;
    }

    private function allRequiredApproved(array $state, array $event): bool
    {
        foreach ($this->approvalTypes($event) as $type) {
            $latest = null;
            foreach ($state['event_approvals'] as $approval) {
                if ($approval['event_id'] === $event['id'] && $approval['type'] === $type) {
                    $latest = $approval;
                }
            }
            if (! $latest || $latest['status'] !== 'approved') {
                return false;
            }
        }

        return true;
    }

    private function transition(array &$state, array $event, string $to, array $metadata = []): void
    {
        $from = $event['status'];
        $event['status'] = $to;
        $event['updated_at'] = now()->toIso8601String();
        $state['events'][$event['id']] = $event;

        $historyId = $this->nextPrefixedId($state, 'hist', 'hist-', 'event_histories');
        $state['event_histories'][$historyId] = [
            'id' => $historyId,
            'event_id' => $event['id'],
            'from_status' => $from,
            'to_status' => $to,
            'changed_by' => $this->actor(),
            'changed_at' => now()->toIso8601String(),
            'metadata' => $metadata,
        ];
    }

    private function pushActivity(array &$state, string $action, string $summary, string $type, string $subjectId): void
    {
        $id = $this->nextPrefixedId($state, 'act', 'act-', 'activities');
        $state['activities'][$id] = [
            'id' => $id,
            'at' => now()->toIso8601String(),
            'actor' => $this->actor(),
            'action' => $action,
            'summary' => $summary,
            'subject_type' => $type,
            'subject_id' => $subjectId,
        ];
    }

    private function nextPrefixedId(array &$state, string $sequence, string $prefix, string $collection): string
    {
        do {
            $id = $prefix.$state['sequences'][$sequence]++;
        } while (isset($state[$collection][$id]) || isset($state[$collection][$prefix.sprintf('%02d', (int) substr($id, strlen($prefix)))]));

        return $id;
    }

    private function must(array $state, string $collection, string $id): array
    {
        if (! isset($state[$collection][$id])) {
            abort(404);
        }

        return $state[$collection][$id];
    }

    private function actor(): string
    {
        return auth()->user()?->name ?: (string) config('demo.presenter.name');
    }

    public function approvalLabel(string $type): string
    {
        return match ($type) {
            'esg' => 'ESG Approval',
            'procurement' => 'Procurement Approval',
            'risk' => 'Risk/Compliance Approval',
            default => $type,
        };
    }

    public function statusLabel(string $status): string
    {
        return match ($status) {
            'draft' => 'Draft',
            'pending_approval' => 'Pending Approval',
            'approved' => 'Approved',
            'completed' => 'Completed',
            'report_published' => 'Report Published',
            'generated' => 'Generated',
            'published' => 'Published',
            default => $status,
        };
    }
}

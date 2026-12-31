<?php

namespace App\Demo;

use Carbon\CarbonImmutable;

class DemoDataset
{
    public const FORUM_EVENT_ID = 'evt-forum';

    public function make(?CarbonImmutable $anchor = null): array
    {
        $anchor ??= CarbonImmutable::now();

        $iso = fn (int $days, int $hours = 9): string => $anchor->addDays($days)->setTime($hours, 0)->toIso8601String();
        $past = fn (int $days, int $hours = 9): string => $anchor->subDays($days)->setTime($hours, 0)->toIso8601String();

        $categories = [
            'cat-catering' => $this->category('cat-catering', 'Catering', 'catering', 'Food and beverage partners for hosted events.', $past(40)),
            'cat-venues' => $this->category('cat-venues', 'Venues', 'venues', 'Conference halls, hotels, and outdoor sites.', $past(40)),
            'cat-transport' => $this->category('cat-transport', 'Transport', 'transport', 'Staff and guest transport providers.', $past(39)),
            'cat-waste' => $this->category('cat-waste', 'Waste Services', 'waste-services', 'Collection, sorting, and recovery partners.', $past(39)),
            'cat-supplies' => $this->category('cat-supplies', 'Event Supplies', 'event-supplies', 'Print, staging, and reusable event materials.', $past(38)),
        ];

        $vendors = [
            'ven-savannah' => $this->vendor('ven-savannah', 'Savannah Plate Caterers', 'cat-catering', 'Amina Odhiambo', 'amina.odhiambo@savannahplate.test', '+254 711 200 101', 'Westlands, Nairobi', true, $past(30)),
            'ven-harvest' => $this->vendor('ven-harvest', 'Nairobi Harvest Kitchen', 'cat-catering', 'Peter Mwangi', 'peter.mwangi@harvestkitchen.test', '+254 722 200 102', 'Kilimani, Nairobi', true, $past(28)),
            'ven-mara' => $this->vendor('ven-mara', 'Mara Conference Pavilion', 'cat-venues', 'Grace Wanjiku', 'grace.wanjiku@marapavilion.test', '+254 733 200 103', 'Upper Hill, Nairobi', true, $past(27)),
            'ven-lavington' => $this->vendor('ven-lavington', 'Lavington Garden Hall', 'cat-venues', 'Samuel Otieno', 's.otieno@lavingtongarden.test', '+254 700 200 104', 'Lavington, Nairobi', true, $past(26)),
            'ven-rift' => $this->vendor('ven-rift', 'Rift Valley Shuttle Co.', 'cat-transport', 'Daniel Kiprop', 'daniel.kiprop@riftshuttle.test', '+254 712 200 105', 'Nakuru Town', true, $past(25)),
            'ven-coast' => $this->vendor('ven-coast', 'Coastline Executive Transfers', 'cat-transport', 'Fatma Ali', 'fatma.ali@coastlinetransfers.test', '+254 721 200 106', 'Nyali, Mombasa', true, $past(24)),
            'ven-upcycle' => $this->vendor('ven-upcycle', 'Upcycle Kenya Services', 'cat-waste', 'Brian Ochieng', 'brian.ochieng@upcyclekenya.test', '+254 734 200 107', 'Industrial Area, Nairobi', true, $past(23)),
            'ven-cleanloop' => $this->vendor('ven-cleanloop', 'CleanLoop Waste Partners', 'cat-waste', 'Lucy Njeri', 'lucy.njeri@cleanloop.test', '+254 701 200 108', 'Thika Road, Nairobi', true, $past(22)),
            'ven-ecoprint' => $this->vendor('ven-ecoprint', 'EcoPrint Nairobi', 'cat-supplies', 'James Mutiso', 'james.mutiso@ecoprint.test', '+254 713 200 109', 'Ngong Road, Nairobi', true, $past(21)),
            'ven-baobab' => $this->vendor('ven-baobab', 'Baobab Event Supplies', 'cat-supplies', 'Halima Yusuf', 'halima.yusuf@baobabsupplies.test', '+254 723 200 110', 'Nyali Centre, Mombasa', false, $past(20)),
        ];

        $vendorApprovals = [
            'vap-01' => $this->vendorApproval('vap-01', 'ven-savannah', 'approved', $past(20), $iso(180), 'Annual catering approval.'),
            'vap-02' => $this->vendorApproval('vap-02', 'ven-harvest', 'pending', null, null, 'Awaiting insurance pack.'),
            'vap-03' => $this->vendorApproval('vap-03', 'ven-mara', 'approved', $past(18), $iso(200), 'Venue safety pack complete.'),
            'vap-04' => $this->vendorApproval('vap-04', 'ven-lavington', 'approved', $past(340), $iso(12), 'Approval approaching expiry.'),
            'vap-05' => $this->vendorApproval('vap-05', 'ven-rift', 'approved', $past(15), $iso(160), 'Fleet inspection recorded.'),
            'vap-06' => $this->vendorApproval('vap-06', 'ven-coast', 'approved', $past(400), $past(8), 'Expired after coastal season.'),
            'vap-07' => $this->vendorApproval('vap-07', 'ven-upcycle', 'approved', $past(12), $iso(220), 'Licensed recovery partner.'),
            'vap-08' => $this->vendorApproval('vap-08', 'ven-cleanloop', 'pending', null, null, 'Pending waste licence review.'),
            'vap-09' => $this->vendorApproval('vap-09', 'ven-ecoprint', 'approved', $past(10), $iso(300), 'Low-impact print vendor.'),
            'vap-10' => $this->vendorApproval('vap-10', 'ven-baobab', 'revoked', $past(6), null, 'Revoked after missed delivery SLA.'),
        ];

        $events = [
            self::FORUM_EVENT_ID => $this->event(self::FORUM_EVENT_ID, 'Bank-2 Sustainability Forum', 'draft', true, $past(2), $past(2)),
            'evt-offsite' => $this->event('evt-offsite', 'Q1 Branch Managers Offsite', 'draft', false, $past(5), $past(5)),
            'evt-clinic' => $this->event('evt-clinic', 'Nairobi Green Procurement Clinic', 'draft', false, $past(4), $past(3)),
            'evt-client' => $this->event('evt-client', 'Westlands Client Appreciation Evening', 'pending_approval', false, $past(12), $past(1)),
            'evt-mombasa' => $this->event('evt-mombasa', 'Mombasa Coastal Resilience Roundtable', 'pending_approval', true, $past(11), $past(2)),
            'evt-kisumu' => $this->event('evt-kisumu', 'Kisumu Community Banking Day', 'pending_approval', false, $past(9), $past(1)),
            'evt-nakuru' => $this->event('evt-nakuru', 'Nakuru Supplier ESG Workshop', 'approved', false, $past(20), $past(6)),
            'evt-karen' => $this->event('evt-karen', 'Karen Leadership Retreat', 'approved', true, $past(18), $past(5)),
            'evt-eldoret' => $this->event('evt-eldoret', 'Eldoret Agri-Finance Field Day', 'completed', false, $past(35), $past(8)),
            'evt-thika' => $this->event('evt-thika', 'Thika Road Staff Volunteer Day', 'completed', false, $past(32), $past(7)),
            'evt-assembly' => $this->event('evt-assembly', 'Bank-2 Annual Stakeholder Assembly', 'report_published', true, $past(50), $past(10)),
            'evt-briefing' => $this->event('evt-briefing', 'Upper Hill Disclosure Briefing', 'report_published', false, $past(45), $past(9)),
        ];

        $approvals = [];
        $histories = [];
        $historySeq = 1;
        $approvalSeq = 1;

        $seedWorkflow = function (string $eventId, string $status, bool $risk, int $age) use (&$approvals, &$histories, &$historySeq, &$approvalSeq, $past): void {
            $histories['hist-'.$historySeq] = $this->history('hist-'.$historySeq, $eventId, null, 'draft', $past($age + 1));
            $historySeq++;

            if ($status === 'draft') {
                return;
            }

            $types = $risk ? ['esg', 'procurement', 'risk'] : ['esg', 'procurement'];
            foreach ($types as $type) {
                $decision = $status === 'pending_approval' && $type === 'procurement' ? 'pending' : 'approved';
                if ($status === 'pending_approval' && $eventId === 'evt-kisumu' && $type === 'esg') {
                    $decision = 'pending';
                }
                $approvals['eap-'.$approvalSeq] = $this->eventApproval(
                    'eap-'.$approvalSeq,
                    $eventId,
                    $type,
                    $decision,
                    $past($age),
                    $decision === 'pending' ? null : $past($age - 1)
                );
                $approvalSeq++;
            }

            $histories['hist-'.$historySeq] = $this->history('hist-'.$historySeq, $eventId, 'draft', 'pending_approval', $past($age));
            $historySeq++;

            if (in_array($status, ['approved', 'completed', 'report_published'], true)) {
                $histories['hist-'.$historySeq] = $this->history('hist-'.$historySeq, $eventId, 'pending_approval', 'approved', $past($age - 2));
                $historySeq++;
            }
            if (in_array($status, ['completed', 'report_published'], true)) {
                $histories['hist-'.$historySeq] = $this->history('hist-'.$historySeq, $eventId, 'approved', 'completed', $past($age - 4));
                $historySeq++;
            }
            if ($status === 'report_published') {
                $histories['hist-'.$historySeq] = $this->history('hist-'.$historySeq, $eventId, 'completed', 'report_published', $past($age - 6));
                $historySeq++;
            }
        };

        $seedWorkflow(self::FORUM_EVENT_ID, 'draft', true, 2);
        $seedWorkflow('evt-offsite', 'draft', false, 5);
        $seedWorkflow('evt-clinic', 'draft', false, 4);
        $seedWorkflow('evt-client', 'pending_approval', false, 12);
        $seedWorkflow('evt-mombasa', 'pending_approval', true, 11);
        $seedWorkflow('evt-kisumu', 'pending_approval', false, 9);
        $seedWorkflow('evt-nakuru', 'approved', false, 20);
        $seedWorkflow('evt-karen', 'approved', true, 18);
        $seedWorkflow('evt-eldoret', 'completed', false, 35);
        $seedWorkflow('evt-thika', 'completed', false, 32);
        $seedWorkflow('evt-assembly', 'report_published', true, 50);
        $seedWorkflow('evt-briefing', 'report_published', false, 45);

        $reports = [
            'rep-eldoret' => $this->report('rep-eldoret', 'Eldoret Agri-Finance Field Day disclosure', 'evt-eldoret', 'draft', $past(7), null, null),
            'rep-thika' => $this->report('rep-thika', 'Thika Road Volunteer Day draft', 'evt-thika', 'draft', $past(6), null, null),
            'rep-nakuru' => $this->report('rep-nakuru', 'Nakuru Supplier ESG Workshop pack', 'evt-nakuru', 'generated', $past(5), $past(4), null),
            'rep-karen' => $this->report('rep-karen', 'Karen Leadership Retreat pack', 'evt-karen', 'generated', $past(5), $past(3), null),
            'rep-assembly' => $this->report('rep-assembly', 'Bank-2 Annual Stakeholder Assembly report', 'evt-assembly', 'published', $past(12), $past(11), $past(10)),
            'rep-briefing' => $this->report('rep-briefing', 'Upper Hill Disclosure Briefing report', 'evt-briefing', 'published', $past(11), $past(10), $past(9)),
        ];

        $procurement = [
            'pa-forum' => ['id' => 'pa-forum', 'name' => 'Forum catering purchase order', 'event_id' => self::FORUM_EVENT_ID],
            'pa-assembly' => ['id' => 'pa-assembly', 'name' => 'Assembly AV hire order', 'event_id' => 'evt-assembly'],
            'pa-client' => ['id' => 'pa-client', 'name' => 'Client evening catering order', 'event_id' => 'evt-client'],
        ];

        $wastePlans = [
            'wp-forum' => ['id' => 'wp-forum', 'name' => 'Forum waste segregation plan', 'event_id' => self::FORUM_EVENT_ID],
            'wp-assembly' => ['id' => 'wp-assembly', 'name' => 'Assembly recovery plan', 'event_id' => 'evt-assembly'],
            'wp-thika' => ['id' => 'wp-thika', 'name' => 'Volunteer day cleanup plan', 'event_id' => 'evt-thika'],
        ];

        $compliance = [
            'vcp-savannah' => ['id' => 'vcp-savannah', 'vendor_id' => 'ven-savannah', 'name' => 'Savannah Plate compliance profile'],
            'vcp-upcycle' => ['id' => 'vcp-upcycle', 'vendor_id' => 'ven-upcycle', 'name' => 'Upcycle Kenya compliance profile'],
            'vcp-mara' => ['id' => 'vcp-mara', 'vendor_id' => 'ven-mara', 'name' => 'Mara Pavilion compliance profile'],
        ];

        $samples = $this->sampleFiles();

        $evidence = [
            'ev-01' => $this->evidence('ev-01', $samples['forum-agenda'], $past(2), [['type' => 'event', 'id' => self::FORUM_EVENT_ID, 'tag' => null]]),
            'ev-02' => $this->evidence('ev-02', $samples['catering-menu'], $past(2), [['type' => 'vendor', 'id' => 'ven-savannah', 'tag' => null], ['type' => 'procurement', 'id' => 'pa-forum', 'tag' => null]]),
            'ev-03' => $this->evidence('ev-03', $samples['venue-pack'], $past(18), [['type' => 'vendor', 'id' => 'ven-mara', 'tag' => null]]),
            'ev-04' => $this->evidence('ev-04', $samples['waste-plan'], $past(3), [['type' => 'waste_plan', 'id' => 'wp-forum', 'tag' => null], ['type' => 'event', 'id' => self::FORUM_EVENT_ID, 'tag' => null]]),
            'ev-05' => $this->evidence('ev-05', $samples['insurance'], $past(20), [['type' => 'vendor_compliance', 'id' => 'vcp-savannah', 'tag' => null]]),
            'ev-06' => $this->evidence('ev-06', $samples['transport-log'], $past(15), [['type' => 'vendor', 'id' => 'ven-rift', 'tag' => null], ['type' => 'event', 'id' => 'evt-nakuru', 'tag' => null]]),
            'ev-07' => $this->evidence('ev-07', $samples['attendance'], $past(8), [['type' => 'event', 'id' => 'evt-eldoret', 'tag' => null], ['type' => 'report', 'id' => 'rep-eldoret', 'tag' => 'participation']]),
            'ev-08' => $this->evidence('ev-08', $samples['volunteer'], $past(7), [['type' => 'event', 'id' => 'evt-thika', 'tag' => null], ['type' => 'waste_plan', 'id' => 'wp-thika', 'tag' => null]]),
            'ev-09' => $this->evidence('ev-09', $samples['assembly-programme'], $past(12), [['type' => 'event', 'id' => 'evt-assembly', 'tag' => null], ['type' => 'report', 'id' => 'rep-assembly', 'tag' => 'programme']]),
            'ev-10' => $this->evidence('ev-10', $samples['disclosure-note'], $past(9), [['type' => 'report', 'id' => 'rep-briefing', 'tag' => 'disclosure'], ['type' => 'event', 'id' => 'evt-briefing', 'tag' => null]]),
            'ev-11' => $this->evidence('ev-11', $samples['licence'], $past(12), [['type' => 'vendor_compliance', 'id' => 'vcp-upcycle', 'tag' => null], ['type' => 'vendor', 'id' => 'ven-upcycle', 'tag' => null]]),
            'ev-12' => $this->evidence('ev-12', $samples['client-invite'], $past(1), [['type' => 'event', 'id' => 'evt-client', 'tag' => null], ['type' => 'procurement', 'id' => 'pa-client', 'tag' => null]]),
            'ev-13' => $this->evidence('ev-13', $samples['workshop-slides'], $past(6), [['type' => 'event', 'id' => 'evt-nakuru', 'tag' => null], ['type' => 'report', 'id' => 'rep-nakuru', 'tag' => 'workshop']]),
            'ev-14' => $this->evidence('ev-14', $samples['retreat-brief'], $past(5), [['type' => 'event', 'id' => 'evt-karen', 'tag' => null], ['type' => 'vendor', 'id' => 'ven-lavington', 'tag' => null]]),
            'ev-15' => $this->evidence('ev-15', $samples['print-spec'], $past(4), [['type' => 'vendor', 'id' => 'ven-ecoprint', 'tag' => null], ['type' => 'report', 'id' => 'rep-assembly', 'tag' => 'appendix']]),
        ];

        $exports = [
            'exp-01' => $this->export('exp-01', 'rep-assembly', 'json', $past(10)),
            'exp-02' => $this->export('exp-02', 'rep-assembly', 'pdf', $past(10)),
            'exp-03' => $this->export('exp-03', 'rep-briefing', 'json', $past(9)),
            'exp-04' => $this->export('exp-04', 'rep-nakuru', 'json', $past(4)),
        ];

        $activities = $this->seedActivities($past);

        return [
            'initialized_at' => $anchor->toIso8601String(),
            'sequences' => [
                'evt' => 0,
                'ven' => 0,
                'cat' => 0,
                'ev' => 0,
                'rep' => 0,
                'eap' => $approvalSeq,
                'hist' => $historySeq,
                'vap' => 11,
                'exp' => 5,
                'lnk' => 30,
                'act' => 21,
            ],
            'categories' => $categories,
            'vendors' => $vendors,
            'vendor_approvals' => $vendorApprovals,
            'events' => $events,
            'event_approvals' => $approvals,
            'event_histories' => $histories,
            'reports' => $reports,
            'evidence' => $evidence,
            'exports' => $exports,
            'procurement_artifacts' => $procurement,
            'waste_plans' => $wastePlans,
            'compliance_profiles' => $compliance,
            'activities' => $activities,
            'sample_files' => $samples,
        ];
    }

    public function sampleFiles(): array
    {
        return [
            'forum-agenda' => $this->sample('forum-agenda', 'bank-2-sustainability-forum-agenda.pdf', 'application/pdf', 'forum-agenda.pdf'),
            'catering-menu' => $this->sample('catering-menu', 'savannah-plate-forum-menu.pdf', 'application/pdf', 'catering-menu.pdf'),
            'venue-pack' => $this->sample('venue-pack', 'mara-pavilion-safety-pack.pdf', 'application/pdf', 'venue-safety-pack.pdf'),
            'waste-plan' => $this->sample('waste-plan', 'forum-waste-segregation-plan.pdf', 'application/pdf', 'waste-plan.pdf'),
            'insurance' => $this->sample('insurance', 'savannah-plate-insurance-certificate.pdf', 'application/pdf', 'insurance-certificate.pdf'),
            'transport-log' => $this->sample('transport-log', 'rift-valley-shuttle-manifest.csv', 'text/csv', 'transport-manifest.csv'),
            'attendance' => $this->sample('attendance', 'eldoret-field-day-attendance.csv', 'text/csv', 'attendance-register.csv'),
            'volunteer' => $this->sample('volunteer', 'thika-volunteer-day-brief.pdf', 'application/pdf', 'volunteer-brief.pdf'),
            'assembly-programme' => $this->sample('assembly-programme', 'stakeholder-assembly-programme.pdf', 'application/pdf', 'assembly-programme.pdf'),
            'disclosure-note' => $this->sample('disclosure-note', 'upper-hill-disclosure-note.pdf', 'application/pdf', 'disclosure-note.pdf'),
            'licence' => $this->sample('licence', 'upcycle-kenya-waste-licence.pdf', 'application/pdf', 'waste-licence.pdf'),
            'client-invite' => $this->sample('client-invite', 'westlands-client-evening-invite.pdf', 'application/pdf', 'client-invite.pdf'),
            'workshop-slides' => $this->sample('workshop-slides', 'nakuru-esg-workshop-slides.pdf', 'application/pdf', 'workshop-slides.pdf'),
            'retreat-brief' => $this->sample('retreat-brief', 'karen-leadership-retreat-brief.pdf', 'application/pdf', 'retreat-brief.pdf'),
            'print-spec' => $this->sample('print-spec', 'ecoprint-assembly-print-spec.pdf', 'application/pdf', 'print-spec.pdf'),
            'generic-note' => $this->sample('generic-note', 'bank-2-demo-supporting-note.pdf', 'application/pdf', 'supporting-note.pdf'),
        ];
    }

    public function samplePath(string $filename): string
    {
        return resource_path('demo/files/'.$filename);
    }

    private function category(string $id, string $name, string $slug, string $description, string $created): array
    {
        return compact('id', 'name', 'slug', 'description') + ['created_at' => $created, 'updated_at' => $created];
    }

    private function vendor(string $id, string $name, string $categoryId, string $contact, string $email, string $phone, string $address, bool $active, string $created): array
    {
        return [
            'id' => $id,
            'name' => $name,
            'category_id' => $categoryId,
            'contact_name' => $contact,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'notes' => 'Fictional demo vendor for Bank-2 presentations.',
            'is_active' => $active,
            'created_at' => $created,
            'updated_at' => $created,
        ];
    }

    private function vendorApproval(string $id, string $vendorId, string $status, ?string $approvedAt, ?string $expiresAt, string $notes): array
    {
        return [
            'id' => $id,
            'vendor_id' => $vendorId,
            'status' => $status,
            'approved_by' => $approvedAt ? 'Bank-2 Demo Presenter' : null,
            'approved_at' => $approvedAt,
            'expires_at' => $expiresAt,
            'notes' => $notes,
        ];
    }

    private function event(string $id, string $name, string $status, bool $risk, string $created, string $updated): array
    {
        return [
            'id' => $id,
            'name' => $name,
            'status' => $status,
            'requires_risk_approval' => $risk,
            'created_at' => $created,
            'updated_at' => $updated,
        ];
    }

    private function eventApproval(string $id, string $eventId, string $type, string $status, string $requestedAt, ?string $decidedAt): array
    {
        return [
            'id' => $id,
            'event_id' => $eventId,
            'type' => $type,
            'status' => $status,
            'requested_by' => 'Bank-2 Demo Presenter',
            'decided_by' => $decidedAt ? 'Bank-2 Demo Presenter' : null,
            'requested_at' => $requestedAt,
            'decided_at' => $decidedAt,
            'notes' => $status === 'approved' ? 'Recorded in the demo fixture.' : null,
        ];
    }

    private function history(string $id, string $eventId, ?string $from, string $to, string $at): array
    {
        return [
            'id' => $id,
            'event_id' => $eventId,
            'from_status' => $from,
            'to_status' => $to,
            'changed_by' => 'Bank-2 Demo Presenter',
            'changed_at' => $at,
            'metadata' => [],
        ];
    }

    private function report(string $id, string $title, ?string $eventId, string $status, string $created, ?string $generated, ?string $published): array
    {
        return [
            'id' => $id,
            'title' => $title,
            'event_id' => $eventId,
            'status' => $status,
            'generated_at' => $generated,
            'published_at' => $published,
            'created_at' => $created,
            'updated_at' => $published ?: ($generated ?: $created),
        ];
    }

    private function evidence(string $id, array $sample, string $created, array $links): array
    {
        $path = $this->samplePath($sample['storage_name']);
        $size = is_file($path) ? filesize($path) : 1200;

        return [
            'id' => $id,
            'file_name' => $sample['file_name'],
            'storage_name' => $sample['storage_name'],
            'mime_type' => $sample['mime_type'],
            'file_size' => $size,
            'sample_key' => $sample['key'],
            'uploaded_by' => 'Bank-2 Demo Presenter',
            'created_at' => $created,
            'updated_at' => $created,
            'links' => $links,
        ];
    }

    private function export(string $id, string $reportId, string $type, string $created): array
    {
        return [
            'id' => $id,
            'report_id' => $reportId,
            'type' => $type,
            'status' => 'complete',
            'created_at' => $created,
            'sample' => $type === 'pdf',
        ];
    }

    private function sample(string $key, string $fileName, string $mime, string $storage): array
    {
        return [
            'key' => $key,
            'file_name' => $fileName,
            'mime_type' => $mime,
            'storage_name' => $storage,
        ];
    }

    private function seedActivities(callable $past): array
    {
        $rows = [
            ['act-01', 50, 'event.created', 'Created Bank-2 Annual Stakeholder Assembly', 'event', 'evt-assembly'],
            ['act-02', 48, 'event.approval_requested', 'Requested approvals for the Annual Stakeholder Assembly', 'event', 'evt-assembly'],
            ['act-03', 46, 'event.approved', 'Assembly received ESG, Procurement, and Risk approval', 'event', 'evt-assembly'],
            ['act-04', 12, 'report.published', 'Published the Annual Stakeholder Assembly report', 'report', 'rep-assembly'],
            ['act-05', 45, 'event.created', 'Created Upper Hill Disclosure Briefing', 'event', 'evt-briefing'],
            ['act-06', 9, 'report.published', 'Published the Upper Hill Disclosure Briefing report', 'report', 'rep-briefing'],
            ['act-07', 35, 'event.completed', 'Completed Eldoret Agri-Finance Field Day', 'event', 'evt-eldoret'],
            ['act-08', 32, 'event.completed', 'Completed Thika Road Staff Volunteer Day', 'event', 'evt-thika'],
            ['act-09', 20, 'vendor.approved', 'Approved Savannah Plate Caterers', 'vendor', 'ven-savannah'],
            ['act-10', 18, 'vendor.approved', 'Approved Mara Conference Pavilion', 'vendor', 'ven-mara'],
            ['act-11', 12, 'vendor.approved', 'Approved Upcycle Kenya Services', 'vendor', 'ven-upcycle'],
            ['act-12', 8, 'vendor.expired', 'Coastline Executive Transfers approval expired', 'vendor', 'ven-coast'],
            ['act-13', 6, 'vendor.revoked', 'Revoked Baobab Event Supplies', 'vendor', 'ven-baobab'],
            ['act-14', 12, 'event.approval_requested', 'Requested approvals for Westlands Client Appreciation Evening', 'event', 'evt-client'],
            ['act-15', 11, 'event.approval_requested', 'Requested approvals for Mombasa Coastal Resilience Roundtable', 'event', 'evt-mombasa'],
            ['act-16', 9, 'event.approval_requested', 'Requested approvals for Kisumu Community Banking Day', 'event', 'evt-kisumu'],
            ['act-17', 4, 'evidence.added', 'Added forum waste segregation plan', 'evidence', 'ev-04'],
            ['act-18', 2, 'event.created', 'Created Bank-2 Sustainability Forum draft', 'event', self::FORUM_EVENT_ID],
            ['act-19', 5, 'report.generated', 'Generated Nakuru Supplier ESG Workshop pack', 'report', 'rep-nakuru'],
            ['act-20', 3, 'report.generated', 'Generated Karen Leadership Retreat pack', 'report', 'rep-karen'],
        ];

        $activities = [];
        foreach ($rows as [$id, $days, $action, $summary, $type, $subject]) {
            $activities[$id] = [
                'id' => $id,
                'at' => $past($days, 11),
                'actor' => 'Bank-2 Demo Presenter',
                'action' => $action,
                'summary' => $summary,
                'subject_type' => $type,
                'subject_id' => $subject,
            ];
        }

        return $activities;
    }
}

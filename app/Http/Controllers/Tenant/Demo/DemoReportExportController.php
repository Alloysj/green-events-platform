<?php

namespace App\Http\Controllers\Tenant\Demo;

use App\Demo\DemoActions;
use App\Demo\DemoDataset;
use App\Demo\DemoMode;
use App\Demo\DemoSampleFiles;
use App\Support\Roles;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DemoReportExportController extends Controller
{
    public function json(Request $request, string $report, DemoActions $actions)
    {
        $this->authorizeDemo($request);

        $result = $actions->exportJson($report);
        $filename = 'demo-report-'.$report.'.json';

        return response()->streamDownload(function () use ($result): void {
            echo json_encode($result['schema'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        }, $filename, [
            'Content-Type' => 'application/json',
        ]);
    }

    public function pdf(Request $request, string $report, DemoActions $actions, DemoDataset $dataset)
    {
        $this->authorizeDemo($request);

        $actions->exportPdf($report);
        DemoSampleFiles::ensureBundled();

        $path = $dataset->samplePath((string) config('demo.sample_pdf'));
        abort_unless(is_file($path), 404);

        return response()->download($path, 'illustrative-demo-report.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }

    private function authorizeDemo(Request $request): void
    {
        abort_unless(DemoMode::active(), 404);

        $user = $request->user();
        if (! $user || ! $user->hasAnyRole(Roles::tenantRoles())) {
            abort(403);
        }
    }
}

<?php

namespace App\Http\Controllers\Tenant\Demo;

use App\Demo\DemoDataset;
use App\Demo\DemoMode;
use App\Demo\DemoSampleFiles;
use App\Demo\DemoStateStore;
use App\Support\Roles;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DemoEvidenceDownloadController extends Controller
{
    public function __invoke(Request $request, string $evidence, DemoStateStore $store, DemoDataset $dataset)
    {
        abort_unless(DemoMode::active(), 404);

        $user = $request->user();
        if (! $user || ! $user->hasAnyRole(Roles::tenantRoles())) {
            abort(403);
        }

        DemoSampleFiles::ensureBundled();
        $record = $store->require('evidence', $evidence);
        $path = $dataset->samplePath($record['storage_name']);

        abort_unless(is_file($path), 404);

        return response()->download($path, $record['file_name'], [
            'Content-Type' => $record['mime_type'] ?? 'application/octet-stream',
        ]);
    }
}

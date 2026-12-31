<?php

namespace App\Http\Controllers\Tenant\Demo;

use App\Demo\DemoActions;
use App\Demo\DemoMode;
use App\Support\Roles;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DemoReportPreviewController extends Controller
{
    public function __invoke(Request $request, string $report, DemoActions $actions)
    {
        abort_unless(DemoMode::active(), 404);

        $user = $request->user();
        if (! $user || ! $user->hasAnyRole(Roles::tenantRoles())) {
            abort(403);
        }

        $schema = $actions->reportSchema($report);

        return response()->view('filament.tenant.demo.report-preview', [
            'schema' => $schema,
        ]);
    }
}

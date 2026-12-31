<?php

namespace App\Http\Controllers\Tenant\Demo;

use App\Demo\DemoActions;
use App\Demo\DemoMode;
use App\Support\Roles;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DemoResetController extends Controller
{
    public function __invoke(Request $request, DemoActions $actions)
    {
        abort_unless(DemoMode::active(), 404);

        $user = $request->user();
        if (! $user || ! $user->hasRole(Roles::TENANT_ADMIN)) {
            abort(403);
        }

        $actions->reset();

        return redirect('/app')->with('demo_reset', true);
    }
}

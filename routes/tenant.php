<?php

use App\Http\Controllers\Tenant\Demo\DemoEvidenceDownloadController;
use App\Http\Controllers\Tenant\Demo\DemoReportExportController;
use App\Http\Controllers\Tenant\Demo\DemoReportPreviewController;
use App\Http\Controllers\Tenant\Demo\DemoResetController;
use App\Http\Controllers\Tenant\EvidenceDownloadController;
use App\Http\Controllers\Tenant\ReportExportDownloadController;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomainOrSubdomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

$tenancyMiddleware = app()->environment(['local', 'testing'])
    ? [InitializeTenancyByDomain::class]
    : [InitializeTenancyByDomainOrSubdomain::class, PreventAccessFromCentralDomains::class];

Route::middleware($tenancyMiddleware)->group(function () {
    Route::get('/tenant/ping', function () {
        return response()->json(['tenant' => tenant('id')]);
    });

    Route::get('/app/evidence/{evidence}/download', EvidenceDownloadController::class)
        ->middleware([\App\Http\Middleware\BlockOperationalDownloadsInDemo::class, 'auth', 'signed'])
        ->name('tenant.evidence.download');

    Route::get('/app/reports/exports/{reportExport}/download', ReportExportDownloadController::class)
        ->middleware([\App\Http\Middleware\BlockOperationalDownloadsInDemo::class, 'auth', 'signed'])
        ->name('tenant.report-exports.download');

    Route::middleware(['auth'])->group(function () {
        Route::get('/app/demo-files/evidence/{evidence}/download', DemoEvidenceDownloadController::class)
            ->name('tenant.demo.evidence.download');
        Route::get('/app/demo-files/reports/{report}/preview', DemoReportPreviewController::class)
            ->name('tenant.demo.reports.preview');
        Route::get('/app/demo-files/reports/{report}/json', [DemoReportExportController::class, 'json'])
            ->name('tenant.demo.reports.json');
        Route::get('/app/demo-files/reports/{report}/pdf', [DemoReportExportController::class, 'pdf'])
            ->name('tenant.demo.reports.pdf');
        Route::post('/app/demo-files/reset', DemoResetController::class)
            ->name('tenant.demo.reset');
    });
});

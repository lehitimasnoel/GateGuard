<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\VisitorPassApprovalController;
use App\Http\Controllers\VisitorManagementController;
use App\Http\Controllers\VisitorPassManagementController;
use App\Http\Controllers\AccessLogController;
use App\Http\Controllers\KioskDeviceController;
use App\Http\Controllers\DeviceEventController;
use App\Http\Controllers\GateOverrideController;
use App\Http\Controllers\GuardGateOverrideController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\GuardQrScannerController;
use App\Http\Controllers\GuardVisitorActivityController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
});

Route::middleware(['auth', 'role:administrator'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('dashboard.admin');
    })->name('admin.dashboard');

        Route::get('/admin/staff', [StaffController::class, 'index'])
        ->name('staff.index');

    Route::post('/admin/staff', [StaffController::class, 'store'])
        ->name('staff.store');

    Route::get('/admin/visitor-passes', [VisitorPassApprovalController::class, 'index'])
    ->name('admin.visitor-passes.index');

    Route::post('/admin/visitor-passes/{id}/approve', [VisitorPassApprovalController::class, 'approve'])
    ->name('admin.visitor-passes.approve');

    Route::post('/admin/visitor-passes/{id}/reject', [VisitorPassApprovalController::class, 'reject'])
    ->name('admin.visitor-passes.reject');

    Route::get('/admin/visitors', [VisitorManagementController::class, 'index'])
    ->name('admin.visitors.index');

    // Visitor Pass Management
    Route::get('/admin/visitor-pass-management', [VisitorPassManagementController::class, 'index'])
        ->name('admin.visitor-pass-management.index');

    Route::post('/admin/visitor-pass-management/{id}/revoke', [VisitorPassManagementController::class, 'revoke'])
        ->name('admin.visitor-pass-management.revoke');

    Route::get('/admin/access-logs', [AccessLogController::class, 'index'])
    ->name('admin.access-logs.index');

    // Kiosk Device Management
Route::get('/admin/kiosk-devices', [KioskDeviceController::class, 'index'])
    ->name('admin.kiosk-devices.index');

Route::post('/admin/kiosk-devices', [KioskDeviceController::class, 'store'])
    ->name('admin.kiosk-devices.store');

Route::put('/admin/kiosk-devices/{id}', [KioskDeviceController::class, 'update'])
    ->name('admin.kiosk-devices.update');

Route::post('/admin/kiosk-devices/{id}/toggle-status', [KioskDeviceController::class, 'toggleStatus'])
    ->name('admin.kiosk-devices.toggle-status');

Route::post('/admin/kiosk-devices/{id}/rotate-secret', [KioskDeviceController::class, 'rotateSecret'])
    ->name('admin.kiosk-devices.rotate-secret');

    // Device Events Monitoring
Route::get('/admin/device-events', [DeviceEventController::class, 'index'])
    ->name('admin.device-events.index');

Route::post('/admin/device-events/{id}/acknowledge', [DeviceEventController::class, 'acknowledge'])
    ->name('admin.device-events.acknowledge');

    // Gate Override Management
Route::get('/admin/gate-overrides', [GateOverrideController::class, 'index'])
    ->name('admin.gate-overrides.index');

Route::post('/admin/gate-overrides/{id}/review', [GateOverrideController::class, 'review'])
    ->name('admin.gate-overrides.review');

    // Reports Dashboard
Route::get('/admin/reports', [ReportsController::class, 'index'])
    ->name('admin.reports.index');
});

Route::middleware(['auth', 'role:security_guard'])->group(function () {
    Route::get('/guard/dashboard', function () {
        return view('dashboard.guard');
    })->name('guard.dashboard');

    // Guard Gate Override Requests
Route::get('/guard/gate-overrides', [GuardGateOverrideController::class, 'index'])
    ->name('guard.gate-overrides.index');

Route::post('/guard/gate-overrides', [GuardGateOverrideController::class, 'store'])
    ->name('guard.gate-overrides.store');

        // Guard QR Scanner
    Route::get('/guard/qr-scanner', [GuardQrScannerController::class, 'index'])
        ->name('guard.qr-scanner.index');

    Route::post('/guard/qr-scanner/validate', [GuardQrScannerController::class, 'validate'])
        ->name('guard.qr-scanner.validate');

        Route::get('/guard/visitor-activity', [GuardVisitorActivityController::class, 'index'])
    ->name('guard.visitor-activity.index');
});

// Public Visitor Registration
Route::get('/visitor/register', [VisitorController::class, 'create'])
    ->name('visitors.create');

Route::post('/visitor/register', [VisitorController::class, 'store'])
    ->name('visitors.store');

Route::get('/visitor/success/{referenceCode}', [VisitorController::class, 'success'])
    ->name('visitors.success');




<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrValidationController;

Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'GateGuard API is working!',
        'system' => 'GateGuard',
    ]);
});

Route::middleware('kiosk.device')->get('/kiosk/test', function (Request $request) {
    $device = $request->attributes->get('kiosk_device');

    return response()->json([
        'success' => true,
        'message' => 'Kiosk authentication successful!',
        'device_code' => $device->device_code,
        'device_name' => $device->device_name,
    ]);
});

Route::middleware('kiosk.device')->post(
    '/kiosk/validate-qr',
    [QrValidationController::class, 'validatePass']
);

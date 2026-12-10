<?php

namespace App\Http\Middleware;

use App\Models\KioskDevice;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateKioskDevice
{
    public function handle(Request $request, Closure $next): Response
    {
        $deviceCode = $request->header('X-Device-Code');
        $deviceKey = $request->header('X-Device-Key');

        if (!$deviceCode || !$deviceKey) {
            return response()->json([
                'success' => false,
                'message' => 'Missing kiosk device credentials.',
            ], 401);
        }

        $device = KioskDevice::where('device_code', $deviceCode)->first();

        if (!$device || $device->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized or inactive kiosk device.',
            ], 401);
        }

        $providedHash = hash('sha256', $deviceKey);

        if (!hash_equals($device->credential_hash, $providedHash)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid kiosk device credentials.',
            ], 401);
        }

        $device->update([
            'last_seen_at' => now(),
        ]);

        $request->attributes->set('kiosk_device', $device);

        return $next($request);
    }
}

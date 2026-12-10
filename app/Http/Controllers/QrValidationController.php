<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\VisitorPass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QrValidationController extends Controller
{
    public function validatePass(Request $request)
    {
        $device = $request->attributes->get('kiosk_device');

        $token = $request->input('token');

        return DB::transaction(function () use ($request, $device, $token) {

            $pass = null;
            $visitor = null;
            $reason = null;

            if (!is_string($token) || $token === '') {
                $reason = 'Missing or invalid QR token.';
            } else {
                $tokenHash = hash('sha256', $token);

                $pass = VisitorPass::with('visitor')
                    ->where('token_hash', $tokenHash)
                    ->lockForUpdate()
                    ->first();

                if (!$pass) {
                    $reason = 'Unknown QR code.';
                } else {
                    $visitor = $pass->visitor;

                    if ($pass->status !== 'active') {
                        $reason = 'Visitor pass is not active.';
                    } elseif (!$pass->valid_from || $pass->valid_from->isFuture()) {
                        $reason = 'Visitor pass is not yet valid.';
                    } elseif (!$pass->expires_at || $pass->expires_at->isPast()) {
                        $reason = 'Visitor pass has expired.';
                    } elseif (!$visitor || $visitor->status !== 'approved') {
                        $reason = 'Visitor is not approved.';
                    }
                }
            }

            $approved = $reason === null;

            AccessLog::create([
                'visitor_id' => $visitor?->id,
                'visitor_pass_id' => $pass?->id,
                'kiosk_device_id' => $device->id,
                'processed_by' => null,
                'event_type' => 'entry',
                'result' => $approved ? 'approved' : 'denied',
                'reason' => $approved ? 'Valid visitor pass.' : $reason,
                'scanned_at' => now(),
                'source' => 'kiosk',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'decision' => $approved ? 'APPROVED' : 'DENIED',
                'allowed' => $approved,
                'reason' => $approved
                    ? 'Valid visitor pass.'
                    : $reason,
            ], 200);
        });
    }
}

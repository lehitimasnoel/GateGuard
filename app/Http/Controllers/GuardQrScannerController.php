<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\VisitorPass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuardQrScannerController extends Controller
{
    public function index()
    {
        return view('guard.qr-scanner');
    }

    public function validate(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'max:255'],
        ]);

        $token = $validated['token'];
        $guardId = auth()->id();

        return DB::transaction(function () use ($request, $token, $guardId) {

            $pass = VisitorPass::with('visitor')
                ->where('token_hash', hash('sha256', $token))
                ->lockForUpdate()
                ->first();

            $visitor = $pass?->visitor;
            $reason = null;

            if (!$pass) {
                $reason = 'Unknown QR code.';
            } elseif ($pass->status !== 'active') {
                $reason = 'Visitor pass is not active.';
            } elseif (!$pass->valid_from || $pass->valid_from->isFuture()) {
                $reason = 'Visitor pass is not yet valid.';
            } elseif (!$pass->expires_at || $pass->expires_at->isPast()) {
                $reason = 'Visitor pass has expired.';
            } elseif (!$visitor || $visitor->status !== 'approved') {
                $reason = 'Visitor is not approved.';
            }

            $approved = $reason === null;

            AccessLog::create([
                'visitor_id' => $visitor?->id,
                'visitor_pass_id' => $pass?->id,
                'kiosk_device_id' => null,
                'processed_by' => $guardId,
                'event_type' => 'entry',
                'result' => $approved ? 'approved' : 'denied',
                'reason' => $approved ? 'Valid visitor pass.' : $reason,
                'scanned_at' => now(),
                'source' => 'guard',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'decision' => $approved ? 'APPROVED' : 'DENIED',
                'allowed' => $approved,
                'reason' => $approved ? 'Valid visitor pass.' : $reason,
                'visitor' => $visitor ? [
                    'name' => $visitor->full_name,
                    'reference_code' => $visitor->reference_code,
                    'purpose' => $visitor->purpose,
                    'visit_date' => $visitor->visit_date?->format('Y-m-d'),
                ] : null,
            ]);
        });
    }
}

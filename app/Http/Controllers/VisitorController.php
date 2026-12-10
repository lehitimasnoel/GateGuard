<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class VisitorController extends Controller
{
    public function create()
    {
        return view('visitors.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'organization' => ['nullable', 'string', 'max:255'],
            'purpose' => ['required', 'string', 'max:255'],
            'person_to_visit' => ['nullable', 'string', 'max:255'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'privacy_consent' => ['accepted'],
        ]);

        [$visitor, $plainToken] = DB::transaction(function () use ($validated, $request) {

            // Generate a unique visitor reference code.
            do {
                $referenceCode = 'GG-' . strtoupper(Str::random(10));
            } while (
                Visitor::where('reference_code', $referenceCode)->exists()
            );

            // Create visitor record.
            $visitor = new Visitor();

            $visitor->reference_code = $referenceCode;
            $visitor->full_name = $validated['full_name'];
            $visitor->email = $validated['email'] ?? null;
            $visitor->phone = $validated['phone'] ?? null;
            $visitor->organization = $validated['organization'] ?? null;
            $visitor->purpose = $validated['purpose'];
            $visitor->person_to_visit = $validated['person_to_visit'] ?? null;
            $visitor->visit_date = $validated['visit_date'];
            $visitor->status = 'pending';

            $visitor->save();

            // Save privacy consent.
            DB::table('privacy_consents')->insert([
                'visitor_id' => $visitor->id,
                'policy_version' => '1.0',
                'consented_at' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => substr(
                    (string) $request->userAgent(),
                    0,
                    5000
                ),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Generate a private random QR token.
          $plainToken = bin2hex(random_bytes(32));


            // Store only the SHA-256 hash, never the original token.
            DB::table('visitor_passes')->insert([
                'visitor_id' => $visitor->id,
                'token_hash' => hash('sha256', $plainToken),
                'valid_from' => Carbon::parse($validated['visit_date'])->startOfDay(),
                'expires_at' => Carbon::parse($validated['visit_date'])->endOfDay(),
                'status' => 'pending',
                'issued_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return [$visitor, $plainToken];
        });

       return redirect()
        ->route('visitors.success', $visitor->reference_code)
        ->with('qrToken', $plainToken);
    }

    
public function success(string $referenceCode)
{
    $visitor = Visitor::where(
        'reference_code',
        $referenceCode
    )->firstOrFail();

    $qrToken = session('qrToken');

    return view('visitors.success', compact(
        'visitor',
        'qrToken'
    ));
}

}

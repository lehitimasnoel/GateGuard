<?php

namespace App\Http\Controllers;

use App\Models\GateOverride;
use App\Models\Visitor;
use Illuminate\Http\Request;

class GuardGateOverrideController extends Controller
{
    public function index(Request $request)
    {
        $overrides = GateOverride::with([
            'visitor',
            'approver',
        ])
            ->where('requested_by', $request->user()->id)
            ->latest('requested_at')
            ->paginate(10);

        return view('guard.gate-overrides.index', compact('overrides'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'visitor_id' => ['nullable', 'exists:visitors,id'],
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        GateOverride::create([
            'visitor_id' => $validated['visitor_id'] ?? null,
            'requested_by' => $request->user()->id,
            'reason' => $validated['reason'],
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        return redirect()
            ->route('guard.gate-overrides.index')
            ->with('success', 'Gate override request submitted successfully.');
    }
}

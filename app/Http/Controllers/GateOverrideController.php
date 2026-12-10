<?php

namespace App\Http\Controllers;

use App\Models\GateOverride;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GateOverrideController extends Controller
{
    public function index(Request $request)
    {
        $query = GateOverride::with([
            'visitor',
            'requester',
            'approver',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "%{$search}%")
                    ->orWhereHas('visitor', function ($visitorQuery) use ($search) {
                        $visitorQuery->where('full_name', 'like', "%{$search}%")
                            ->orWhere('reference_code', 'like', "%{$search}%");
                    })
                    ->orWhereHas('requester', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $overrides = $query->latest('requested_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.gate-overrides.index', compact('overrides'));
    }

    public function review(Request $request, $id)
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'review_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $override = DB::transaction(function () use ($id, $validated, $request) {
            $override = GateOverride::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($override->status !== 'pending') {
                return false;
            }

            $override->update([
                'status' => $validated['decision'],
                'approved_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_notes' => $validated['review_notes'] ?? null,
            ]);

            return true;
        });

        if (!$override) {
            return redirect()
                ->route('admin.gate-overrides.index')
                ->with('error', 'This request has already been reviewed.');
        }

        return redirect()
            ->route('admin.gate-overrides.index')
            ->with('success', 'Gate override request reviewed successfully.');
    }
}

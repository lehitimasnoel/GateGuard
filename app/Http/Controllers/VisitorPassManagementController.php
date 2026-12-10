<?php

namespace App\Http\Controllers;

use App\Models\VisitorPass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitorPassManagementController extends Controller
{
    public function index(Request $request)
    {
        $passes = VisitorPass::with('visitor')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->whereHas('visitor', function ($visitorQuery) use ($search) {
                    $visitorQuery->where('full_name', 'like', "%{$search}%")
                        ->orWhere('reference_code', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.visitor-passes.management', compact('passes'));
    }

    public function revoke($id)
    {
        $revoked = DB::transaction(function () use ($id) {
            $pass = VisitorPass::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pass->status !== 'active') {
                return false;
            }

            $pass->update([
                'status' => 'revoked',
                'revoked_at' => now(),
            ]);

            return true;
        });

        if (!$revoked) {
            return back()->with('error', 'Only active visitor passes can be revoked.');
        }

        return back()->with('success', 'Visitor pass successfully revoked.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitorPassApprovalController extends Controller
{
    // Display pending visitor registrations.
    public function index()
    {
        $pendingPasses = DB::table('visitor_passes')
            ->join('visitors', 'visitor_passes.visitor_id', '=', 'visitors.id')
            ->select(
                'visitor_passes.id as pass_id',
                'visitor_passes.status as pass_status',
                'visitor_passes.valid_from',
                'visitor_passes.expires_at',
                'visitor_passes.issued_at',
                'visitors.id as visitor_id',
                'visitors.reference_code',
                'visitors.full_name',
                'visitors.email',
                'visitors.phone',
                'visitors.organization',
                'visitors.purpose',
                'visitors.person_to_visit',
                'visitors.visit_date',
                'visitors.status as visitor_status'
            )
            ->where('visitor_passes.status', 'pending')
            ->orderByDesc('visitor_passes.created_at')
            ->get();

        return view('admin.visitor-passes.index', compact('pendingPasses'));
    }

    // Approve a pending visitor pass.
    public function approve($id)
    {
        DB::transaction(function () use ($id) {

            $pass = DB::table('visitor_passes')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$pass, 404);

            if ($pass->status !== 'pending') {
                abort(403, 'This visitor pass is no longer pending.');
            }

            DB::table('visitor_passes')
                ->where('id', $id)
                ->update([
                    'status' => 'active',
                    'updated_at' => now(),
                ]);

            DB::table('visitors')
                ->where('id', $pass->visitor_id)
                ->update([
                    'status' => 'approved',
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('admin.visitor-passes.index')
            ->with('success', 'Visitor pass approved successfully.');
    }

    // Reject a pending visitor pass.
    public function reject($id)
    {
        DB::transaction(function () use ($id) {

            $pass = DB::table('visitor_passes')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$pass, 404);

            if ($pass->status !== 'pending') {
                abort(403, 'This visitor pass is no longer pending.');
            }

            DB::table('visitor_passes')
                ->where('id', $id)
                ->update([
                    'status' => 'rejected',
                    'updated_at' => now(),
                ]);

            DB::table('visitors')
                ->where('id', $pass->visitor_id)
                ->update([
                    'status' => 'rejected',
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('admin.visitor-passes.index')
            ->with('success', 'Visitor pass rejected successfully.');
    }
}

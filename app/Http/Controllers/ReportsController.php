<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use App\Models\AccessLog;
use App\Models\GateOverride;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $validated['from'] ?? now()->startOfMonth()->toDateString();
        $to = $validated['to'] ?? now()->toDateString();

        // Visitor statistics
        $visitorQuery = Visitor::whereBetween('visit_date', [$from, $to]);

        $totalVisitors = (clone $visitorQuery)->count();

        $approvedVisitors = (clone $visitorQuery)
            ->where('status', 'approved')->count();

        $pendingVisitors = (clone $visitorQuery)
            ->where('status', 'pending')->count();

        $rejectedVisitors = (clone $visitorQuery)
            ->where('status', 'rejected')->count();

        // QR scan statistics
        $scanQuery = AccessLog::whereBetween(
            'scanned_at',
            [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]
        );

        $totalScans = (clone $scanQuery)->count();

        $approvedScans = (clone $scanQuery)
            ->where('result', 'approved')->count();

        $deniedScans = (clone $scanQuery)
            ->where('result', 'denied')->count();

        // Gate override statistics
        $overrideQuery = GateOverride::whereBetween(
            'requested_at',
            [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ]
        );

        $totalOverrides = (clone $overrideQuery)->count();

        $pendingOverrides = (clone $overrideQuery)
            ->where('status', 'pending')->count();

        $approvedOverrides = (clone $overrideQuery)
            ->where('status', 'approved')->count();

        $rejectedOverrides = (clone $overrideQuery)
            ->where('status', 'rejected')->count();

        // Daily visitor activity
        $dailyVisitors = Visitor::select(
                DB::raw('DATE(visit_date) as report_date'),
                DB::raw('COUNT(*) as total')
            )
            ->whereBetween('visit_date', [$from, $to])
            ->groupBy(DB::raw('DATE(visit_date)'))
            ->orderBy('report_date')
            ->get();

        return view('admin.reports.index', compact(
            'from',
            'to',
            'totalVisitors',
            'approvedVisitors',
            'pendingVisitors',
            'rejectedVisitors',
            'totalScans',
            'approvedScans',
            'deniedScans',
            'totalOverrides',
            'pendingOverrides',
            'approvedOverrides',
            'rejectedOverrides',
            'dailyVisitors'
        ));
    }
}

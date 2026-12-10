<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use Illuminate\Http\Request;

class GuardVisitorActivityController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->toDateString();

        $query = AccessLog::with([
            'visitor',
            'kioskDevice',
            'processedBy',
        ])->whereDate('scanned_at', $today);

        $totalScans = (clone $query)->count();

        $approvedScans = (clone $query)
            ->where('result', 'approved')
            ->count();

        $deniedScans = (clone $query)
            ->where('result', 'denied')
            ->count();

        $activities = $query
            ->latest('scanned_at')
            ->paginate(15)
            ->withQueryString();

        return view('guard.visitor-activity', compact(
            'today',
            'totalScans',
            'approvedScans',
            'deniedScans',
            'activities'
        ));
    }
}

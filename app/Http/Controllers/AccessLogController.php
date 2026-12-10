<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use Illuminate\Http\Request;

class AccessLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AccessLog::with([
            'visitor',
            'kioskDevice',
            'processedBy',
        ]);

        // Search visitor name or reference code
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('visitor', function ($visitorQuery) use ($search) {
                $visitorQuery->where('full_name', 'like', "%{$search}%")
                    ->orWhere('reference_code', 'like', "%{$search}%");
            });
        }

        // Filter by approval result
        if ($request->filled('result')) {
            $query->where('result', $request->result);
        }

        // Filter by event type
        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('scanned_at', $request->date);
        }

        $accessLogs = $query
            ->latest('scanned_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.access-logs.index', compact('accessLogs'));
    }
}

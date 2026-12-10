<?php

namespace App\Http\Controllers;

use App\Models\DeviceEvent;
use Illuminate\Http\Request;

class DeviceEventController extends Controller
{
    public function index(Request $request)
    {
        $query = DeviceEvent::with([
            'kioskDevice',
            'acknowledgedBy',
        ]);

        // Search device name, device code, or event message
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('event_type', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhereHas('kioskDevice', function ($deviceQuery) use ($search) {
                        $deviceQuery->where('device_name', 'like', "%{$search}%")
                            ->orWhere('device_code', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by severity
        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        // Filter by acknowledgment status
        if ($request->filled('acknowledgment')) {
            if ($request->acknowledgment === 'acknowledged') {
                $query->whereNotNull('acknowledged_at');
            } elseif ($request->acknowledgment === 'pending') {
                $query->whereNull('acknowledged_at');
            }
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('occurred_at', $request->date);
        }

        $events = $query
            ->latest('occurred_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.device-events.index', compact('events'));
    }

    public function acknowledge(Request $request, $id)
    {
        $event = DeviceEvent::findOrFail($id);

        if ($event->acknowledged_at !== null) {
            return redirect()
                ->route('admin.device-events.index')
                ->with('success', 'This event has already been acknowledged.');
        }

        $event->update([
            'acknowledged_by' => $request->user()->id,
            'acknowledged_at' => now(),
        ]);

        return redirect()
            ->route('admin.device-events.index')
            ->with('success', 'Device event acknowledged successfully.');
    }
}

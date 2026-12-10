<?php

namespace App\Http\Controllers;

use App\Models\KioskDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KioskDeviceController extends Controller
{
    public function index(Request $request)
    {
        $query = KioskDevice::query();

        // Search device code, name, or location
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('device_code', 'like', "%{$search}%")
                    ->orWhere('device_name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filter by device status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $devices = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.kiosk-devices.index', compact('devices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_code' => ['required', 'string', 'max:50', 'unique:kiosk_devices,device_code'],
            'device_name' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:150'],
            'firmware_version' => ['nullable', 'string', 'max:50'],
        ]);

        // Generate a private device credential.
        $deviceSecret = bin2hex(random_bytes(32));

        KioskDevice::create([
            'device_code' => $validated['device_code'],
            'device_name' => $validated['device_name'],
            'location' => $validated['location'],
            'credential_hash' => hash('sha256', $deviceSecret),
            'status' => 'active',
            'firmware_version' => $validated['firmware_version'] ?? null,
        ]);

        // Show the raw secret only once to the administrator.
        return redirect()
            ->route('admin.kiosk-devices.index')
            ->with('device_secret', $deviceSecret)
            ->with('success', 'Kiosk device registered successfully. Save its secret now.');
    }

    public function update(Request $request, $id)
    {
        $device = KioskDevice::findOrFail($id);

        $validated = $request->validate([
            'device_name' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:150'],
            'firmware_version' => ['nullable', 'string', 'max:50'],
        ]);

        $device->update($validated);

        return redirect()
            ->route('admin.kiosk-devices.index')
            ->with('success', 'Kiosk device information updated successfully.');
    }

    public function toggleStatus($id)
    {
        $device = KioskDevice::findOrFail($id);

        $device->update([
            'status' => $device->status === 'active' ? 'inactive' : 'active',
        ]);

        return redirect()
            ->route('admin.kiosk-devices.index')
            ->with('success', 'Kiosk device status updated successfully.');
    }

    public function rotateSecret($id)
    {
        $device = KioskDevice::findOrFail($id);

        $newSecret = bin2hex(random_bytes(32));

        $device->update([
            'credential_hash' => hash('sha256', $newSecret),
        ]);

        return redirect()
            ->route('admin.kiosk-devices.index')
            ->with('device_secret', $newSecret)
            ->with('success', 'Device secret rotated. Save the new secret and update the kiosk configuration.');
    }
}

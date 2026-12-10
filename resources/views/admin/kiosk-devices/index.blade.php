
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GateGuard | Kiosk Devices</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #1e40af;
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        header h2 { margin: 0; }

        .back {
            color: white;
            text-decoration: none;
            background: #1d4ed8;
            padding: 10px 16px;
            border-radius: 6px;
        }

        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .panel {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
            margin-bottom: 22px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
        }

        input, select, button {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            background: #1d4ed8;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover { background: #1e40af; }

        .secondary {
            background: #475569;
        }

        .secondary:hover { background: #334155; }

        .danger {
            background: #dc2626;
        }

        .danger:hover { background: #b91c1c; }

        .success-message {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .secret-box {
            background: #fff7ed;
            border: 1px solid #fdba74;
            padding: 15px;
            border-radius: 6px;
            margin-top: 15px;
            overflow-wrap: anywhere;
        }

        .secret-box code {
            display: block;
            margin: 10px 0;
            font-size: 13px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
        }

        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 13px;
            vertical-align: top;
        }

        th {
            background: #f8fafc;
            color: #475569;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .active {
            background: #dcfce7;
            color: #166534;
        }

        .inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 150px;
        }

        .actions form { margin: 0; }

        .edit-form {
            display: grid;
            gap: 8px;
            min-width: 190px;
        }

        .device-info {
            line-height: 1.7;
        }

        .pagination { margin-top: 20px; }
        .pagination svg { width: 16px; height: 16px; }

        @media (max-width: 600px) {
            header { padding: 18px; }
            .container { padding: 0 12px; }
            .panel { padding: 15px; }
        }
    </style>
</head>

<body>

<header>
    <h2>GateGuard | Kiosk Device Management</h2>
    <a href="{{ route('dashboard') }}" class="back">Back to Dashboard</a>
</header>

<div class="container">

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if (session('device_secret'))
        <div class="secret-box">
            <strong>Important: Save this device secret now.</strong>
            <p>It will not be displayed again after you leave this page.</p>

            <code id="device-secret">{{ session('device_secret') }}</code>

            <button type="button" onclick="copyDeviceSecret()">
                Copy Device Secret
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="panel">
            <strong>Please correct the following errors:</strong>
            @foreach ($errors->all() as $error)
                <p class="error">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="panel">
        <h3>Register New Kiosk Device</h3>

        <form method="POST" action="{{ route('admin.kiosk-devices.store') }}">
            @csrf

            <div class="grid">
                <div>
                    <input type="text" name="device_code"
                        placeholder="Device Code (e.g. GG-ESP32-001)"
                        value="{{ old('device_code') }}" required>
                </div>

                <div>
                    <input type="text" name="device_name"
                        placeholder="Device Name"
                        value="{{ old('device_name') }}" required>
                </div>

                <div>
                    <input type="text" name="location"
                        placeholder="Location"
                        value="{{ old('location') }}" required>
                </div>

                <div>
                    <input type="text" name="firmware_version"
                        placeholder="Firmware Version (optional)"
                        value="{{ old('firmware_version') }}">
                </div>

                <div>
                    <button type="submit">Register Kiosk Device</button>
                </div>
            </div>
        </form>
    </div>

    <div class="panel">
        <h3>Search and Filter Devices</h3>

        <form method="GET" action="{{ route('admin.kiosk-devices.index') }}">
            <div class="grid">
                <input type="text" name="search"
                    placeholder="Search code, name, or location"
                    value="{{ request('search') }}">

                <select name="status">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>

                <button type="submit">Apply Filters</button>

                <a href="{{ route('admin.kiosk-devices.index') }}"
                    class="back secondary" style="text-align:center;">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="panel">
        <h3>Registered Kiosk Devices</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Device Code</th>
                        <th>Device Information</th>
                        <th>Status</th>
                        <th>Last Connection</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($devices as $device)
                        <tr>
                            <td>{{ $device->device_code }}</td>

                            <td class="device-info">
                                <strong>{{ $device->device_name }}</strong><br>
                                Location: {{ $device->location }}<br>
                                Firmware: {{ $device->firmware_version ?? 'Not specified' }}
                            </td>

                            <td>
                                <span class="badge {{ $device->status === 'active' ? 'active' : 'inactive' }}">
                                    {{ $device->status }}
                                </span>
                            </td>

                            <td>
                                {{ $device->last_seen_at?->format('M d, Y h:i A') ?? 'Never connected' }}
                            </td>

                            <td>
                                <div class="actions">

                                    <form method="POST"
                                        action="{{ route('admin.kiosk-devices.update', $device->id) }}"
                                        class="edit-form">
                                        @csrf
                                        @method('PUT')

                                        <input type="text" name="device_name"
                                            value="{{ $device->device_name }}" required>

                                        <input type="text" name="location"
                                            value="{{ $device->location }}" required>

                                        <input type="text" name="firmware_version"
                                            value="{{ $device->firmware_version }}"
                                            placeholder="Firmware version">

                                        <button type="submit" class="secondary">
                                            Update Information
                                        </button>
                                    </form>

                                    <form method="POST"
                                        action="{{ route('admin.kiosk-devices.toggle-status', $device->id) }}"
                                        onsubmit="return confirm('Change this device status?')">
                                        @csrf

                                        <button type="submit" class="secondary">
                                            {{ $device->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    <form method="POST"
                                        action="{{ route('admin.kiosk-devices.rotate-secret', $device->id) }}"
                                        onsubmit="return confirm('Rotate this device secret? The old secret will stop working.')">
                                        @csrf

                                        <button type="submit" class="danger">
                                            Rotate Device Secret
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:30px;">
                                No kiosk devices registered.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $devices->links() }}
        </div>
    </div>

</div>

<script>
    function copyDeviceSecret() {
        const secret = document.getElementById('device-secret').innerText;

        navigator.clipboard.writeText(secret).then(function () {
            alert('Device secret copied. Store it securely.');
        }).catch(function () {
            alert('Copy failed. Select and copy the secret manually.');
        });
    }
</script>

</body>
</html>

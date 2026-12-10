
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Kiosk Device Management</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 1400px;
            margin: auto;
        }

        .header {
            background: #12305a;
            color: white;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 26px;
        }

        .header p {
            margin: 0;
            color: #dbeafe;
        }

        .back {
            display: inline-block;
            padding: 11px 18px;
            background: #167a70;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .back:hover {
            background: #11645c;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 4px 15px #0000000d;
        }

        .panel h2 {
            color: #12305a;
            margin-top: 0;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-top: 20px;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 11px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            background: #167a70;
            color: white;
        }

        button:hover {
            background: #11645c;
        }

        .secondary {
            background: #475569;
        }

        .secondary:hover {
            background: #334155;
        }

        .danger {
            background: #dc2626;
        }

        .danger:hover {
            background: #b91c1c;
        }

        .reset {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 11px 14px;
            background: #e2e8f0;
            color: #1e293b;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .reset:hover {
            background: #cbd5e1;
        }

        .success-message {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #bbf7d0;
        }

        .error {
            color: #b91c1c;
            font-size: 13px;
            margin: 8px 0;
        }

        .secret-box {
            background: #fff7ed;
            border: 1px solid #fdba74;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            overflow-wrap: anywhere;
        }

        .secret-box h3 {
            color: #9a3412;
            margin-top: 0;
        }

        .secret-box code {
            display: block;
            margin: 12px 0;
            padding: 12px;
            background: white;
            border: 1px solid #fed7aa;
            border-radius: 6px;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .secret-box button {
            max-width: 220px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 13px;
            vertical-align: top;
        }

        th {
            background: #f8fafc;
            color: #334155;
            font-size: 12px;
            text-transform: uppercase;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .badge.active {
            background: #dcfce7;
            color: #166534;
        }

        .badge.inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 180px;
        }

        .actions form {
            margin: 0;
        }

        .edit-form {
            display: grid;
            gap: 8px;
            min-width: 190px;
        }

        .device-info {
            line-height: 1.8;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        .pagination {
            margin-top: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 13px;
        }

        .pagination-info {
            color: #64748b;
        }

        .pagination-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .pagination-links a,
        .pagination-links span {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
        }

        .pagination-links a {
            background: #f1f5f9;
            color: #12305a;
        }

        .pagination-links a:hover {
            background: #e2e8f0;
        }

        .pagination-links .active {
            background: #12305a;
            color: white;
            font-weight: bold;
        }

        .pagination-links .disabled {
            background: #f1f5f9;
            color: #94a3b8;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .header {
                padding: 20px;
            }

            .header h1 {
                font-size: 22px;
            }

            .panel {
                padding: 15px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .pagination {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Kiosk Device Management</h1>
            <p>Register, monitor, and manage GateGuard kiosk devices.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="back">
            Back to Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if (session('device_secret'))
        <div class="secret-box">
            <h3>Important: Save This Device Secret</h3>

            <p>
                This secret will not be displayed again after you leave this page.
                Store it securely and do not share it publicly.
            </p>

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
        <h2>Register New Kiosk Device</h2>

        <form method="POST" action="{{ route('admin.kiosk-devices.store') }}">
            @csrf

            <div class="grid">

                <input
                    type="text"
                    name="device_code"
                    placeholder="Device Code (e.g. GG-ESP32-001)"
                    value="{{ old('device_code') }}"
                    required
                >

                <input
                    type="text"
                    name="device_name"
                    placeholder="Device Name"
                    value="{{ old('device_name') }}"
                    required
                >

                <input
                    type="text"
                    name="location"
                    placeholder="Location"
                    value="{{ old('location') }}"
                    required
                >

                <input
                    type="text"
                    name="firmware_version"
                    placeholder="Firmware Version (optional)"
                    value="{{ old('firmware_version') }}"
                >

                <button type="submit">
                    Register Kiosk Device
                </button>

            </div>
        </form>
    </div>

    <div class="panel">
        <h2>Search and Filter Devices</h2>

        <form method="GET" action="{{ route('admin.kiosk-devices.index') }}">

            <div class="grid">

                <input
                    type="text"
                    name="search"
                    placeholder="Search code, name, or location"
                    value="{{ request('search') }}"
                >

                <select name="status">
                    <option value="">All Statuses</option>

                    <option value="active"
                        {{ request('status') === 'active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="inactive"
                        {{ request('status') === 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>

                <button type="submit">
                    Apply Filters
                </button>

                <a href="{{ route('admin.kiosk-devices.index') }}" class="reset">
                    Reset
                </a>

            </div>
        </form>
    </div>

    <div class="panel">
        <h2>Registered Kiosk Devices</h2>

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

                            <td>
                                <strong>{{ $device->device_code }}</strong>
                            </td>

                            <td class="device-info">
                                <strong>{{ $device->device_name }}</strong>
                                <br>
                                Location: {{ $device->location }}
                                <br>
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

                                    <form
                                        method="POST"
                                        action="{{ route('admin.kiosk-devices.update', $device->id) }}"
                                        class="edit-form"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <input
                                            type="text"
                                            name="device_name"
                                            value="{{ $device->device_name }}"
                                            placeholder="Device Name"
                                            required
                                        >

                                        <input
                                            type="text"
                                            name="location"
                                            value="{{ $device->location }}"
                                            placeholder="Location"
                                            required
                                        >

                                        <input
                                            type="text"
                                            name="firmware_version"
                                            value="{{ $device->firmware_version }}"
                                            placeholder="Firmware Version"
                                        >

                                        <button type="submit" class="secondary">
                                            Update Information
                                        </button>
                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.kiosk-devices.toggle-status', $device->id) }}"
                                        onsubmit="return confirm('Change this device status?')"
                                    >
                                        @csrf

                                        <button type="submit" class="secondary">
                                            {{ $device->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.kiosk-devices.rotate-secret', $device->id) }}"
                                        onsubmit="return confirm('Rotate this device secret? The old secret will stop working.')"
                                    >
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
                            <td colspan="5" class="empty">
                                No kiosk devices registered.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="pagination">

            <div class="pagination-info">
                Showing
                {{ $devices->firstItem() ?? 0 }}
                to
                {{ $devices->lastItem() ?? 0 }}
                of
                {{ $devices->total() }} records
            </div>

            @if ($devices->hasPages())

                <div class="pagination-links">

                    @if ($devices->onFirstPage())
                        <span class="disabled">Previous</span>
                    @else
                        <a href="{{ $devices->previousPageUrl() }}">Previous</a>
                    @endif

                    @foreach ($devices->getUrlRange(1, $devices->lastPage()) as $page => $url)

                        @if ($page == $devices->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif

                    @endforeach

                    @if ($devices->hasMorePages())
                        <a href="{{ $devices->nextPageUrl() }}">Next</a>
                    @else
                        <span class="disabled">Next</span>
                    @endif

                </div>

            @endif

        </div>

    </div>

</div>

<script>
    function copyDeviceSecret() {
        const secretElement = document.getElementById('device-secret');

        if (!secretElement) {
            return;
        }

        const secret = secretElement.innerText;

        navigator.clipboard.writeText(secret).then(function () {
            alert('Device secret copied. Store it securely.');
        }).catch(function () {
            alert('Copy failed. Select and copy the secret manually.');
        });
    }
</script>

</body>
</html>

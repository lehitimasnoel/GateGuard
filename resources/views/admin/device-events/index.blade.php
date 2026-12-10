
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GateGuard | Device Events</title>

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

        .filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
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

        .success-message {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .reset {
            display: inline-block;
            padding: 11px;
            text-align: center;
            text-decoration: none;
            background: #e2e8f0;
            color: #1e293b;
            border-radius: 6px;
        }

        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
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

        .low {
            background: #dcfce7;
            color: #166534;
        }

        .medium {
            background: #fef3c7;
            color: #92400e;
        }

        .high {
            background: #ffedd5;
            color: #9a3412;
        }

        .critical {
            background: #fee2e2;
            color: #991b1b;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .acknowledged {
            background: #dcfce7;
            color: #166534;
        }

        .acknowledge-button {
            background: #15803d;
            padding: 8px 12px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        .pagination { margin-top: 20px; }
        .pagination svg { width: 16px; height: 16px; }

        pre {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            max-width: 250px;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        @media (max-width: 600px) {
            header { padding: 18px; }
            .container { padding: 0 12px; }
            .panel { padding: 15px; }
        }
    </style>
</head>

<body>

<header>
    <h2>GateGuard | Device Events Monitoring</h2>
    <a href="{{ route('dashboard') }}" class="back">Back to Dashboard</a>
</header>

<div class="container">

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="panel">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="panel">
        <h3>Search and Filter Events</h3>

        <form method="GET" action="{{ route('admin.device-events.index') }}">
            <div class="filters">

                <input
                    type="text"
                    name="search"
                    placeholder="Search event or device"
                    value="{{ request('search') }}"
                >

                <select name="severity">
                    <option value="">All Severity Levels</option>
                    @foreach (['low', 'medium', 'high', 'critical'] as $level)
                        <option value="{{ $level }}"
                            {{ request('severity') === $level ? 'selected' : '' }}>
                            {{ ucfirst($level) }}
                        </option>
                    @endforeach
                </select>

                <select name="acknowledgment">
                    <option value="">All Acknowledgment Statuses</option>
                    <option value="pending"
                        {{ request('acknowledgment') === 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>
                    <option value="acknowledged"
                        {{ request('acknowledgment') === 'acknowledged' ? 'selected' : '' }}>
                        Acknowledged
                    </option>
                </select>

                <input
                    type="date"
                    name="date"
                    value="{{ request('date') }}"
                >

                <button type="submit">Apply Filters</button>

                <a href="{{ route('admin.device-events.index') }}" class="reset">
                    Reset Filters
                </a>

            </div>
        </form>
    </div>

    <div class="panel">
        <h3>Device Event History</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Device</th>
                        <th>Event Type</th>
                        <th>Severity</th>
                        <th>Message</th>
                        <th>Details</th>
                        <th>Date & Time</th>
                        <th>Acknowledgment</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td>
                                {{ $event->kioskDevice?->device_name ?? 'Unknown Device' }}
                            </td>

                            <td>{{ $event->event_type }}</td>

                            <td>
                                <span class="badge {{ strtolower($event->severity) }}">
                                    {{ ucfirst($event->severity) }}
                                </span>
                            </td>

                            <td>{{ $event->message }}</td>

                            <td>
                                @if ($event->details)
                                    <pre>{{ json_encode($event->details, JSON_PRETTY_PRINT) }}</pre>
                                @else
                                    N/A
                                @endif
                            </td>

                            <td>
                                {{ $event->occurred_at?->format('M d, Y h:i A') ?? 'N/A' }}
                            </td>

                            <td>
                                @if ($event->acknowledged_at)
                                    <span class="badge acknowledged">Acknowledged</span>
                                    <br><br>
                                    {{ $event->acknowledgedBy?->name ?? 'Administrator' }}
                                    <br>
                                    {{ $event->acknowledged_at->format('M d, Y h:i A') }}
                                @else
                                    <span class="badge pending">Pending</span>
                                @endif
                            </td>

                            <td>
                                @if (!$event->acknowledged_at)
                                    <form method="POST"
                                        action="{{ route('admin.device-events.acknowledge', $event->id) }}"
                                        onsubmit="return confirm('Acknowledge this device event?')">
                                        @csrf

                                        <button type="submit" class="acknowledge-button">
                                            Acknowledge
                                        </button>
                                    </form>
                                @else
                                    Completed
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                No device events found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $events->links() }}
        </div>
    </div>

</div>

</body>
</html>

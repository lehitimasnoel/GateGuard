
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Device Events Monitoring</title>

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

        .filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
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

        .reset {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 11px 14px;
            text-decoration: none;
            background: #e2e8f0;
            color: #1e293b;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
        }

        .reset:hover {
            background: #cbd5e1;
        }

        .success-message {
            background: #dcfce7;
            color: #166534;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #bbf7d0;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #fecaca;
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
            background: #167a70;
        }

        .acknowledge-button:hover {
            background: #11645c;
        }

        .completed {
            color: #166534;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        pre {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            max-width: 250px;
            margin: 0;
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #475569;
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

            .filters {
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
            <h1>Device Events Monitoring</h1>
            <p>Monitor kiosk device events, errors, and acknowledgment records.</p>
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

    @if ($errors->any())
        <div class="error">
            <strong>Please correct the following:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="panel">
        <h2>Search and Filter Events</h2>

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

                <button type="submit">
                    Apply Filters
                </button>

                <a href="{{ route('admin.device-events.index') }}" class="reset">
                    Reset Filters
                </a>

            </div>
        </form>
    </div>

    <div class="panel">
        <h2>Device Event History</h2>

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

                            <td>
                                {{ $event->event_type }}
                            </td>

                            <td>
                                <span class="badge {{ strtolower($event->severity) }}">
                                    {{ ucfirst($event->severity) }}
                                </span>
                            </td>

                            <td>
                                {{ $event->message }}
                            </td>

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

                                    <span class="badge acknowledged">
                                        Acknowledged
                                    </span>

                                    <br><br>

                                    {{ $event->acknowledgedBy?->name ?? 'Administrator' }}

                                    <br>

                                    {{ $event->acknowledged_at->format('M d, Y h:i A') }}

                                @else

                                    <span class="badge pending">
                                        Pending
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if (!$event->acknowledged_at)

                                    <form
                                        method="POST"
                                        action="{{ route('admin.device-events.acknowledge', $event->id) }}"
                                        onsubmit="return confirm('Acknowledge this device event?')"
                                    >
                                        @csrf

                                        <button type="submit" class="acknowledge-button">
                                            Acknowledge
                                        </button>
                                    </form>

                                @else

                                    <span class="completed">
                                        Completed
                                    </span>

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

            <div class="pagination-info">
                Showing
                {{ $events->firstItem() ?? 0 }}
                to
                {{ $events->lastItem() ?? 0 }}
                of
                {{ $events->total() }} records
            </div>

            @if ($events->hasPages())

                <div class="pagination-links">

                    @if ($events->onFirstPage())
                        <span class="disabled">Previous</span>
                    @else
                        <a href="{{ $events->previousPageUrl() }}">Previous</a>
                    @endif

                    @foreach ($events->getUrlRange(1, $events->lastPage()) as $page => $url)

                        @if ($page == $events->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif

                    @endforeach

                    @if ($events->hasMorePages())
                        <a href="{{ $events->nextPageUrl() }}">Next</a>
                    @else
                        <span class="disabled">Next</span>
                    @endif

                </div>

            @endif

        </div>

    </div>

</div>

</body>
</html>

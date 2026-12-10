
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GateGuard | Access Logs</title>

    <style>
        * {
            box-sizing: border-box;
        }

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

        header h2 {
            margin: 0;
        }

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

        button:hover {
            background: #1e40af;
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

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 13px;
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

        .approved {
            background: #dcfce7;
            color: #166534;
        }

        .denied {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pagination svg {
            width: 16px;
            height: 16px;
        }

        .pagination p {
            font-size: 13px;
        }

        @media (max-width: 600px) {
            header {
                padding: 18px;
            }

            .container {
                padding: 0 12px;
            }

            .panel {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>GateGuard | Access Logs</h2>
    <a href="{{ route('dashboard') }}" class="back">Back to Dashboard</a>
</header>

<div class="container">

    <div class="panel">
        <h3>Search and Filter Access Records</h3>

        <form method="GET" action="{{ route('admin.access-logs.index') }}">
            <div class="filters">

                <input
                    type="text"
                    name="search"
                    placeholder="Visitor name or reference code"
                    value="{{ request('search') }}"
                >

                <select name="result">
                    <option value="">All Results</option>
                    <option value="approved" {{ request('result') === 'approved' ? 'selected' : '' }}>
                        Approved
                    </option>
                    <option value="denied" {{ request('result') === 'denied' ? 'selected' : '' }}>
                        Denied
                    </option>
                </select>

                <select name="event_type">
                    <option value="">All Event Types</option>
                    <option value="entry" {{ request('event_type') === 'entry' ? 'selected' : '' }}>
                        Entry
                    </option>
                    <option value="exit" {{ request('event_type') === 'exit' ? 'selected' : '' }}>
                        Exit
                    </option>
                </select>

                <input
                    type="date"
                    name="date"
                    value="{{ request('date') }}"
                >

                <button type="submit">Apply Filters</button>

                <a href="{{ route('admin.access-logs.index') }}" class="reset">
                    Reset Filters
                </a>

            </div>
        </form>
    </div>

    <div class="panel">
        <h3>Access History</h3>

        <p>
            Total records on this page:
            <strong>{{ $accessLogs->count() }}</strong>
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Reference Code</th>
                        <th>Event</th>
                        <th>Result</th>
                        <th>Reason</th>
                        <th>Kiosk Device</th>
                        <th>Processed By</th>
                        <th>Source</th>
                        <th>IP Address</th>
                        <th>Scan Date & Time</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($accessLogs as $log)
                        <tr>
                            <td>
                                {{ $log->visitor?->full_name ?? 'Unknown Visitor' }}
                            </td>

                            <td>
                                {{ $log->visitor?->reference_code ?? 'N/A' }}
                            </td>

                            <td>
                                {{ ucfirst($log->event_type) }}
                            </td>

                            <td>
                                <span class="badge {{ strtolower($log->result) === 'approved' ? 'approved' : 'denied' }}">
                                    {{ ucfirst($log->result) }}
                                </span>
                            </td>

                            <td>{{ $log->reason ?? 'N/A' }}</td>

                            <td>
                                {{ $log->kioskDevice?->device_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $log->processedBy?->name ?? 'Kiosk' }}
                            </td>

                            <td>{{ ucfirst($log->source ?? 'N/A') }}</td>

                            <td>{{ $log->ip_address ?? 'N/A' }}</td>

                            <td>
                                {{ $log->scanned_at?->format('M d, Y h:i A') ?? 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="empty">
                                No access records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $accessLogs->links() }}
        </div>
    </div>

</div>

</body>
</html>

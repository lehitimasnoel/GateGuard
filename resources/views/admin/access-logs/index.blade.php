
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

        .subtitle {
            color: #dbeafe;
            margin: 0;
        }

        .back {
            color: white;
            text-decoration: none;
            background: #167a70;
            padding: 11px 18px;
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
            box-shadow: 0 4px 15px #0000000d;
            margin-bottom: 22px;
        }

        .panel h2 {
            color: #12305a;
            margin-top: 0;
        }

        .description {
            color: #64748b;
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
            font-size: 14px;
            background: white;
        }

        button {
            width: 100%;
            padding: 11px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            background: #167a70;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #11645c;
        }

        .reset {
            display: inline-block;
            width: 100%;
            padding: 11px;
            text-align: center;
            text-decoration: none;
            background: #e2e8f0;
            color: #1e293b;
            border-radius: 6px;
            font-size: 14px;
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
            padding: 35px;
            color: #64748b;
        }

        .record-count {
            color: #64748b;
            margin-bottom: 18px;
        }

        .record-count strong {
            color: #12305a;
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
            .pagination {
                flex-direction: column;
                align-items: flex-start;
            }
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
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Access Logs</h1>
            <p class="subtitle">
                Monitor visitor entry attempts, QR scan results, and access history.
            </p>
        </div>

        <a href="{{ route('dashboard') }}" class="back">
            Back to Dashboard
        </a>
    </div>

    <div class="panel">

        <h2>Search and Filter Access Records</h2>
        <p class="description">
            Find access records using visitor information, result, event type, or date.
        </p>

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

        <h2>Access History</h2>

        <p class="record-count">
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

    <div class="pagination-info">
        Showing
        {{ $accessLogs->firstItem() ?? 0 }}
        to
        {{ $accessLogs->lastItem() ?? 0 }}
        of
        {{ $accessLogs->total() }} records
    </div>

    @if ($accessLogs->hasPages())

        <div class="pagination-links">

            @if ($accessLogs->onFirstPage())
                <span class="disabled">Previous</span>
            @else
                <a href="{{ $accessLogs->previousPageUrl() }}">Previous</a>
            @endif

            @foreach ($accessLogs->getUrlRange(1, $accessLogs->lastPage()) as $page => $url)

                @if ($page == $accessLogs->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif

            @endforeach

            @if ($accessLogs->hasMorePages())
                <a href="{{ $accessLogs->nextPageUrl() }}">Next</a>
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

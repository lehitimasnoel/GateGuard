
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Visitor Activity</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #167a70;
            color: white;
            padding: 22px 30px;
        }

        header h1 { margin: 0 0 6px; }
        header p { margin: 0; opacity: .9; }

        main {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .top-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .back-link {
            background: #167a70;
            color: white;
            padding: 11px 16px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 10px #0000000d;
        }

        .stat-card h3 {
            margin: 0 0 12px;
            color: #64748b;
            font-size: 14px;
        }

        .stat-card strong {
            font-size: 30px;
        }

        .approved-count { color: #15803d; }
        .denied-count { color: #dc2626; }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 3px 10px #0000000d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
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
        }

        .badge-approved {
            color: #166534;
            background: #dcfce7;
        }

        .badge-denied {
            color: #991b1b;
            background: #fee2e2;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 30px;
        }

        
        .pagination {
            margin-top: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .pagination-info {
            color: #64748b;
            font-size: 13px;
        }

        .pagination-buttons {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .page-button,
        .page-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: white;
            color: #334155;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .page-button:hover,
        .page-number:hover {
            background: #ccfbf1;
            color: #115e59;
        }

        .page-number.active {
            background: #167a70;
            border-color: #167a70;
            color: white;
        }

        .page-button.disabled {
            color: #94a3b8;
            background: #f1f5f9;
            cursor: not-allowed;
        }


        @media(max-width: 600px) {
            main { padding: 0 12px; }
            header { padding: 20px; }
        }
    </style>
</head>

<body>

<header>
    <h1>GateGuard Security Guard</h1>
    <p>Today's Visitor Activity</p>
</header>

<main>

    <div class="top-section">
        <div>
            <h2>Visitor Activity</h2>
            <p>Activity date: {{ \Carbon\Carbon::parse($today)->format('F d, Y') }}</p>
        </div>

        <a href="{{ route('guard.dashboard') }}" class="back-link">
            Back to Dashboard
        </a>
    </div>

    <div class="stats">

        <div class="stat-card">
            <h3>Total Scans Today</h3>
            <strong>{{ $totalScans }}</strong>
        </div>

        <div class="stat-card">
            <h3>Approved Scans</h3>
            <strong class="approved-count">{{ $approvedScans }}</strong>
        </div>

        <div class="stat-card">
            <h3>Denied Scans</h3>
            <strong class="denied-count">{{ $deniedScans }}</strong>
        </div>

    </div>

    <div class="table-container">

        <h2>Today's Scan Records</h2>

        <table>
            <thead>
                <tr>
                    <th>Visitor</th>
                    <th>Reference Code</th>
                    <th>Purpose</th>
                    <th>Result</th>
                    <th>Reason</th>
                    <th>Source</th>
                    <th>Scanned At</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($activities as $activity)
                    <tr>
                        <td>
                            {{ $activity->visitor?->full_name ?? 'Unknown Visitor' }}
                        </td>

                        <td>
                            {{ $activity->visitor?->reference_code ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $activity->visitor?->purpose ?? 'N/A' }}
                        </td>

                        <td>
                            <span class="badge {{ $activity->result === 'approved' ? 'badge-approved' : 'badge-denied' }}">
                                {{ strtoupper($activity->result) }}
                            </span>
                        </td>

                        <td>{{ $activity->reason ?? 'N/A' }}</td>

                        <td>{{ ucfirst($activity->source ?? 'N/A') }}</td>

                        <td>
                            {{ $activity->scanned_at?->format('M d, Y h:i A') ?? 'N/A' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            No visitor scan activity recorded today.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        
@if ($activities->hasPages())
    <div class="pagination">

        <div class="pagination-info">
            Showing {{ $activities->firstItem() }} to
            {{ $activities->lastItem() }} of
            {{ $activities->total() }} results
        </div>

        <div class="pagination-buttons">

            {{-- Previous --}}
            @if ($activities->onFirstPage())
                <span class="page-button disabled">← Previous</span>
            @else
                <a href="{{ $activities->previousPageUrl() }}"
                   class="page-button">← Previous</a>
            @endif

            {{-- Page Numbers --}}
            @foreach ($activities->getUrlRange(1, $activities->lastPage()) as $page => $url)
                @if ($page == $activities->currentPage())
                    <span class="page-number active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="page-number">{{ $page }}</a>
                @endif
            @endforeach

            {{-- Next --}}
            @if ($activities->hasMorePages())
                <a href="{{ $activities->nextPageUrl() }}"
                   class="page-button">Next →</a>
            @else
                <span class="page-button disabled">Next →</span>
            @endif

        </div>
    </div>
@endif


    </div>

</main>

</body>
</html>

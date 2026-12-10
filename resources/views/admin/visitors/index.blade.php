
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | All Visitor Registrations</title>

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
            background: #12305a;
            color: white;
            padding: 22px 30px;
        }

        header h1 {
            margin: 0 0 8px;
        }

        header p {
            margin: 0;
            color: #dbeafe;
        }

        main {
            max-width: 1300px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .top-actions {
            margin-bottom: 22px;
        }

        .back-link {
            display: inline-block;
            background: #167a70;
            color: white;
            padding: 11px 18px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .back-link:hover {
            background: #115e59;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h2 {
            color: #12305a;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #64748b;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 12px #0000000d;
        }

        .filters {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto auto;
            gap: 12px;
            margin-bottom: 25px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            background: white;
            color: #1e293b;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #167a70;
            box-shadow: 0 0 0 3px #167a7020;
        }

        button, .reset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 17px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            white-space: nowrap;
        }

        .search-btn {
            background: #167a70;
            color: white;
        }

        .search-btn:hover {
            background: #115e59;
        }

        .reset-btn {
            background: #e2e8f0;
            color: #334155;
        }

        .reset-btn:hover {
            background: #cbd5e1;
        }

        .summary {
            margin-bottom: 18px;
            color: #12305a;
            font-weight: bold;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: middle;
            font-size: 14px;
        }

        th {
            background: #f8fafc;
            color: #12305a;
            font-weight: bold;
        }

        td small {
            display: inline-block;
            margin-top: 5px;
            color: #64748b;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .reference {
            color: #12305a;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-approved {
            background: #dcfce7;
            color: #166534;
        }

        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-other {
            background: #e2e8f0;
            color: #334155;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        /* Pagination */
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

        .page-button, .page-number {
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

        .page-button:hover, .page-number:hover {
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

        @media (max-width: 950px) {
            .filters {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 600px) {
            header {
                padding: 20px;
            }

            main {
                margin: 25px auto;
                padding: 0 12px;
            }

            .panel {
                padding: 17px;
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

<header>
    <h1>GateGuard Administrator</h1>
    <p>School Gate Access Management System</p>
</header>

<main>

    <div class="top-actions">
        <a href="{{ route('dashboard') }}" class="back-link">
            ← Back to Dashboard
        </a>
    </div>

    <div class="page-heading">
        <h2>All Visitor Registrations</h2>
        <p>View and search all GateGuard visitor applications.</p>
    </div>

    <div class="panel">

        <form method="GET"
              action="{{ route('admin.visitors.index') }}"
              class="filters">

            <input
                type="text"
                name="search"
                placeholder="Search name or reference code..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>

            <input
                type="date"
                name="visit_date"
                value="{{ request('visit_date') }}"
            >

            <button type="submit" class="search-btn">
                Search / Filter
            </button>

            <a href="{{ route('admin.visitors.index') }}" class="reset-btn">
                Reset
            </a>

        </form>

        <div class="summary">
            Total Matching Registrations: {{ $visitors->total() }}
        </div>

        @if ($visitors->isEmpty())

            <div class="empty">
                <h3>No Visitor Registrations Found</h3>
                <p>Try changing your search or filters.</p>
            </div>

        @else

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>Visitor</th>
                            <th>Reference Code</th>
                            <th>Contact</th>
                            <th>Purpose</th>
                            <th>Person to Visit</th>
                            <th>Visit Date</th>
                            <th>Status</th>
                            <th>Registered</th>
                        </tr>
                    </thead>

                    <tbody>

                    @foreach ($visitors as $visitor)

                        @php
                            $statusClass = match ($visitor->status) {
                                'pending' => 'status-pending',
                                'approved' => 'status-approved',
                                'rejected' => 'status-rejected',
                                default => 'status-other',
                            };
                        @endphp

                        <tr>
                            <td>
                                <strong>{{ $visitor->full_name }}</strong><br>
                                <small>{{ $visitor->organization ?? 'No organization' }}</small>
                            </td>

                            <td class="reference">
                                {{ $visitor->reference_code }}
                            </td>

                            <td>
                                {{ $visitor->email ?? 'No email' }}<br>
                                {{ $visitor->phone ?? 'No phone' }}
                            </td>

                            <td>{{ $visitor->purpose }}</td>

                            <td>{{ $visitor->person_to_visit ?? 'Not specified' }}</td>

                            <td>
                                {{ $visitor->visit_date->format('M d, Y') }}
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ $visitor->status }}
                                </span>
                            </td>

                            <td>
                                {{ $visitor->created_at->format('M d, Y') }}
                            </td>
                        </tr>

                    @endforeach

                    </tbody>
                </table>

            </div>

            @if ($visitors->hasPages())
                <div class="pagination">

                    <div class="pagination-info">
                        Showing {{ $visitors->firstItem() }} to
                        {{ $visitors->lastItem() }} of
                        {{ $visitors->total() }} results
                    </div>

                    <div class="pagination-buttons">

                        @if ($visitors->onFirstPage())
                            <span class="page-button disabled">← Previous</span>
                        @else
                            <a href="{{ $visitors->previousPageUrl() }}"
                               class="page-button">← Previous</a>
                        @endif

                        @foreach ($visitors->getUrlRange(1, $visitors->lastPage()) as $page => $url)
                            @if ($page == $visitors->currentPage())
                                <span class="page-number active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="page-number">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($visitors->hasMorePages())
                            <a href="{{ $visitors->nextPageUrl() }}"
                               class="page-button">Next →</a>
                        @else
                            <span class="page-button disabled">Next →</span>
                        @endif

                    </div>
                </div>
            @endif

        @endif

    </div>

</main>

</body>
</html>

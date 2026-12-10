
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
            padding: 30px;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            color: #12305a;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #64748b;
        }

        .back-link {
            background: #12305a;
            color: white;
            padding: 11px 18px;
            text-decoration: none;
            border-radius: 7px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0000000d;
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
            border-radius: 7px;
            font-size: 14px;
        }

        button, .reset-btn {
            padding: 12px 17px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            text-align: center;
        }

        .search-btn {
            background: #12305a;
            color: white;
        }

        .reset-btn {
            background: #e2e8f0;
            color: #334155;
        }

        .summary {
            margin-bottom: 18px;
            color: #12305a;
            font-weight: bold;
        }

        .table-wrapper {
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
        }

        th {
            background: #f8fafc;
            color: #334155;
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

        .pagination {
            margin-top: 22px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination a, .pagination span {
            display: inline-block;
            padding: 7px 11px;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            margin: 2px;
            text-decoration: none;
            color: #12305a;
        }

        @media (max-width: 850px) {
            body {
                padding: 15px;
            }

            .filters {
                grid-template-columns: 1fr 1fr;
            }

            .card {
                padding: 15px;
            }
        }

        @media (max-width: 500px) {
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
            <h1>All Visitor Registrations</h1>
            <p class="subtitle">
                View and search all GateGuard visitor applications.
            </p>
        </div>

        <a href="{{ route('dashboard') }}" class="back-link">
            Back to Dashboard
        </a>
    </div>

    <div class="card">

        <form method="GET" action="{{ route('admin.visitors.index') }}" class="filters">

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

            <div class="pagination">
                {{ $visitors->links() }}
            </div>

        @endif

    </div>

</div>

</body>
</html>

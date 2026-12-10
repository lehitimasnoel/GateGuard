
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Visitor Pass Management</title>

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

        .back-link {
            display: inline-block;
            padding: 11px 18px;
            background: #167a70;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .back-link:hover {
            background: #11645c;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0000000d;
        }

        .panel h2 {
            color: #12305a;
            margin-top: 0;
        }

        .description {
            color: #64748b;
        }

        .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin: 22px 0;
        }

        input, select {
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            background: white;
        }

        input {
            flex: 1;
            min-width: 220px;
        }

        select {
            min-width: 150px;
        }

        button {
            border: none;
            padding: 11px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .search-btn {
            background: #167a70;
            color: white;
        }

        .search-btn:hover {
            background: #11645c;
        }

        .reset-btn {
            background: #e2e8f0;
            color: #1e293b;
            text-decoration: none;
            padding: 11px 16px;
            border-radius: 6px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
            color: #334155;
            font-size: 13px;
            text-transform: uppercase;
        }

        td {
            font-size: 14px;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .active {
            background: #dcfce7;
            color: #166534;
        }

        .rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .revoked {
            background: #e2e8f0;
            color: #475569;
        }

        .revoke-btn {
            background: #dc2626;
            color: white;
            padding: 9px 13px;
        }

        .revoke-btn:hover {
            background: #b91c1c;
        }

        .message {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        .pagination {
            margin-top: 22px;
            font-size: 14px;
        }

        .pagination svg {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px;
            max-height: 16px;
            display: inline-block;
            vertical-align: middle;
        }

        .pagination a,
        .pagination span {
            font-size: 14px;
        }

        .pagination a {
            text-decoration: none;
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
                flex-direction: column;
            }

            input, select, .search-btn, .reset-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Visitor Pass Management</h1>
            <p class="subtitle">
                View, search, monitor, and revoke visitor QR passes.
            </p>
        </div>

        <a href="{{ route('dashboard') }}" class="back-link">
            Back to Dashboard
        </a>
    </div>

    <div class="panel">

        <h2>Visitor QR Passes</h2>
        <p class="description">
            Manage visitor pass status and validity.
        </p>

        @if(session('success'))
            <div class="message success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="message error">
                {{ session('error') }}
            </div>
        @endif

        <form method="GET"
              action="{{ route('admin.visitor-pass-management.index') }}"
              class="filters">

            <input
                type="text"
                name="search"
                placeholder="Search visitor name or reference code"
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="revoked" {{ request('status') == 'revoked' ? 'selected' : '' }}>Revoked</option>
            </select>

            <button type="submit" class="search-btn">Search</button>

            <a href="{{ route('admin.visitor-pass-management.index') }}"
               class="reset-btn">Reset</a>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Reference Code</th>
                        <th>Visitor Name</th>
                        <th>Visit Date</th>
                        <th>Valid From</th>
                        <th>Expires At</th>
                        <th>Pass Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($passes as $pass)
                        <tr>
                            <td>{{ $pass->visitor->reference_code ?? 'N/A' }}</td>

                            <td>{{ $pass->visitor->full_name ?? 'Unknown' }}</td>

                            <td>
                                {{ $pass->visitor?->visit_date?->format('M d, Y') ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $pass->valid_from?->format('M d, Y h:i A') }}
                            </td>

                            <td>
                                {{ $pass->expires_at?->format('M d, Y h:i A') }}
                            </td>

                            <td>
                                <span class="status {{ strtolower($pass->status) }}">
                                    {{ ucfirst($pass->status) }}
                                </span>
                            </td>

                            <td>
                                @if($pass->status === 'active')
                                    <form method="POST"
                                          action="{{ route('admin.visitor-pass-management.revoke', $pass->id) }}"
                                          onsubmit="return confirm('Are you sure you want to revoke this visitor QR pass?');">
                                        @csrf

                                        <button type="submit" class="revoke-btn">
                                            Revoke Pass
                                        </button>
                                    </form>
                                @else
                                    <span>—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                No visitor passes found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $passes->links() }}
        </div>

    </div>

</div>

</body>
</html>

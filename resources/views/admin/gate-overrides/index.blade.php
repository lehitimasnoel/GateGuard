
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Gate Override Management</title>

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
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        input, select, textarea {
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
            font-size: 14px;
        }

        input {
            flex: 1;
            min-width: 220px;
        }

        button, .reset {
            padding: 11px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .search-btn {
            background: #167a70;
            color: white;
        }

        .search-btn:hover {
            background: #11645c;
        }

        .reset {
            background: #e2e8f0;
            color: #1e293b;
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
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
            font-size: 14px;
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

        .approved {
            background: #dcfce7;
            color: #166534;
        }

        .rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .review-form {
            min-width: 190px;
        }

        .review-form textarea {
            width: 100%;
            margin: 8px 0;
            min-height: 65px;
            resize: vertical;
        }

        .review-form select {
            width: 100%;
            margin-bottom: 8px;
        }

        .review-btn {
            background: #167a70;
            color: white;
            width: 100%;
        }

        .review-btn:hover {
            background: #11645c;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px 16px;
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

        .empty {
            text-align: center;
            padding: 35px;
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

            .filters {
                flex-direction: column;
            }

            .filters input,
            .filters select,
            .filters button,
            .filters .reset {
                width: 100%;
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
            <h1>Gate Override Management</h1>
            <p>Review and manage manual gate access requests.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="back">
            Back to Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="error">{{ session('error') }}</div>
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
        <h2>Search and Filter Requests</h2>

        <form method="GET"
              action="{{ route('admin.gate-overrides.index') }}"
              class="filters">

            <input
                type="text"
                name="search"
                placeholder="Search visitor, reference, reason..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">All Statuses</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
            </select>

            <button type="submit" class="search-btn">Search</button>

            <a href="{{ route('admin.gate-overrides.index') }}" class="reset">
                Reset
            </a>
        </form>
    </div>

    <div class="panel">
        <h2>Gate Override Requests</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                <tr>
                    <th>Visitor</th>
                    <th>Reference</th>
                    <th>Requested By</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Request Date</th>
                    <th>Review</th>
                </tr>
                </thead>

                <tbody>
                @forelse ($overrides as $override)
                    <tr>
                        <td>
                            {{ $override->visitor?->full_name ?? 'Not specified' }}
                        </td>

                        <td>
                            {{ $override->visitor?->reference_code ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $override->requester?->name ?? 'Unknown' }}
                        </td>

                        <td>{{ $override->reason }}</td>

                        <td>
                            <span class="status {{ $override->status }}">
                                {{ $override->status }}
                            </span>
                        </td>

                        <td>
                            {{ $override->requested_at?->format('M d, Y h:i A') ?? 'N/A' }}
                        </td>

                        <td>
                            @if ($override->status === 'pending')
                                <form
                                    method="POST"
                                    action="{{ route('admin.gate-overrides.review', $override->id) }}"
                                    class="review-form"
                                    onsubmit="return confirm('Are you sure you want to submit this review?');"
                                >
                                    @csrf

                                    <select name="decision" required>
                                        <option value="">Select Decision</option>
                                        <option value="approved">Approve</option>
                                        <option value="rejected">Reject</option>
                                    </select>

                                    <textarea
                                        name="review_notes"
                                        maxlength="1000"
                                        placeholder="Review notes (optional)"
                                    ></textarea>

                                    <button type="submit" class="review-btn">
                                        Submit Review
                                    </button>
                                </form>
                            @else
                                <strong>Reviewed by:</strong>
                                {{ $override->approver?->name ?? 'Unknown' }}

                                <br><br>

                                <strong>Reviewed at:</strong>
                                {{ $override->reviewed_at?->format('M d, Y h:i A') ?? 'N/A' }}

                                <br><br>

                                <strong>Notes:</strong>
                                {{ $override->review_notes ?: 'None' }}
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            No gate override requests found.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">

            <div class="pagination-info">
                Showing
                {{ $overrides->firstItem() ?? 0 }}
                to
                {{ $overrides->lastItem() ?? 0 }}
                of
                {{ $overrides->total() }} records
            </div>

            @if ($overrides->hasPages())

                <div class="pagination-links">

                    @if ($overrides->onFirstPage())
                        <span class="disabled">Previous</span>
                    @else
                        <a href="{{ $overrides->previousPageUrl() }}">Previous</a>
                    @endif

                    @foreach ($overrides->getUrlRange(1, $overrides->lastPage()) as $page => $url)

                        @if ($page == $overrides->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif

                    @endforeach

                    @if ($overrides->hasMorePages())
                        <a href="{{ $overrides->nextPageUrl() }}">Next</a>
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

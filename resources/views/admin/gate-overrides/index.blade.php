
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Gate Override Requests</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 25px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            background: #1e3a8a;
            color: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 22px;
        }

        .header h1 { margin: 0 0 8px; }
        .header p { margin: 0; }

        .panel {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        input, select, textarea {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
        }

        input { flex: 1; min-width: 180px; }

        button, .reset {
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
        }

        .search-btn { background: #1e40af; color: white; }
        .reset { background: #e2e8f0; color: #1e293b; }

        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }

        th { background: #f8fafc; }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .pending { background: #fef3c7; color: #92400e; }
        .approved { background: #dcfce7; color: #166534; }
        .rejected { background: #fee2e2; color: #991b1b; }

        .review-form {
            min-width: 190px;
        }

        .review-form textarea {
            width: 100%;
            margin: 7px 0;
            min-height: 60px;
            resize: vertical;
        }

        .review-form select {
            width: 100%;
            margin-bottom: 7px;
        }

        .review-btn {
            background: #1e40af;
            color: white;
            width: 100%;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .validation-error {
            color: #b91c1c;
            margin-bottom: 15px;
        }

        .back {
            display: inline-block;
            margin-bottom: 15px;
            color: #1e40af;
            text-decoration: none;
            font-weight: bold;
        }

        .pagination { margin-top: 20px; }

        @media (max-width: 600px) {
            body { padding: 12px; }
            .panel { padding: 12px; }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('dashboard') }}" class="back">
        ← Back to Dashboard
    </a>

    <div class="header">
        <h1>Gate Override Management</h1>
        <p>Review and manage manual gate access requests.</p>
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
                        <td colspan="7" style="text-align:center;">
                            No gate override requests found.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $overrides->links() }}
        </div>
    </div>

</div>
</body>
</html>

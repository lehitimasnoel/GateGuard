
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Request Gate Override</title>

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
            max-width: 1000px;
            margin: auto;
        }

        .header {
            background: #1e3a8a;
            color: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .header h1 { margin-top: 0; }
        .panel {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }

        select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        button {
            margin-top: 15px;
            padding: 11px 18px;
            background: #1e40af;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover { background: #1d4ed8; }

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

        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }

        th { background: #f8fafc; }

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
            .panel { padding: 14px; }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('dashboard') }}" class="back">
        ← Back to Dashboard
    </a>

    <div class="header">
        <h1>Gate Override Requests</h1>
        <p>Submit a manual access request for administrator review.</p>
    </div>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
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
        <h2>Submit a Request</h2>

        <form method="POST" action="{{ route('guard.gate-overrides.store') }}">
            @csrf

            <label for="visitor_id">Visitor (Optional)</label>

            <select name="visitor_id" id="visitor_id">
                <option value="">No specific visitor</option>

                @foreach (\App\Models\Visitor::orderBy('full_name')->get() as $visitor)
                    <option value="{{ $visitor->id }}"
                        @selected(old('visitor_id') == $visitor->id)>
                        {{ $visitor->full_name }} ({{ $visitor->reference_code }})
                    </option>
                @endforeach
            </select>

            <label for="reason">Reason for Gate Override Request</label>

            <textarea
                name="reason"
                id="reason"
                minlength="10"
                maxlength="1000"
                required
                placeholder="Explain why manual access is being requested..."
            >{{ old('reason') }}</textarea>

            <button type="submit">Submit Request</button>
        </form>
    </div>

    <div class="panel">
        <h2>My Submitted Requests</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Requested At</th>
                        <th>Administrator Review</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($overrides as $override)
                        <tr>
                            <td>
                                {{ $override->visitor?->full_name ?? 'Not specified' }}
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
                                @if ($override->reviewed_at)
                                    <strong>Reviewed by:</strong>
                                    {{ $override->approver?->name ?? 'Unknown' }}

                                    <br><br>

                                    <strong>Notes:</strong>
                                    {{ $override->review_notes ?: 'None' }}
                                @else
                                    Waiting for administrator review.
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;">
                                You have not submitted any requests.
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

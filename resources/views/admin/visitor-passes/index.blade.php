
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Visitor Pass Approval</title>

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
            max-width: 1200px;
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

        h1 {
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

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0000000d;
            margin-bottom: 20px;
        }

        .success-message {
            background: #dcfce7;
            color: #166534;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #bbf7d0;
        }

        .count {
            color: #12305a;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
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
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f8fafc;
            color: #334155;
            font-size: 13px;
            text-transform: uppercase;
        }

        td {
            font-size: 14px;
            line-height: 1.7;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .reference {
            font-weight: bold;
            color: #12305a;
        }

        .pending {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .approve-btn, .reject-btn {
            border: none;
            padding: 9px 13px;
            border-radius: 6px;
            color: white;
            cursor: pointer;
            font-weight: bold;
            transition: 0.2s;
        }

        .approve-btn {
            background: #15803d;
        }

        .approve-btn:hover {
            background: #166534;
        }

        .reject-btn {
            background: #dc2626;
        }

        .reject-btn:hover {
            background: #b91c1c;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #64748b;
        }

        .empty h3 {
            color: #12305a;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .header {
                padding: 20px;
            }

            .card {
                padding: 15px;
            }

            h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Visitor Pass Approval</h1>
            <p class="subtitle">
                Review visitor registrations and manage QR pass approvals.
            </p>
        </div>

        <a href="{{ route('dashboard') }}" class="back-link">
            Back to Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        <div class="count">
            Pending Applications: {{ $pendingPasses->count() }}
        </div>

        @if ($pendingPasses->isEmpty())

            <div class="empty">
                <h3>No Pending Visitor Passes</h3>
                <p>
                    There are currently no visitor registrations waiting for approval.
                </p>
            </div>

        @else

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>Visitor</th>
                            <th>Reference Code</th>
                            <th>Contact Information</th>
                            <th>Visit Details</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    @foreach ($pendingPasses as $pass)
                        <tr>
                            <td>
                                <strong>{{ $pass->full_name }}</strong><br>
                                <small>
                                    {{ $pass->organization ?? 'No organization provided' }}
                                </small>
                            </td>

                            <td>
                                <span class="reference">
                                    {{ $pass->reference_code }}
                                </span>
                            </td>

                            <td>
                                {{ $pass->email ?? 'No email' }}<br>
                                {{ $pass->phone ?? 'No phone' }}
                            </td>

                            <td>
                                <strong>Purpose:</strong>
                                {{ $pass->purpose }}<br>

                                <strong>Person to Visit:</strong>
                                {{ $pass->person_to_visit ?? 'Not specified' }}<br>

                                <strong>Visit Date:</strong>
                                {{ \Carbon\Carbon::parse($pass->visit_date)->format('M d, Y') }}
                            </td>

                            <td>
                                <span class="pending">PENDING</span>
                            </td>

                            <td>
                                <div class="actions">

                                    <form
                                        method="POST"
                                        action="{{ route('admin.visitor-passes.approve', $pass->pass_id) }}"
                                        onsubmit="return confirm('Are you sure you want to approve this visitor pass?')"
                                    >
                                        @csrf

                                        <button type="submit" class="approve-btn">
                                            Approve
                                        </button>
                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.visitor-passes.reject', $pass->pass_id) }}"
                                        onsubmit="return confirm('Are you sure you want to reject this visitor pass?')"
                                    >
                                        @csrf

                                        <button type="submit" class="reject-btn">
                                            Reject
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @endforeach

                    </tbody>
                </table>

            </div>

        @endif

    </div>

</div>

</body>
</html>

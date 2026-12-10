```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Staff Management</title>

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
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .top-actions {
            margin-bottom: 22px;
        }

        .back {
            display: inline-block;
            padding: 11px 18px;
            background: #167a70;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .back:hover {
            background: #115e59;
        }

        .panel {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 12px #0000000d;
        }

        h2 {
            color: #12305a;
            margin-top: 0;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 16px;
            margin-bottom: 7px;
            font-weight: bold;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
            background: white;
        }

        input:focus {
            outline: none;
            border-color: #167a70;
            box-shadow: 0 0 0 3px #167a7020;
        }

        .submit-button {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 20px;
            background: #167a70;
            color: white;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }

        .submit-button:hover {
            background: #115e59;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
            color: #12305a;
            font-size: 14px;
        }

        td {
            font-size: 14px;
        }

        tr:hover td {
            background: #f8fafc;
        }

        .success {
            padding: 14px;
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        .role-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #ccfbf1;
            color: #115e59;
            font-size: 12px;
            font-weight: bold;
        }

        @media (max-width: 650px) {
            header {
                padding: 20px;
            }

            main {
                margin: 25px auto;
                padding: 0 12px;
            }

            .panel {
                padding: 18px;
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
        <a href="{{ route('dashboard') }}" class="back">
            ← Back to Dashboard
        </a>
    </div>

    <div style="margin-bottom: 25px;">
        <h2 style="margin-bottom: 7px;">Staff Management</h2>
        <p style="color: #64748b;">
            Create and manage GateGuard security guard accounts.
        </p>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="panel">
        <h2>Create Security Guard Account</h2>

        <form method="POST" action="{{ route('staff.store') }}">
            @csrf

            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
            >
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
            >
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">Temporary Password</label>
            <input
                type="password"
                id="password"
                name="password"
                minlength="12"
                required
            >
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password_confirmation">
                Confirm Password
            </label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                minlength="12"
                required
            >

            <button type="submit" class="submit-button">
                Create Security Guard
            </button>
        </form>
    </div>

    <div class="panel">
        <h2>Registered Staff Accounts</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Date Created</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($staff as $member)
                        <tr>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->email }}</td>
                            <td>
                                <span class="role-badge">
                                    {{ ucfirst(str_replace('_', ' ', $member->role)) }}
                                </span>
                            </td>
                            <td>{{ $member->created_at->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                No staff accounts found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</main>

</body>
</html>
```

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Administrator</title>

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
            max-width: 1250px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .welcome {
            margin-bottom: 28px;
        }

        .welcome h2 {
            color: #12305a;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #64748b;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
        }

        /* Standard card link */
        .card-link {
            display: block;
            text-decoration: none;
            color: inherit;
            border-radius: 12px;
            outline-offset: 4px;
        }

        .card-link:visited {
            color: inherit;
        }

        /* Standard card design */
        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 12px #0000000d;
            height: 100%;
            min-height: 190px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card-link:hover .card {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px #00000015;
        }

        .card h3 {
            color: #12305a;
            margin: 0 0 14px;
            font-size: 19px;
        }

        .card p {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .card-action {
            color: #167a70;
            font-weight: bold;
            display: inline-block;
            margin-top: 5px;
        }

        .logout-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #cbd5e1;
        }

        .logout-button {
            padding: 11px 20px;
            border: 0;
            border-radius: 6px;
            background: #dc2626;
            color: white;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .logout-button:hover {
            background: #b91c1c;
        }

        @media (max-width: 600px) {
            header {
                padding: 20px;
            }

            main {
                margin: 25px auto;
                padding: 0 15px;
            }

            .card {
                min-height: auto;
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

    <div class="welcome">
        <h2>Welcome, {{ auth()->user()->name }}</h2>
        <p>You are logged in as Administrator.</p>
    </div>

    <div class="cards">

        <a href="{{ route('staff.index') }}" class="card-link">
            <div class="card">
                <h3>Staff Management</h3>
                <p>Create and manage security guard accounts.</p>
                <span class="card-action">Manage Staff →</span>
            </div>
        </a>

        <a href="{{ route('admin.visitors.index') }}" class="card-link">
            <div class="card">
                <h3>All Visitor Registrations</h3>
                <p>View, search, and filter all visitor applications.</p>
                <span class="card-action">View All Visitors →</span>
            </div>
        </a>

        <a href="{{ route('admin.visitor-passes.index') }}" class="card-link">
            <div class="card">
                <h3>Visitor Pass Approval</h3>
                <p>Review pending registrations and approve or reject QR visitor passes.</p>
                <span class="card-action">Review Applications →</span>
            </div>
        </a>

        <a href="{{ route('admin.access-logs.index') }}" class="card-link">
            <div class="card">
                <h3>Access Logs</h3>
                <p>Monitor visitor entry and exit activities.</p>
                <span class="card-action">View Access Logs →</span>
            </div>
        </a>

        <a href="{{ route('admin.gate-overrides.index') }}" class="card-link">
            <div class="card">
                <h3>Gate Overrides</h3>
                <p>Review and manage manual access requests.</p>
                <span class="card-action">Manage Gate Overrides →</span>
            </div>
        </a>

        <a href="{{ route('admin.kiosk-devices.index') }}" class="card-link">
            <div class="card">
                <h3>Kiosk Devices</h3>
                <p>Monitor connected gate devices.</p>
                <span class="card-action">Manage Kiosk Devices →</span>
            </div>
        </a>

        <a href="{{ route('admin.device-events.index') }}" class="card-link">
            <div class="card">
                <h3>Device Events</h3>
                <p>Monitor kiosk errors, warnings, and connection events.</p>
                <span class="card-action">View Device Events →</span>
            </div>
        </a>

        <a href="{{ route('admin.reports.index') }}" class="card-link">
            <div class="card">
                <h3>Reports</h3>
                <p>View visitor statistics, QR scan activity, and gate override analytics.</p>
                <span class="card-action">View Reports →</span>
            </div>
        </a>

    </div>

    <div class="logout-section">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>

</main>

</body>
</html>

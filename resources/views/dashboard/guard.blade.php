
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Security Guard</title>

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
            background: #167a70;
            color: white;
            padding: 22px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        header h1 {
            margin: 0 0 7px;
        }

        header p {
            margin: 0;
            opacity: .9;
        }

        main {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .welcome {
            margin-bottom: 28px;
        }

        .welcome h2 {
            margin-bottom: 8px;
        }

        .welcome p {
            color: #64748b;
        }

        .section-title {
            margin-bottom: 18px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
        }

        .card {
            display: block;
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000d;
            text-decoration: none;
            color: #1e293b;
            border: 1px solid #e2e8f0;
            transition: transform .2s, box-shadow .2s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px #00000015;
        }

        .card h3 {
            margin-top: 0;
            margin-bottom: 10px;
            color: #167a70;
        }

        .card p {
            color: #64748b;
            line-height: 1.5;
            min-height: 45px;
        }

        .card-action {
            display: inline-block;
            margin-top: 12px;
            color: #167a70;
            font-weight: bold;
        }

        .logout-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #cbd5e1;
        }

        button {
            padding: 10px 18px;
            border: 0;
            border-radius: 6px;
            background: #dc2626;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #b91c1c;
        }

        @media (max-width: 600px) {
            header {
                padding: 20px;
            }

            main {
                margin: 25px auto;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <div>
        <h1>GateGuard Security Guard</h1>
        <p>Gate Access Monitoring</p>
    </div>
</header>

<main>

    <div class="welcome">
        <h2>Welcome, {{ auth()->user()->name }}</h2>
        <p>You are logged in as Security Guard.</p>
    </div>

    <h2 class="section-title">Security Guard Dashboard</h2>

    <div class="cards">

        <!-- QR Scanner -->
        <a href="{{ route('guard.qr-scanner.index') }}" class="card">
            <h3>QR Scanner</h3>
            <p>Scan and verify visitor QR passes using your phone camera.</p>
            <span class="card-action">Open QR Scanner →</span>
        </a>

        <!-- <a href="{{ route('visitors.create') }}" class="card">
            <h3>Visitor Registration</h3>
            <p>Open the visitor registration form for guests who need assistance registering.</p>
            <span class="card-action">Register Visitor →</span>
        </a> -->

        <!-- Visitor Activity -->
        <a href="{{ route('guard.visitor-activity.index') }}" class="card">
            <h3>Visitor Activity</h3>
            <p>Monitor today's approved and denied visitor scans.</p>
            <span class="card-action">View Visitor Activity →</span>
        </a>

        <!-- Access Logs -->
        <a href="#" class="card">
            <h3>Access Logs</h3>
            <p>Review gate access activity.</p>
            <span class="card-action">Coming Soon</span>
        </a>

        <!-- Gate Override Requests -->
        <a href="{{ route('guard.gate-overrides.index') }}" class="card">
            <h3>Gate Override Requests</h3>
            <p>Submit and monitor manual access requests.</p>
            <span class="card-action">View My Requests →</span>
        </a>

    </div>

    <div class="logout-section">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

</main>

</body>
</html>

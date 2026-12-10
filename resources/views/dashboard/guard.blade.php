
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Security Guard</title>
    <style>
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
        }
        main {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
        }
        .card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000d;
        }
        button {
            padding: 10px 16px;
            border: 0;
            border-radius: 6px;
            background: #dc2626;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>

<header>
    <h1>GateGuard Security Guard</h1>
    <p>Gate Access Monitoring</p>
</header>

<main>
    <h2>Welcome, {{ auth()->user()->name }}</h2>
    <p>You are logged in as Security Guard.</p>

    <div class="cards">
        <div class="card">
            <h3>QR Scanner</h3>
            <p>Scan and verify visitor QR passes.</p>
        </div>

        <div class="card">
            <h3>Visitor Activity</h3>
            <p>Monitor today's visitor entries and exits.</p>
        </div>

        <div class="card">
            <h3>Access Logs</h3>
            <p>Review gate access activity.</p>
        </div>

        <div class="card">
            <h3>Gate Override</h3>
            <p>Request manual access authorization.</p>
        </div>
    </div>

    <br>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</main>

</body>
</html>

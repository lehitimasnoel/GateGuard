
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Reports Dashboard</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        .section-title {
            color: #12305a;
            margin-top: 0;
            margin-bottom: 20px;
        }

        .section-heading {
            color: #12305a;
            margin: 28px 0 16px;
            font-size: 21px;
        }

        .filters {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            align-items: end;
            margin-top: 20px;
        }

        .filter-field {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 180px;
        }

        .filter-field label {
            font-size: 13px;
            font-weight: bold;
            color: #475569;
        }

        input {
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
            font-size: 14px;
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

        .filter-btn {
            background: #167a70;
            color: white;
        }

        .filter-btn:hover {
            background: #11645c;
        }

        .reset {
            background: #e2e8f0;
            color: #1e293b;
        }

        .reset:hover {
            background: #cbd5e1;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0000000d;
            border-left: 5px solid #2563eb;
        }

        .stat-card h3 {
            margin: 0 0 12px;
            font-size: 14px;
            color: #64748b;
        }

        .stat-card .number {
            font-size: 30px;
            font-weight: bold;
            color: #12305a;
        }

        .blue {
            border-left-color: #2563eb;
        }

        .green {
            border-left-color: #16a34a;
        }

        .yellow {
            border-left-color: #d97706;
        }

        .red {
            border-left-color: #dc2626;
        }

        .purple {
            border-left-color: #9333ea;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .chart-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0000000d;
            min-width: 0;
        }

        .chart-card h3 {
            color: #12305a;
            margin: 0 0 18px;
        }

        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        .chart-card.wide {
            grid-column: 1 / -1;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 450px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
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

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #fecaca;
        }

        @media (max-width: 700px) {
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

            .stat-card .number {
                font-size: 25px;
            }

            .charts-grid {
                grid-template-columns: 1fr;
            }

            .chart-card.wide {
                grid-column: auto;
            }

            .chart-container {
                height: 260px;
            }

            .filters {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-field {
                width: 100%;
            }

            .filters button,
            .filters .reset {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Reports Dashboard</h1>
            <p>Visitor activity, QR scans, and gate override statistics.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="back">
            Back to Dashboard
        </a>
    </div>

    @if ($errors->any())
        <div class="error">
            <strong>Please correct the following:</strong>

            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- DATE FILTER -->
    <div class="panel">

        <h2 class="section-title">Report Date Range</h2>

        <form method="GET"
              action="{{ route('admin.reports.index') }}"
              class="filters">

            <div class="filter-field">
                <label for="from">From Date</label>

                <input
                    type="date"
                    id="from"
                    name="from"
                    value="{{ $from }}"
                    required
                >
            </div>

            <div class="filter-field">
                <label for="to">To Date</label>

                <input
                    type="date"
                    id="to"
                    name="to"
                    value="{{ $to }}"
                    required
                >
            </div>

            <button type="submit" class="filter-btn">
                Generate Report
            </button>

            <a href="{{ route('admin.reports.index') }}" class="reset">
                Reset
            </a>

        </form>

    </div>

    <!-- VISITOR STATISTICS -->
    <h2 class="section-heading">Visitor Statistics</h2>

    <div class="cards">

        <div class="stat-card blue">
            <h3>Total Visitors</h3>
            <div class="number">{{ number_format($totalVisitors) }}</div>
        </div>

        <div class="stat-card green">
            <h3>Approved Visitors</h3>
            <div class="number">{{ number_format($approvedVisitors) }}</div>
        </div>

        <div class="stat-card yellow">
            <h3>Pending Visitors</h3>
            <div class="number">{{ number_format($pendingVisitors) }}</div>
        </div>

        <div class="stat-card red">
            <h3>Rejected Visitors</h3>
            <div class="number">{{ number_format($rejectedVisitors) }}</div>
        </div>

    </div>

    <!-- QR SCAN STATISTICS -->
    <h2 class="section-heading">QR Scan Statistics</h2>

    <div class="cards">

        <div class="stat-card blue">
            <h3>Total QR Scans</h3>
            <div class="number">{{ number_format($totalScans) }}</div>
        </div>

        <div class="stat-card green">
            <h3>Approved Scans</h3>
            <div class="number">{{ number_format($approvedScans) }}</div>
        </div>

        <div class="stat-card red">
            <h3>Denied Scans</h3>
            <div class="number">{{ number_format($deniedScans) }}</div>
        </div>

    </div>

    <!-- GATE OVERRIDE STATISTICS -->
    <h2 class="section-heading">Gate Override Statistics</h2>

    <div class="cards">

        <div class="stat-card blue">
            <h3>Total Requests</h3>
            <div class="number">{{ number_format($totalOverrides) }}</div>
        </div>

        <div class="stat-card yellow">
            <h3>Pending Requests</h3>
            <div class="number">{{ number_format($pendingOverrides) }}</div>
        </div>

        <div class="stat-card green">
            <h3>Approved Requests</h3>
            <div class="number">{{ number_format($approvedOverrides) }}</div>
        </div>

        <div class="stat-card red">
            <h3>Rejected Requests</h3>
            <div class="number">{{ number_format($rejectedOverrides) }}</div>
        </div>

    </div>

    <!-- REPORT GRAPHS -->
    <h2 class="section-heading">Reports Analytics</h2>

    <div class="charts-grid">

        <div class="chart-card wide">
            <h3>Daily Visitor Registrations</h3>

            <div class="chart-container">
                <canvas id="visitorChart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <h3>QR Scan Results</h3>

            <div class="chart-container">
                <canvas id="scanChart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <h3>Gate Override Requests</h3>

            <div class="chart-container">
                <canvas id="overrideChart"></canvas>
            </div>
        </div>

    </div>

    <!-- DAILY VISITOR ACTIVITY -->
    <div class="panel">

        <h2 class="section-title">Daily Visitor Activity</h2>

        <div class="table-wrapper">
            <table>

                <thead>
                    <tr>
                        <th>Visit Date</th>
                        <th>Total Registrations</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($dailyVisitors as $daily)

                        <tr>
                            <td>
                                {{ \Carbon\Carbon::parse($daily->report_date)->format('M d, Y') }}
                            </td>

                            <td>
                                {{ number_format($daily->total) }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="2" class="empty">
                                No visitor activity found for this date range.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>

<!-- CHART.JS CONFIGURATION -->
<script>

    // Daily Visitor Registrations
    new Chart(document.getElementById('visitorChart'), {
        type: 'line',

        data: {
            labels: @json($dailyVisitors->map(fn ($daily) => \Carbon\Carbon::parse($daily->report_date)->format('M d'))->values()),

            datasets: [{
                label: 'Visitor Registrations',
                data: @json($dailyVisitors->pluck('total')->values()),
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.15)',
                fill: true,
                tension: 0.35,
                borderWidth: 3,
                pointRadius: 5
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // QR Scan Results
    new Chart(document.getElementById('scanChart'), {
        type: 'doughnut',

        data: {
            labels: ['Approved', 'Denied'],

            datasets: [{
                data: [
                    {{ $approvedScans }},
                    {{ $deniedScans }}
                ],

                backgroundColor: [
                    '#16a34a',
                    '#dc2626'
                ],

                borderWidth: 2
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Gate Override Requests
    new Chart(document.getElementById('overrideChart'), {
        type: 'bar',

        data: {
            labels: ['Pending', 'Approved', 'Rejected'],

            datasets: [{
                label: 'Number of Requests',

                data: [
                    {{ $pendingOverrides }},
                    {{ $approvedOverrides }},
                    {{ $rejectedOverrides }}
                ],

                backgroundColor: [
                    '#f59e0b',
                    '#16a34a',
                    '#dc2626'
                ],

                borderRadius: 6
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

</script>

</body>
</html>

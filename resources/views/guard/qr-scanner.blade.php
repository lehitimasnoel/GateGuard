
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>GateGuard | QR Scanner</title>

    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #167a70;
            color: white;
            padding: 20px;
        }

        header h1 { margin: 0 0 6px; }

        main {
            max-width: 650px;
            margin: 30px auto;
            padding: 20px;
        }

        .panel {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000010;
        }

        #reader {
            width: 100%;
            margin: 20px auto;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        button, .back-link {
            border: 0;
            border-radius: 6px;
            padding: 12px 18px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        #startButton {
            background: #167a70;
            color: white;
        }

        #stopButton {
            background: #dc2626;
            color: white;
        }

        .back-link {
            display: inline-block;
            background: #e2e8f0;
            color: #1e293b;
        }

        button:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        #status {
            margin-top: 15px;
            padding: 12px;
            background: #f1f5f9;
            border-radius: 6px;
        }

        #result {
            display: none;
            margin-top: 20px;
            padding: 20px;
            border-radius: 8px;
        }

        #result.approved {
            display: block;
            background: #dcfce7;
            border: 1px solid #16a34a;
        }

        #result.denied {
            display: block;
            background: #fee2e2;
            border: 1px solid #dc2626;
        }

        #result h2 { margin-top: 0; }

        .visitor-info p {
            margin: 8px 0;
            overflow-wrap: anywhere;
        }

        @media (max-width: 600px) {
            main { margin: 10px auto; padding: 12px; }
            .panel { padding: 16px; }
        }
    </style>
</head>

<body>

<header>
    <h1>GateGuard QR Scanner</h1>
    <p>Security Guard Visitor Verification</p>
</header>

<main>
    <div class="panel">
        <h2>Scan Visitor QR Pass</h2>

        <p>Tap Start Camera and point your phone's rear camera at the visitor's QR code.</p>

        <div id="reader"></div>

        <div class="actions">
            <button type="button" id="startButton">Start Camera</button>
            <button type="button" id="stopButton" disabled>Stop Camera</button>
            <a href="{{ route('guard.dashboard') }}" class="back-link">Back to Dashboard</a>
        </div>

        <div id="status">Camera is stopped.</div>

        <div id="result">
            <h2 id="decision"></h2>
            <p id="reason"></p>
            <div id="visitorInfo" class="visitor-info"></div>
        </div>
    </div>
</main>

<script>
    const scanner = new Html5Qrcode("reader");

    const startButton = document.getElementById("startButton");
    const stopButton = document.getElementById("stopButton");
    const statusBox = document.getElementById("status");
    const resultBox = document.getElementById("result");

    let scanning = false;
    let processing = false;

    function showStatus(message) {
        statusBox.textContent = message;
    }

    function showResult(data) {
        resultBox.className = data.allowed ? "approved" : "denied";
        resultBox.style.display = "block";

        document.getElementById("decision").textContent =
            data.decision || "ERROR";

        document.getElementById("reason").textContent =
            data.reason || "Unable to verify QR code.";

        const visitorInfo = document.getElementById("visitorInfo");
        visitorInfo.replaceChildren();

        if (data.visitor) {
            const fields = [
                ["Visitor", data.visitor.name],
                ["Reference", data.visitor.reference_code],
                ["Purpose", data.visitor.purpose],
                ["Visit Date", data.visitor.visit_date]
            ];

            fields.forEach(([label, value]) => {
                const paragraph = document.createElement("p");
                const strong = document.createElement("strong");
                strong.textContent = label + ": ";
                paragraph.append(strong, document.createTextNode(value || "-"));
                visitorInfo.appendChild(paragraph);
            });
        }
    }

    async function submitToken(token) {
        const response = await fetch(
            "{{ route('guard.qr-scanner.validate') }}",
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content
                },
                body: JSON.stringify({ token: token })
            }
        );

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || "Server validation failed.");
        }

        showResult(data);
    }

    async function onScanSuccess(decodedText) {
        if (processing) return;

        processing = true;
        showStatus("QR detected. Checking visitor pass...");

        try {
            await submitToken(decodedText);
            showStatus("Scan completed. Ready for the next visitor.");
        } catch (error) {
            showStatus(error.message);
        } finally {
            setTimeout(() => {
                processing = false;
            }, 2000);
        }
    }

    startButton.addEventListener("click", async () => {
        if (scanning) return;

        resultBox.style.display = "none";
        showStatus("Requesting camera permission...");

        try {
            await scanner.start(
                { facingMode: "environment" },
                { fps: 10, qrbox: { width: 250, height: 250 } },
                onScanSuccess
            );

            scanning = true;
            startButton.disabled = true;
            stopButton.disabled = false;
            showStatus("Camera is running. Scan a visitor QR code.");
        } catch (error) {
            showStatus("Unable to start camera: " + error);
        }
    });

    stopButton.addEventListener("click", async () => {
        if (!scanning) return;

        try {
            await scanner.stop();
            scanning = false;
            startButton.disabled = false;
            stopButton.disabled = true;
            showStatus("Camera stopped.");
        } catch (error) {
            showStatus("Unable to stop camera: " + error);
        }
    });
</script>

</body>
</html>

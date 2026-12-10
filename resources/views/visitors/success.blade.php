
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Registration Successful</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
            padding: 20px;
            box-sizing: border-box;
        }

        .card {
            width: 100%;
            max-width: 500px;
            background: white;
            padding: 35px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 5px 20px #0000000d;
        }

        h1 {
            color: #12305a;
        }

        .success {
            color: #15803d;
            font-weight: bold;
        }

        .pending {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
        }

        .reference {
            background: #f1f5f9;
            padding: 16px;
            border-radius: 8px;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 20px 0;
        }

        .qr-container {
            margin: 25px auto;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
        }


        .qr-container img {
            width: 220px;
            height: 220px;
            border: 1px solid #e2e8f0;
            padding: 10px;
            border-radius: 10px;
        }

        #visitor-qrcode {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 15px auto;
        }

        #visitor-qrcode img,
        #visitor-qrcode canvas {
            display: block;
            margin: 0 auto;
        }

        .note {
            color: #64748b;
            line-height: 1.6;
        }

        .warning {
            color: #b45309;
            font-size: 14px;
            line-height: 1.6;
        }
    </style>
</head>
<body>

<div class="card">

    <h1>GateGuard</h1>

    <p class="success">Registration submitted successfully!</p>

    <p>
        Thank you, {{ $visitor->full_name }}.
        Your visitor information has been recorded.
    </p>

    <p>Your Visitor Reference Code:</p>

    <div class="reference">
        {{ $visitor->reference_code }}
    </div>

    @if (!empty($qrToken))
        <div class="qr-container">
            <h3>Your QR Visitor Pass</h3>

            <div id="visitor-qrcode"></div>

            <p class="note">
                Keep this QR code private. Present it to the security guard
                when you arrive at the school.
            </p>
        </div>
    @else
        <p class="warning">
            QR code is unavailable. Please register again.
        </p>
    @endif

    <p>
        <span class="pending">PENDING VERIFICATION</span>
    </p>

    <p class="warning">
        Your QR pass is not yet authorized for entry.
        Please wait for school verification and approval.
    </p>

</div>



    @if (!empty($qrToken))
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new QRCode(document.getElementById('visitor-qrcode'), {
                text: @json($qrToken),
                width: 220,
                height: 220,
                colorDark: '#000000',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.H
            });
        });
    </script>
    @endif

</body>
</html>

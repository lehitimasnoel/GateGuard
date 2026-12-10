
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Visitor Portal</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        header {
            background: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px #0000000d;
        }

        .logo {
            color: #167a70;
            font-size: 25px;
            font-weight: bold;
        }

        nav a {
            text-decoration: none;
            color: #334155;
            margin-left: 25px;
            font-weight: bold;
        }

        .hero {
            background: linear-gradient(120deg, #115e59, #167a70);
            color: white;
            padding: 90px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            flex-wrap: wrap;
        }

        .hero-content {
            max-width: 600px;
        }

        .hero h1 {
            font-size: 46px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.8;
            color: #e2e8f0;
            margin-bottom: 30px;
        }

        .primary-button {
            display: inline-block;
            background: white;
            color: #115e59;
            padding: 15px 25px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .primary-button:hover {
            background: #ccfbf1;
        }

        .hero-info {
            background: #ffffff18;
            border: 1px solid #ffffff40;
            border-radius: 15px;
            padding: 30px;
            max-width: 320px;
        }

        .hero-info h3 {
            margin-bottom: 15px;
        }

        .hero-info p {
            font-size: 15px;
            margin-bottom: 10px;
        }

        section {
            padding: 65px 7%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-heading h2 {
            font-size: 30px;
            margin-bottom: 12px;
            color: #115e59;
        }

        .section-heading p {
            color: #64748b;
            line-height: 1.6;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 22px;
        }

        .step-card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 12px #00000008;
        }

        .step-number {
            background: #ccfbf1;
            color: #115e59;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .step-card h3 {
            margin-bottom: 12px;
        }

        .step-card p {
            color: #64748b;
            line-height: 1.7;
        }

        .notice {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 12px;
            padding: 30px;
            max-width: 850px;
            margin: auto;
            text-align: center;
        }

        .notice h2 {
            color: #115e59;
            margin-bottom: 12px;
        }

        .notice p {
            line-height: 1.8;
            color: #475569;
        }

        footer {
            background: #0f2927;
            color: white;
            text-align: center;
            padding: 28px 15px;
            line-height: 1.8;
        }

        @media(max-width: 700px) {
            header {
                padding: 18px 5%;
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                margin: 0 8px;
                font-size: 14px;
            }

            .hero {
                padding: 60px 7%;
            }

            .hero h1 {
                font-size: 35px;
            }

            .hero-info {
                max-width: 100%;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">GateGuard</div>

    <nav>
        <a href="#home">Home</a>
        <a href="#how-it-works">How It Works</a>
        <a href="#security">Security</a>
    </nav>
</header>

<div class="hero" id="home">

    <div class="hero-content">
        <h1>Welcome to the School Visitor Portal</h1>

        <p>
            Welcome! GateGuard provides a convenient and secure
            way to register your school visit. Submit your visitor
            information online and receive a QR visitor pass
            for verification at the school entrance.
        </p>

        <a href="{{ route('visitors.create') }}" class="primary-button">
            Register as Visitor →
        </a>
    </div>

    <div class="hero-info">
        <h3>Before Visiting</h3>

        <p>✓ Complete the online visitor registration.</p>
        <p>✓ Wait for administrator approval.</p>
        <p>✓ Keep your QR visitor pass private.</p>
        <p>✓ Present your QR code to the security guard.</p>
    </div>

</div>

<section id="how-it-works">

    <div class="section-heading">
        <h2>How Visitor Registration Works</h2>
        <p>Follow these simple steps before visiting the school.</p>
    </div>

    <div class="steps">

        <div class="step-card">
            <div class="step-number">1</div>
            <h3>Register Online</h3>
            <p>
                Complete the visitor registration form with
                your personal information and purpose of visit.
            </p>
        </div>

        <div class="step-card">
            <div class="step-number">2</div>
            <h3>Wait for Approval</h3>
            <p>
                Your registration and visitor pass must be
                reviewed and approved by authorized school personnel.
            </p>
        </div>

        <div class="step-card">
            <div class="step-number">3</div>
            <h3>Receive Your QR Pass</h3>
            <p>
                Keep your generated QR visitor pass available
                for presentation at the school entrance.
            </p>
        </div>

        <div class="step-card">
            <div class="step-number">4</div>
            <h3>Verify at the Gate</h3>
            <p>
                Present your QR code to the security guard
                for verification before entering the school.
            </p>
        </div>

    </div>

</section>

<section id="security">
    <div class="notice">
        <h2>Your Safety Matters</h2>

        <p>
            GateGuard supports school visitor monitoring
            through registration, administrator approval,
            QR pass verification, and access logging.
            All entry decisions remain subject to school
            security procedures and authorized personnel.
        </p>
    </div>
</section>

<footer>
    <h3>GateGuard</h3>
    <p>School Visitor Management System</p>
    <p>Secure Access. Safer School Environment.</p>
    <p>&copy; {{ date('Y') }} GateGuard. All rights reserved.</p>
</footer>

</body>
</html>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GateGuard | Visitor Registration</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 720px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 20px #0000000d;
        }

        h1 {
            color: #12305a;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .field {
            margin-bottom: 17px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 15px;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .privacy {
            padding: 17px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin-top: 10px;
        }

        .consent {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin-top: 15px;
        }

        .consent input {
            width: auto;
            margin-top: 3px;
        }

        .consent label {
            font-weight: normal;
            line-height: 1.5;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 22px;
            background: #12305a;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1e477e;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
            margin-top: 5px;
        }

        .required {
            color: #dc2626;
        }

        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <h1>GateGuard</h1>

    <p class="subtitle">
        School Visitor Registration
    </p>

    <h2>Visitor Information</h2>

    <p>Please complete the form before visiting the school.</p>

    @if ($errors->any())
        <div class="error">
            Please correct the following:
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('visitors.store') }}">
        @csrf

        <div class="form-grid">

            <div class="field full">
                <label for="full_name">
                    Full Name <span class="required">*</span>
                </label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="{{ old('full_name') }}"
                    maxlength="150"
                    required
                >
            </div>

            <div class="field">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                >
            </div>

            <div class="field">
                <label for="phone">Phone Number</label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    maxlength="30"
                >
            </div>

            <div class="field full">
                <label for="organization">Organization / Company</label>
                <input
                    type="text"
                    id="organization"
                    name="organization"
                    value="{{ old('organization') }}"
                >
            </div>

            <div class="field full">
                <label for="purpose">
                    Purpose of Visit <span class="required">*</span>
                </label>
                <textarea
                    id="purpose"
                    name="purpose"
                    maxlength="255"
                    required
                >{{ old('purpose') }}</textarea>
            </div>

            <div class="field full">
                <label for="person_to_visit">
                    Person to Visit
                </label>
                <input
                    type="text"
                    id="person_to_visit"
                    name="person_to_visit"
                    value="{{ old('person_to_visit') }}"
                >
            </div>

            <div class="field full">
                <label for="visit_date">
                    Visit Date <span class="required">*</span>
                </label>
                <input
                    type="date"
                    id="visit_date"
                    name="visit_date"
                    value="{{ old('visit_date') }}"
                    min="{{ now()->toDateString() }}"
                    required
                >
            </div>

        </div>

        <div class="privacy">
            <h3>Privacy Notice</h3>

            <p>
                GateGuard collects the information you provide for
                visitor registration, school gate access verification,
                and visit record management.
            </p>

            <p>
                Your information will be handled by authorized school
                personnel for legitimate school security and visitor
                management purposes, subject to the school's approved
                privacy policy.
            </p>

            <div class="consent">
                <input
                    type="checkbox"
                    id="privacy_consent"
                    name="privacy_consent"
                    value="1"
                    required
                    {{ old('privacy_consent') ? 'checked' : '' }}
                >

                <label for="privacy_consent">
                    I have read the privacy notice and consent to the
                    collection and processing of my information for
                    visitor registration and school access management.
                    <span class="required">*</span>
                </label>
            </div>
        </div>

        <button type="submit">
            Submit Visitor Registration
        </button>

    </form>

</div>

</body>
</html>

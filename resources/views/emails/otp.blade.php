<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            margin: auto;
        }
        .otp-box {
            background: #f0f9ff;
            border: 2px dashed #3b82f6;
            border-radius: 8px;
            text-align: center;
            padding: 20px;
            margin: 20px 0;
        }
        .otp-code {
            font-size: 36px;
            font-weight: bold;
            color: #1d4ed8;
            letter-spacing: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>OTP Verification</h2>
        <p>Hello! Use the OTP below to verify your account.</p>

        <div class="otp-box">
            {{-- ✅ $otp comes from OtpMail class --}}
            <div class="otp-code">{{ $otp }}</div>
        </div>

        <p>This OTP is valid for <strong>10 minutes</strong>.</p>
        <p>If you did not request this, please ignore this email.</p>
    </div>
</body>
</html>
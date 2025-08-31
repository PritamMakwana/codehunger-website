<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification - {{ $title }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            width: 100%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
        }

        /* Header styling */
        .header {
            background: linear-gradient(135deg, #4b6cb7 0%, #182848 100%);
            padding: 35px 30px;
            text-align: center;
            color: white;
            position: relative;
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .logo {
            background: rgba(255, 255, 255, 0.15);
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            backdrop-filter: blur(5px);
        }

        .brand {
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .tagline {
            font-size: 16px;
            font-weight: 300;
            opacity: 0.9;
            margin-top: 5px;
            letter-spacing: 0.5px;
        }

        .header h1 {
            font-size: 32px;
            margin-top: 25px;
            font-weight: 600;
        }

        /* Content styling */
        .content {
            padding: 40px;
            color: #333;
        }

        .welcome {
            font-size: 18px;
            margin-bottom: 25px;
            line-height: 1.6;
            color: #444;
        }

        .otp-card {
            background: linear-gradient(to bottom right, #f8f9ff, #f0f5ff);
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
            border: 1px solid #e0e7ff;
            box-shadow: 0 8px 20px rgba(91, 107, 174, 0.1);
        }

        .otp-title {
            font-size: 20px;
            color: #4a6b8d;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .otp-display {
            background: white;
            border-radius: 12px;
            padding: 25px 20px;
            margin: 20px auto;
            max-width: 100%;
            border: 1px solid #dde7ff;
            box-shadow: 0 5px 15px rgba(91, 107, 174, 0.1);
        }

        .otp-code {
            font-size: 42px;
            font-weight: 700;
            letter-spacing: 8px;
            color: #2a5bd7;
            padding: 5px 0;
            font-family: 'Courier New', monospace;
        }

        .validity-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: #e8f5e9;
            padding: 18px;
            border-radius: 12px;
            margin: 25px 0;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
            color: #2e7d32;
            font-size: 17px;
        }

        .validity-icon {
            font-size: 22px;
        }

        .note-box {
            background: #fff8e1;
            padding: 20px;
            border-radius: 12px;
            margin: 30px 0;
            font-size: 16px;
            color: #5d4037;
            line-height: 1.6;
            border-left: 4px solid #ffc107;
        }

        .note-box strong {
            color: #e65100;
        }

        .security-note {
            font-size: 15px;
            color: #777;
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #eee;
            line-height: 1.6;
            font-style: italic;
        }

        /* Footer styling */
        .footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            color: #666;
            font-size: 15px;
            border-top: 1px solid #eee;
        }

        .support-title {
            font-size: 18px;
            font-weight: 600;
            color: #444;
            margin-bottom: 15px;
        }

        .contact-info {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #555;
        }

        .contact-icon {
            color: #4b6cb7;
            font-size: 18px;
        }

        .copyright {
            margin-top: 25px;
            color: #888;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        /* Responsive design */
        @media (max-width: 650px) {
            .content {
                padding: 30px 20px;
            }

            .otp-code {
                font-size: 32px;
                letter-spacing: 5px;
            }

            .header h1 {
                font-size: 26px;
            }

            .brand {
                font-size: 26px;
            }

            .contact-info {
                flex-direction: column;
                gap: 15px;
            }
        }

        /* Animation */
        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.02);
            }

            100% {
                transform: scale(1);
            }
        }

        .otp-card {
            animation: pulse 3s ease-in-out infinite;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo-container">
                <div>
                    <div class="brand">{{ $title }}</div>
                    <div class="tagline">Precision Estimates for Digital Solutions</div>
                </div>
            </div>
            <h1>OTP Verification</h1>
        </div>

        <div class="content">
            <p class="welcome">
                Hello there,<br><br>
                We received a request to access your {{ $title }} .
                Please use the following One-Time Password (OTP) to verify your identity.
            </p>

            <div class="otp-card">
                <div class="otp-title">Your Verification Code</div>

                <div class="otp-display">
                    <div class="otp-code">{{ $otp }}</div>
                </div>

                <div class="validity-container">
                    <span class="validity-icon"><i class="fas fa-clock"></i></span>
                    <span>This code is valid for <strong>30 minutes</strong></span>
                </div>
            </div>
            <p class="security-note">
                If you didn't request this OTP, please disregard this email or contact our support team immediately.
            </p>
        </div>

    </div>
</body>

</html>

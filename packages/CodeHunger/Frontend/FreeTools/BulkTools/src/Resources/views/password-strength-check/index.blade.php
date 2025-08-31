@extends('layouts.app')
@inject('adService', 'App\Services\AdService')
@push('styles')
    <style>
        .calculator-container {
            max-width: 600px;
            margin: auto;
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .calculator-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .calculator-form label {
            font-weight: bold;
        }

        .calculator-form .form-control,
        .calculator-form .btn {
            margin-bottom: 10px;
        }

        .calculator-results {
            text-align: center;
            margin-top: 20px;
        }

        .calculator-results h2 {
            display: inline;
            margin-right: 5px;
        }

        .calculator-results p {
            margin-top: -10px;
        }

        .section-title {
            text-align: center;
            max-width: 50%;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 55px;
        }

        @media only screen and (max-width: 500px) {
            .section-title {
                max-width: 100%;
            }
        }

        .section-title .sub-title {
            color: #dc133b;
            display: block;
            text-transform: uppercase;
            margin-bottom: 8px;
            font-size: 15px;
            font-weight: 600;
        }

        .single-featured-box {
            height: 85%;
            text-align: center;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f8f9fa;
        }

        .single-featured-box .icon-placeholder {
            font-size: 50px;
            color: #dc133b;
            margin-bottom: 10px;
        }

        .strength-bar {
            height: 10px;
            width: 100%;
            background-color: #ddd;
            border-radius: 5px;
            overflow: hidden;
            margin-top: 10px;
        }

        .strength-bar div {
            height: 100%;
            transition: width 0.5s;
        }

        .strength-bar .weak {
            width: 25%;
            background-color: #ff4d4d;
        }

        .strength-bar .medium {
            width: 50%;
            background-color: #ffcc00;
        }

        .strength-bar .strong {
            width: 75%;
            background-color: #66cc66;
        }

        .strength-bar .very-strong {
            width: 100%;
            background-color: #4caf50;
        }

        .generated-passwords {
            margin-top: 20px;
        }

        .generated-passwords .password-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            padding: 10px;
            background-color: #f1f1f1;
            border-radius: 5px;
        }

        .generated-passwords .password-item span {
            flex-grow: 1;
        }

        .generated-passwords .password-item button {
            margin-left: 10px;
        }
    </style>
@endpush

@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Password Strength Checker</h1>
        <p>Check the strength of your password and generate a strong password with our free online tool. Ensure your
            passwords are secure and protect your accounts from unauthorized access.</p>
    </div>
    @include('components.ads.default_tools_ads')

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="calculator-container">
                    <h1 class="calculator-header">Password Strength Checker</h1>
                    <div id="directives" class="calculator-form">
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input class="form-control" id="password" name="password" type="password"
                                oninput="checkPasswordStrength()" />
                        </div>

                        <div class="strength-bar">
                            <div id="strength-bar-fill"></div>
                        </div>

                        <button type="button" class="btn btn-danger w-100 mt-3" onclick="generatePassword()">Generate
                            Strong Password</button>
                    </div>
                </div>
                <div class="calculator-results">
                    <h2>Strength: <span id="password-strength">N/A</span></h2>
                    <p id="password-tips" class="mt-3"></p>
                </div>
                <div class="generated-passwords" id="generated-passwords"></div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="card">
                    <div class="card-header d-flex justify-content-center mb-1">
                        <h3 class="my-1 ">Benefits of Strong Passwords</h3>
                    </div>
                    <div class="m-3">
                        <h6><strong>Security: </strong></h6>
                        <p>Strong passwords help protect your accounts from unauthorized access and potential breaches.</p>
                        <h6><strong>Peace of Mind: </strong></h6>
                        <p>Knowing your passwords are strong and secure gives you peace of mind and reduces the risk of
                            identity theft.</p>
                        <h6><strong>Compliance: </strong></h6>
                        <p>Using strong passwords helps you comply with security policies and regulations.</p>
                        <h6><strong>Convenience: </strong></h6>
                        <p>Generate strong passwords easily and ensure your accounts are protected without the hassle of
                            coming up with complex passwords yourself.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')

    @push('scripts')
        @include('bulk-tools::password-strength-check.schema-js')
        <script>
            function checkPasswordStrength() {
                const password = $('#password').val();
                let strength = 0;
                let tips = '';

                if (password.length >= 8) strength++;
                if (password.match(/[a-z]/)) strength++;
                if (password.match(/[A-Z]/)) strength++;
                if (password.match(/[0-9]/)) strength++;
                if (password.match(/[^a-zA-Z0-9]/)) strength++;

                let strengthText = '';
                let strengthClass = '';

                switch (strength) {
                    case 1:
                    case 2:
                        strengthText = 'Weak';
                        strengthClass = 'weak';
                        tips = 'Consider adding more characters, numbers, and special symbols.';
                        break;
                    case 3:
                        strengthText = 'Medium';
                        strengthClass = 'medium';
                        tips = 'Consider adding more characters and special symbols.';
                        break;
                    case 4:
                        strengthText = 'Strong';
                        strengthClass = 'strong';
                        tips = 'Your password is strong, but you can make it even stronger.';
                        break;
                    case 5:
                        strengthText = 'Very Strong';
                        strengthClass = 'very-strong';
                        tips = 'Your password is very strong.';
                        break;
                    default:
                        strengthText = 'N/A';
                        strengthClass = '';
                        tips = '';
                        break;
                }

                $('#password-strength').text(strengthText);
                $('#password-tips').text(tips);
                $('#strength-bar-fill').attr('class', strengthClass);
            }

            function generatePassword() {
                const length = 12;
                const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+~`|}{[]:;?><,./-=";
        let password = "";
        for (let i = 0, n = charset.length; i < length; ++i) {
            password += charset.charAt(Math.floor(Math.random() * n));
        }
        $('#password').val(password);
        checkPasswordStrength();
        addGeneratedPassword(password);
    }

    function addGeneratedPassword(password) {
        const passwordItem = `
                            <div class="password-item">
                                <span>${password}</span>
                                <button class="btn btn-secondary btn-sm" onclick="copyToClipboard('${password}')">Copy</button>
                            </div>
                        `;
                $('#generated-passwords').append(passwordItem);
            }

            function copyToClipboard(password) {
                navigator.clipboard.writeText(password).then(() => {
                    alert('Password copied to clipboard');
                });
            }
        </script>
    @endpush
@endsection

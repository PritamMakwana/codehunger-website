{{-- <!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UPI</title>
    <link href="https://cdn.iconscout.com/icon/free/png-512/free-upi-2085056-1747946.png?f=webp&w=256" rel="icon"
        type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <div class="d-flex flex-column justify-content-center align-items-center mt-5">
        <h4 class="m-3 p-3 bg-warning">You are paying {{$amount}} ₹ to {{$upi}}</h4>
        {!! $qrCode !!}
        </br>
        <img src="https://cdn.zeebiz.com/sites/default/files/2024/01/03/274966-upigpay.jpg?im=FitAndFill=(1200,900)"
            alt="upi" style="height: 220px;width:300px;">

        <a href="upi://pay?pa={{$upi}}&am={{$amount}}&cu=INR" id="__UPI_BUTTON__" class="btn btn-primary mx-5 my-2">Pay
            Now</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</body>

</html> --}}

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UPI Payment</title>
    <link href="{{asset('assets/image/freetool/upi/UPI_logo.svg.png')}}" rel="icon" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6c63ff;
            --secondary-color: #f8f9fa;
            --success-color: #28a745;
        }

        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .payment-container {
            max-width: 500px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .payment-header {
            text-align: center;
            margin-bottom: 1.5rem;
            color: var(--primary-color);
        }

        .payment-amount {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2c3e50;
        }

        .payment-details {
            background: var(--secondary-color);
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.8rem;
        }

        .detail-label {
            color: #6c757d;
            font-weight: 500;
        }

        .detail-value {
            font-weight: 600;
            color: #343a40;
        }

        .qr-container {
            text-align: center;
            margin: 1.5rem 0;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }

        .qr-instruction {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 0.5rem;
        }

        .btn-pay {
            background-color: var(--primary-color);
            border: none;
            padding: 0.8rem;
            font-size: 1.1rem;
            font-weight: 600;
            width: 100%;
            margin-top: 1rem;
            transition: all 0.3s;
        }

        .btn-pay:hover {
            background-color: #5a52d6;
            transform: translateY(-2px);
        }

        .payment-methods {
            margin-top: 2rem;
        }

        .method-title {
            font-size: 0.9rem;
            color: #6c757d;
            text-align: center;
            margin-bottom: 1rem;
        }

        .method-icons {
            display: flex;
            justify-content: center;
            gap: 1rem;
        }

        .method-icon {
            height: 30px;
            border-radius: 6px;
        }

        .security-note {
            font-size: 0.8rem;
            color: #6c757d;
            text-align: center;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #e9ecef;
        }

        .upi-logo {
            height: 50px;
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="payment-container">
            <div class="payment-header">
                <img src="{{asset('assets/image/freetool/upi/UPI_logo.svg.png')}}" alt="UPI Logo" class="upi-logo">
                <!-- <h2>UPI Payment</h2> -->
            </div>

            <div class="text-center mb-4">
                <div class="payment-amount">₹{{$amount}}</div>
                <div class="text-muted">to {{$upi}}</div>
            </div>

            <div class="payment-details">
                <div class="detail-row">
                    <span class="detail-label">Recipient UPI ID:</span>
                    <span class="detail-value">{{$upi}}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Amount:</span>
                    <span class="detail-value">₹{{$amount}}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Currency:</span>
                    <span class="detail-value">INR</span>
                </div>
            </div>

            <div class="qr-container">
                {!! $qrCode !!}
                <div class="qr-instruction">Scan this QR code with any UPI app to pay</div>
            </div>

            {{-- <a href="upi://pay?pa={{$upi}}&am={{$amount}}&cu=INR" id="__UPI_BUTTON__" class="btn btn-primary btn-pay">
                Pay Now with UPI
            </a> --}}

            <div class="payment-methods">
                <div class="method-title">Supported UPI Apps</div>
                <div class="method-icons">
                    <img src="{{asset('assets/image/freetool/upi/Google_Pay_Logo.svg.png')}}" alt="Google Pay" class="method-icon">
                    <img src="{{asset('assets/image/freetool/upi/PhonePe_Logo.svg.png')}}" alt="PhonePe" class="method-icon">
                    <img src="{{asset('assets/image/freetool/upi/Paytm_logo.png')}}" alt="Paytm" class="method-icon">
                    <img src="{{asset('assets/image/freetool/upi/BHIM_SVG_Logo.svg.png')}}" alt="BHIM" class="method-icon">
                </div>
            </div>

            <div class="security-note">
                <i class="bi bi-shield-lock"></i> This is a secure payment page. Do not share your UPI PIN with anyone.
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // // Add animation to payment button
        // document.getElementById('__UPI_BUTTON__').addEventListener('mouseover', function() {
        //     this.style.boxShadow = '0 4px 15px rgba(108, 99, 255, 0.4)';
        // });

        // document.getElementById('__UPI_BUTTON__').addEventListener('mouseout', function() {
        //     this.style.boxShadow = 'none';
        // });

        // // Add click confirmation
        // document.getElementById('__UPI_BUTTON__').addEventListener('click', function() {
        //     console.log('Redirecting to UPI app...');
        // });
    </script>
</body>

</html>

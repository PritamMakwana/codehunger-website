<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Admin">
    <meta name="author" content="CodeHunger Pvt Ltd.">
    <link rel="preconnect" href="https://fonts.gstatic.com">

    <link rel="icon" type="image/x-icon" href="https://www.codehunger.in/assets/image/logo.png">

    <meta name="csrf_token" content="{{ csrf_token() }}">

    <title>Login | CodeHunger Pvt Ltd</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/login/css/app.css') }}" />
    <link rel="stylesheet" href="{{ asset('assetsAdmin/login/css/custom.css') }}" />
    <!-- Notyf Notifications -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body data-theme="colored" data-layout="fluid" data-sidebar-position="left" data-sidebar-layout="default">
    <section class="vh-100">
        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col col-xl-10">
                    <div class="card br-1">
                        <div class="row g-0">
                            <div class="col-md-6 col-lg-5 d-none d-md-block">

                                <img src="https://www.codehunger.in/assets/image/it-service1.webp" alt="Login form"
                                    class="img-fluid br-all" />

                            </div>
                            <div class="col-md-6 col-lg-7 d-flex align-items-center">
                                <div class="card-body p-4 p-lg-5 text-black">
                                    <img src="https://www.codehunger.in/assets/image/logo.png" alt="logo"
                                        class="img-fluid mb-3" />
                                    <div class="d-flex align-items-center mb-3 pb-1">
                                        <i class="fas fa-cubes fa-2x me-3 cube-color"></i>

                                        <span class="h1 fw-bold mb-0">Admin</span>

                                    </div>
                                    <h5 class="fw-normal mb-3 pb-3 ls-1">
                                        Sign in to your account
                                    </h5>
                                    <div class="form-outline mb-4">
                                        <label class="form-label" for="form2Example17">Email address</label>
                                        <input type="email" placeholder="Enter your email address" id="email"
                                            type="email" class="form-control form-control-lg emailBox" name="email"
                                            required autocomplete="email" autofocus />
                                        <small id="emailHelp" class="form-text text-muted">Note: The OTP takes 50 to 60
                                            seconds to arrive</small>
                                        @error('errorMessage')
                                            <span class="invalid-feedback-login" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="pt-1 mb-4">

                                        <button disabled class="btn btn-primary btn-lg btn-block send-otp"
                                            type="button">
                                            Send OTP
                                        </button>
                                    </div>
                                    <div id="otpForm" class="otpForm" style="display: none">
                                        <div class="form-outline mb-4">
                                            <label class="form-label" for="form2Example27">OTP</label>
                                            <input
                                                class="form-control form-control-lg @error('otp') is-invalid @enderror"
                                                type="text" placeholder="Enter the OTP sent to your email"
                                                name="otp" id="otp" required />
                                            @error('otp')
                                                <span class="invalid-feedback-login" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="pt-1 mb-4">
                                            <button class="btn btn-primary btn-lg btn-block verify-otp" type="button">
                                                Sign in
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script>
        window.notyf = new Notyf({
            duration: 10000,
            ripple: true,
            dismissible: false,
            position: {
                x: "right",
                y: "top"
            }
        });

        localStorage.clear();
        $("body").on("change", ".emailBox", function(e) {
            $('.send-otp').attr('disabled', false);
        });
        $(document).on("click", ".send-otp", function() {
            $('.send-otp').attr('disabled', true);
            var email = document.getElementById("email").value;
            var url = "{{ route('sendOtp') }}";
            $.ajax({
                type: "POST",
                url: url,
                data: {
                    _token: "{{ csrf_token() }}",
                    email: email,
                },
                success: function(data) {
                    notyf.success(data);
                    $('#otpForm').css('display', 'block');
                    $('.send-otp').attr('disabled', false);
                },
                error: function(data) {
                    console.log(data);
                    notyf.error(data.responseText);
                    $('.send-otp').attr('disabled', false);
                },
            });
        });
        $(document).on("click", ".verify-otp", function() {
            $('.verify-otp').attr('disabled', true);
            var email = document.getElementById("email").value;
            var otp = document.getElementById("otp").value;
            var url = "{{ route('verifyOtp') }}";
            $.ajax({
                type: "POST",
                url: url,
                data: {
                    _token: "{{ csrf_token() }}",
                    email: email,
                    otp: otp,
                },
                success: function(data) {
                    notyf.success('Login successful');
                    window.location.replace(data.redirection);
                    $('.verify-otp').attr('disabled', false);
                },
                error: function(data) {
                    console.log(data);
                    notyf.error(data.responseText);
                    $('.verify-otp').attr('disabled', false);
                },
            });
        });
    </script>
</body>

</html>

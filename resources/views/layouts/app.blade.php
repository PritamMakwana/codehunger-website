<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- <meta name="google-site-verification" content="fTSUXYRXMRwPyDZ_Ap6P5cOeAaKzzF32QSTMy1Y0tPo" /> -->
    {!! SEO::generate() !!}

    @stack('seo')

    @include('assets.header-css')
    <link rel="icon" type="assets/image/png" href="{{ asset('assets/image/favicon.webp') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    @stack('styles')

    <!-- Clarity -->
    <script type="text/javascript">
        (function(c, l, a, r, i, t, y) {
            c[a] = c[a] || function() {
                (c[a].q = c[a].q || []).push(arguments)
            };
            t = l.createElement(r);
            t.async = 1;
            t.src = "https://www.clarity.ms/tag/" + i;
            y = l.getElementsByTagName(r)[0];
            y.parentNode.insertBefore(t, y);
        })(window, document, "clarity", "script", "izk5rlkhzg");
    </script>
    <!----------------------------------------------------------------->

    <!-- Google tag 4 (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-NSGLK3L59B"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-NSGLK3L59B');
    </script>
    <!---------------------------------------------------------------->

    <!-- Google tag (gtag.js) by chirag-->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-11409727116"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'AW-11409727116');
    </script>
</head>

<body>

    @include('layouts.header')

    @yield('content')


    <div class="go-top"><i class="fas fa-chevron-up"></i></div>
    @include('layouts.footer')
</body>
@include('assets.footer-js')
@include('layouts.js')
@stack('scripts')
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
<a rel="nofollow"
    href="https://api.whatsapp.com/send?phone=919470759951&text=Hello there,I am looking for one of your service."
    class="float" target="_blank" aria-label="Chat with us on WhatsApp">
    <i class="fa fa-whatsapp my-float"></i>
</a>

</html>

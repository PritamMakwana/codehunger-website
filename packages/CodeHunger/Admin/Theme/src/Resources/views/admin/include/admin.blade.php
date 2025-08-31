<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>@yield('title') | {{ config('app.name', 'Admin') }}</title>

    <meta name="description" content="" />
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon"
        href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAMAAABEpIrGAAAAXVBMVEVHcEyTbWUsKiofHR0aGRkVFRUVFBQFBAQTEBAYFRQbGBgkIiI3LisAAAEeGxshICBJODUZFxZpIhNoHAuWNyS+Ox+8MxS/PyW/QCa7MhLBRy/MalfBRi7EUDrIWkNDvmbxAAAAH3RSTlMADVOPst7p//XYwW46/6SZIOPs/pfw/82q/3IjhVk0w2QZowAAAPVJREFUeAGlz4GORDAQBuApKJhl725aU7ve/zGPzi7lMskl+5FIM7/fgJTJ8qKsrK3Lpi3yrjdw0pUWD3a76j4Zr9Ptbm9DUa2zCLu9vEFcz1X2OrZ4DozxFRxgd0MJnOY5JEpMAnU8NJDqJZDU2RFOKnwHRtmnhQuzgo1sjBkojBWg6aTgDppCAgVo7hIYQGMl0OkB+2kAhR74+o5+QEMu8qCZOAYINEECzoBilgAH0NA/v8EPuDD+qIiecPJ0TLLY4l7SjtmztKY/wvRY5JXgmR0fncG9I3w8mGbYLSQjIZHL0oF4I0NmCvDHHCZP65z8FI7yX1mzGKFoi7UWAAAAAElFTkSuQmCC" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assetsAdmin/vendor/css/theme-default.css') }}"
        class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <link rel="stylesheet" href="{{ asset('assetsAdmin/vendor/libs/apex-charts/apex-charts.css') }}" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="{{ asset('assetsAdmin/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/config.js') }}"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <!-- Datatable  -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- for yaraja features DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap5.min.css">
    <!-- end for yaraja features DataTables CSS -->

    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- quill editor use for product description -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />



    @stack('styles')
    <style>
        /* datatable */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0px 0px;
        }

        div.dataTables_wrapper div.dataTables_length select {
            width: 80px;
        }

        /* end datatable */
        .swal2-container {
            z-index: 9999 !important;
        }
    </style>
</head>

<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar ">
    <div class="layout-container">
        <!-- Menu -->
        @include('theme::admin.include.sidebar')
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
            <!-- Navbar -->
            @include('theme::admin.include.navbar')
            <!-- / Navbar -->
            <!-- Content wrapper -->
            <div class="content-wrapper">
                <!-- Content -->
                @yield('content')
                <!-- Footer -->
                @include('theme::admin.include.footer')
                <!-- / Footer -->
                <div class="content-backdrop fade"></div>
            </div>
            <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
</div>
<!-- / Layout wrapper -->


<!-- Core JS -->
<!-- build:js assets/vendor/js/core.js -->
<script src="{{ asset('assetsAdmin/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('assetsAdmin/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('assetsAdmin/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('assetsAdmin/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

<script src="{{ asset('assetsAdmin/vendor/js/menu.js') }}"></script>
<!-- endbuild -->

<!-- Vendors JS -->
<script src="{{ asset('assetsAdmin/vendor/libs/apex-charts/apexcharts.js') }}"></script>

<!-- Main JS -->
<script src="{{ asset('assetsAdmin/js/main.js') }}"></script>

<!-- Page JS -->
<script src="{{ asset('assetsAdmin/js/dashboards-analytics.js') }}"></script>
<script src="{{ asset('assetsAdmin/js/form-basic-inputs.js') }}"></script>

<!-- Place this tag in your head or just before your close body tag. -->

</script>
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>

<!-- Datatable -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- for yaraja features DataTables CSS -->
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap5.min.js"></script>
<!-- end for yaraja features DataTables CSS -->

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- quill editor use for product description  -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

@stack('scripts')
<script>
    $(document).ready(function() {
        $('.table-datatable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            responsive: true,
        });
    });
</script>

@if (Session::has('success'))
    <script>
        toastr.success(" {{ Session::get('success') }} ");
    </script>
@endif
@if (Session::has('message'))
    <script>
        toastr.success(" {{ Session::get('message') }} ");
    </script>
@endif
@if (Session::has('error'))
    <script>
        toastr.error(" {{ Session::get('error') }} ");
    </script>
@endif
@if (Session::has('info'))
    <script>
        toastr.info(" {{ Session::get('info') }} ");
    </script>
@endif
@if (Session::has('warning'))
    <script>
        toastr.warning(" {{ Session::get('warning') }} ");
    </script>
@endif

</body>

</html>

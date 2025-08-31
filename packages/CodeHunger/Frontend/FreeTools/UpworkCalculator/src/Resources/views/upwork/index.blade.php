@extends('layouts.app')
@inject('adService', 'App\Services\AdService')
@push('styles')
    <style>
        .calculator {
            /* max-width: 400px;
                                        margin: auto;*/
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .calculator input {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .result {
            font-size: 1.2em;
            margin-top: 20px;
        }

        .result span {
            font-weight: bold;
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

        /* steps */
        .single-featured-box {
            height: 85%;
        }

        /* end steps */
        .card {
            border: 1px solid #e3e6f0;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Upwork Fee Calculator: Accurately Estimate Client Fees & Freelancer Costs</h1>
        <p>Plan your Upwork projects with confidence using our free fee calculator. Whether you're a client budgeting for a
            project or a freelancer calculating your net earnings, our tool helps you understand Upwork's service fees for
            fixed-price and hourly contracts, including client payment processing fees.</p>
    </div>

    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Comprehensive Upwork Fee Calculator for Client Fees</h1>
                <p>Calculate all Upwork transaction costs including:</p>

                <h5>Client Payment Fees</h5>
                <p>Estimate the total cost for clients including Upwork's payment processing fees.</p>

                <h5>Freelancer Earnings Calculator</h5>
                <p>Calculate your net earnings after Upwork's service fees (20%/10%/5% sliding scale).</p>

                <h5>Contract Type Comparison</h5>
                <p>Compare costs between fixed-price and hourly contracts.</p>

                <div class="example-calculation my-3">
                    <h5>Example Calculation for $100 Fixed-Price Project:</h5>
                    <ul class="list-unstyled">
                        <li><strong>Client Pays:</strong> $100 + 3% processing fee = $103</li>
                        <li><strong>Upwork Fee (20% for first $500):</strong> $20</li>
                        <li><strong>Freelancer Receives:</strong> $80</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 d-flex justify-content-end my-2">
                <img src="{{ asset('assets/image/freetool/upwork/upwork-banner.jpg') }}"
                    alt="Upwork Fee Calculator for Clients and Freelancers">
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Upwork Fee Calculator for Client Fees</h3>
            </div>

            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/enter.png') }}" />
                        </div>
                        <h5>1.Enter Invoice Total </h5>
                        <p>Type your invoice amount in the "Enter your invoice total" field.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/enter.png') }}" />
                        </div>
                        <h5>2.Enter Lifetime Billings</h5>
                        <p>Enter the total amount you’ve billed this client on Upwork in the "Enter the lifetime Upwork
                            billings" field.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/number-blocks.png') }}" />
                        </div>
                        <h5>3.Calculate </h5>
                        <p> Click the "Calculate" button.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/view.png') }}" />
                        </div>
                        <h5>4.View Results:</h5>
                        <p>Check your earnings, the Upwork fee, and the fee percentage displayed below.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End Steps Area -->

    @include('components.ads.default_tools_ads')

    <div class="container my-5">
        <div class="row">

            <div class="col-lg-6 col-md-12 col-sm-12 my-1">

                <div class="card">
                    <div class="card-header">
                        <h1 class="text-center my-3">Upwork Fee Calculator</h1>
                    </div>
                    <div class="card-body">

                        <form id="calculator-form">
                            <div class="form-group">
                                <label for="invoiceTotal">Enter your invoice total:</label>
                                <input class="form-control" type="number" id="invoiceTotal" name="invoiceTotal" required>
                            </div>
                            <div class="form-group">
                                <label for="lifetimeBillings">Enter the lifetime Upwork billings for this client:</label>
                                <input class="form-control" type="number" id="lifetimeBillings" name="lifetimeBillings"
                                    required>
                            </div>
                            <button class="btn btn btn-danger my-2 col-12 " type="submit">Calculate</button>
                        </form>

                        <h4 class="mt-2">Results:</h4>
                        <p>With Upwork you’ll make: <span id="earnings">0</span></p>
                        <p>Because Upwork takes: <span id="upworkFee">0</span></p>
                        <p>Fee percentage: <span id="feePercentage">0</span>%</p>

                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="card">
                    <div class="card-header d-flex justify-content-center mb-1">
                        <h3 class="my-1">Who Benefits from Our Upwork Fee Calculator?</h3>
                    </div>
                    <div class="m-3">
                        <h6><strong>Freelancers:</strong></h6>
                        <p>Calculate your exact earnings after Upwork fees to set competitive rates.</p>

                        <h6><strong>Clients & Businesses:</strong></h6>
                        <p>Budget accurately by understanding total project costs including payment fees.</p>

                        <h6><strong>Agencies:</strong></h6>
                        <p>Estimate costs when hiring subcontractors through Upwork.</p>

                        <h6><strong>New Upwork Users:</strong></h6>
                        <p>Understand the platform's fee structure before starting projects.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @include('components.ads.default_tools_ads')

    <section class="gst-calculator-faq-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Upwork Fee Calculator</span>
                <h2>Frequently Asked Questions About Upwork Fees</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/upwork/Upwork.jpg') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Upwork Client Fees & Freelancer Costs Explained</h2>
                    <p>Get answers to common questions about calculating Upwork fees for both clients and freelancers.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How does Upwork's fee structure work for clients?
                                </a>
                                <p class="accordion-content show">Clients pay a 3% payment processing fee on all payments to
                                    freelancers. Our calculator shows the total amount clients need to pay including these
                                    fees.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What are Upwork's freelancer service fees?
                                </a>
                                <p class="accordion-content">Freelancers pay 20% for the first $500 billed with a client,
                                    10% for lifetime billings between $500.01-$10,000, and 5% for billings exceeding $10,000
                                    with a client.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Are fees different for fixed-price vs hourly contracts?
                                </a>
                                <p class="accordion-content">The percentage fees are the same, but our calculator helps you
                                    see how they apply differently to each contract type and payment structure.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How can clients reduce payment processing fees?
                                </a>
                                <p class="accordion-content">Some payment methods may have lower fees. Our calculator helps
                                    clients compare total costs across different payment options.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Why should freelancers regularly use this calculator?
                                </a>
                                <p class="accordion-content">Regular calculations help freelancers: 1) Set proper rates 2)
                                    Track earnings 3) Understand fee tiers 4) Negotiate contracts 5) Plan finances.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('pages.freetools.carousel')
@endsection

@push('scripts')
    @include('upworkcalculator::upwork.schema-js')
    <script>
        $(document).ready(function() {
            $('#calculator-form').on('submit', function(event) {
                event.preventDefault();

                $('#earnings').text(0);
                $('#upworkFee').text(0);
                $('#feePercentage').text(0);

                $.ajax({
                    url: "{{ route('upwork-data') }}",
                    method: 'POST',
                    data: {
                        invoiceTotal: $('#invoiceTotal').val(),
                        lifetimeBillings: $('#lifetimeBillings').val(),
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#earnings').text(response.earnings.toFixed(2));
                        $('#upworkFee').text(response.upworkFee.toFixed(2));
                        $('#feePercentage').text(response.feePercentage);
                    }
                });
            });
        });
    </script>
@endpush

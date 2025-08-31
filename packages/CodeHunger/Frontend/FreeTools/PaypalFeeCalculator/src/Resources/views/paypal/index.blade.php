@extends('layouts.app')
@inject('adService', 'App\Services\AdService')
@push('styles')
    <style>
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

        .card {
            border: 1px solid #e3e6f0;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }

        /* steps */
        .single-featured-box {
            height: 88%;
        }

        /* end steps */
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>PayPal Fee Calculator: Accurately Estimate Transaction Fees for Goods & Services</h1>
        <p>Our free PayPal fee calculator helps businesses, freelancers, and online sellers instantly determine PayPal's
            transaction fees for domestic and international payments. Calculate seller fees, goods & services charges, and
            currency conversion costs to optimize your pricing strategy and maximize profits.</p>
    </div>

    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>PayPal Fees Calculator</h1>
                <p>The most comprehensive free tool for calculating all PayPal transaction fees including:</p>

                <h5>Goods & Services Fee Calculator</h5>
                <p>Precisely calculate PayPal's 2.99% + fixed fee for goods and services transactions.</p>

                <h5>International Payment Fees</h5>
                <p>Estimate cross-border transaction fees and currency conversion charges for 25+ currencies.</p>

                <h5>Seller Fee Calculator</h5>
                <p>Determine exact PayPal seller fees to properly price your products and services.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 d-flex justify-content-end my-2">
                <img src="{{ asset('assets/image/freetool/paypal.jpg') }}"
                    alt="PayPal Fee Calculator for International Transactions">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the PayPal Calculator</h3>
            </div>

            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/enter.png') }}" />
                        </div>
                        <h5>1.Enter the Amount</h5>
                        <p>In the "Enter Amount" input field, type the amount of money you want to calculate the PayPal fee
                            for.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/paypal/contries.png') }}" />
                        </div>
                        <h5>2.Select Your Country</h5>
                        <p>From the "Select Country" dropdown menu, choose the country you are in. This will populate the
                            fee
                            structures specific to that country.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/choose.png') }}" />
                        </div>
                        <h5>3.Choose the Fee Type</h5>
                        <p>After selecting a country, a new dropdown will appear allowing you to select the fee type. This
                            will
                            show different fee structures available for the selected country, including percentage and fixed
                            fee
                            details.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/view.png') }}" />
                        </div>
                        <h5>4.Calculate Fees:</h5>
                        <p>Click the "Calculate" button to determine the PayPal fees. The system will use the selected fee
                            type
                            and country information to calculate the fee, how much you will receive, and how much you should
                            ask
                            for.Results will be displayed in a card format.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End Steps Area -->
    @include('components.ads.default_tools_ads')
    <div class="container my-2">
        <div class="row">
            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="card">
                    <div class="card-header">
                        <h1 class="text-center my-3">PayPal Fee Calculator</h1>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <input class="form-control form-control-lg" type="number" id="amount" name="amount"
                                placeholder="Enter Amount" required>
                        </div>
                        <div class="mb-3">
                            <select id="country" name="country" class="form-select form-select-lg"
                                onchange="chooseCountry(event)">
                                <option value="" disabled selected>Select Country</option>
                                @foreach (array_keys($feeStructures) as $country)
                                    <option value="{{ $country }}">{{ $country }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div id="type" class="mb-3">
                        </div>
                        <button class="btn btn-danger" type="button" onclick="SubmitData()">Calculate</button>
                    </div>
                    <div id="result" class="mt-3">
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="card">
                    <div class="card-header d-flex justify-content-center mb-1">
                        <h3 class="my-1">Who Benefits from Our PayPal Fee Calculator?</h3>
                    </div>
                    <div class="m-3">
                        <h6><strong>Ecommerce Sellers & Online Stores:</strong></h6>
                        <p>Calculate exact PayPal seller fees to set competitive prices that cover transaction costs.</p>

                        <h6><strong>Freelancers & Service Providers:</strong></h6>
                        <p>Determine PayPal goods & services fees to ensure proper client billing and profit margins.</p>

                        <h6><strong>International Businesses:</strong></h6>
                        <p>Estimate cross-border transaction fees and currency conversion costs for global sales.</p>

                        <h6><strong>Nonprofits & Fundraisers:</strong></h6>
                        <p>Calculate how much will be deducted from donations by PayPal transaction fees.</p>

                        <p>Whether you're processing domestic payments or international transactions, our PayPal fee
                            calculator helps you understand and plan for all transaction costs.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')

    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">PayPal Fee Calculator</span>
                <h2>Frequently Asked Questions About PayPal Transaction Fees</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/paypal/paypal-faq.png') }}"
                        alt="PayPal Fee Calculator Questions">
                </div>

                <div class="services-details-desc">
                    <h2>PayPal Seller Fees & Transaction Costs Explained</h2>
                    <p>Get answers to common questions about calculating PayPal fees for goods & services, international
                        payments, and seller transaction costs.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How accurate is this PayPal fee calculator for international transactions?
                                </a>
                                <p class="accordion-content show">Our calculator uses PayPal's current fee structure for
                                    both domestic and international transactions, including the additional 1.5% fee for
                                    cross-border payments and currency conversion costs when applicable.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Does the calculator show goods & services fees versus friends & family fees?
                                </a>
                                <p class="accordion-content">Yes, our tool specifically calculates PayPal's 2.99% + fixed
                                    fee for goods and services transactions, which is higher than personal payments. This
                                    helps sellers properly account for business transaction costs.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I calculate PayPal seller fees for different currencies?
                                </a>
                                <p class="accordion-content">Absolutely! Our calculator supports multiple currencies and
                                    automatically applies the correct fixed fee amount based on the transaction currency,
                                    making it ideal for international sellers.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How do PayPal's seller fees compare to other payment processors?
                                </a>
                                <p class="accordion-content">While our calculator focuses on PayPal fees, we note that
                                    PayPal's standard 2.99% + $0.49 (varies by currency) for domestic goods/services is
                                    competitive, though international transactions incur additional 1.5% fees.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Why should sellers regularly use a PayPal fee calculator?
                                </a>
                                <p class="accordion-content">Regular calculations help sellers: 1) Maintain proper profit
                                    margins 2) Price products accurately 3) Understand international transaction costs 4)
                                    Budget for fee expenses 5) Compare payment processing options.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('pages.freetools.carousel')

    @push('scripts')
        @include('paypalfeecalculator::paypal.schema-js')
        <script>
            function chooseCountry(event) {
                var country = event.target.value;

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: "{{ route('paypal-fee-structures') }}",
                    data: {
                        country: country
                    },
                    dataType: "json",
                    success: function(response) {
                        $('#type').empty();
                        $('#type').append('<select class="form-control my-1" id="fee_type" name="fee_type">');
                        $.each(response.data, function(key, item) {
                            $('#fee_type').append('<option value="' + key + '">' + key +
                                ' , Percentage = ' + item.percentage + ', Fixed = ' + item.fixed +
                                '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX request failed:', status, error);
                    }
                });
            }

            function SubmitData() {
                var amount = $('#amount').val();
                var country = $('#country').val();
                var fee_type = $('#fee_type').val();

                if (amount == "") {
                    alert("Please enter the amount");
                } else {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: "{{ route('paypal-submit') }}",
                        data: {
                            country: country,
                            amount: amount,
                            fee_type: fee_type
                        },
                        dataType: "json",
                        success: function(response) {
                            $('#result').html("");
                            var resultHtml = '<div class="card my-4 mx-auto p-4" style="max-width: 500px;">' +
                                '<div class="card-header text-center bg-danger text-white">' +
                                '<h3 class="card-title text-light mt-2">Results</h3>' +
                                '</div>' +
                                '<div class="card-body">' +
                                '<ul class="list-unstyled">' +
                                '<li><strong>Fee Type:</strong> ' + response.selectedFeeType + '</li>' +
                                '<li><strong>Selected Country:</strong> ' + response.selectedCountry + '</li>' +
                                '<li><strong>PayPal Fee:</strong> $' + parseFloat(response.fee).toFixed(2) +
                                '</li>' +
                                '<li><strong>You Will Receive:</strong> $' + parseFloat(response.totalAmount)
                                .toFixed(2) + '</li>' +
                                '<li><strong>You Should Ask For:</strong> $' + parseFloat(response.youPay).toFixed(
                                    2) + '</li>' +
                                '<li><strong>Original Amount:</strong> $' + parseFloat(response.amount).toFixed(2) +
                                '</li>' +
                                '<li><strong>Calculation Details:</strong></li>' +
                                '<li>Fee Structure: ' + response.percentage + '% + $' + response.fixed +
                                ' per transaction</li>' +
                                '</ul>' +
                                '</div>' +
                                '<div class="card-footer text-muted">' +
                                '<small>The amounts are calculated based on the PayPal fees of ' + response
                                .percentage + '% + $' + response.fixed + ' per transaction.</small>' +
                                '</div>' +
                                '</div>';


                            $('#result').html(resultHtml);
                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX request failed:', status, error);
                        }
                    });
                }
            }
        </script>
    @endpush
@endsection

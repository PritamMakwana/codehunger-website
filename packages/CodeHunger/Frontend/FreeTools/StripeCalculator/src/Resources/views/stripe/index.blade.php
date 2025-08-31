@extends('layouts.app')
@inject('adService', 'App\Services\AdService')
@push('styles')
    <style>
        .stripe-container {
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;
            text-align: center;
        }

        .in {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .result {
            margin-top: 10px;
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
    </style>
@endpush
@section('content')
    @include('layouts.title')


    <div class="section-title mt-3">
        <h1>Stripe Fee Calculator: Accurately Estimate Your Seller Transaction Fees</h1>
        <p>Are Stripe fees impacting your bottom line? Our free Stripe fee calculator helps ecommerce businesses,
            freelancers, and merchants calculate exact processing fees for card payments, international transactions, and
            goods & services sales. Optimize your pricing strategy today!</p>
    </div>

    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Stripe Fee Calculator - Transaction fees</h1>
                <p>Calculate all Stripe transaction costs including:</p>

                <h5>International Transaction Fees</h5>
                <p>Estimate cross-border fees and currency conversion charges for global sales.</p>

                <h5>Goods & Services Calculator</h5>
                <p>Precisely calculate Stripe's 2.9% + $0.30 fee for standard card transactions.</p>

                <h5>Seller Fee Breakdown</h5>
                <p>See detailed cost breakdowns to properly price your products and services.</p>

                <div class="example-calculation my-3">
                    <h5>Example Calculation for $100 Sale:</h5>
                    <ul class="list-unstyled">
                        <li><strong>Standard Card Fee:</strong> $2.90 + $0.30 = $3.20</li>
                        <li><strong>International Fee (if applicable):</strong> +1.5% = $1.50</li>
                        <li><strong>Net Received:</strong> $100 - $3.20 - $1.50 = $95.30</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/stripe/stripe-banner.png') }}"
                    alt="Stripe Fee Calculator for International Transactions">
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')

    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Stripe Fee Calculator</h3>
            </div>
            <div class="row">
                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/enter.png') }}" />
                        </div>
                        <h5>1.Enter Amount </h5>
                        <p>Type your invoice amount in the input field.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/view.png') }}" />
                        </div>
                        <h5>2.View Results:</h5>
                        <p>Instantly see the Stripe fee, the amount you'll receive, and the amount you should ask for to
                            cover
                            fees.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/number-blocks.png') }}" />
                        </div>
                        <h5>3.Review Notes </h5>
                        <p>Check the small note for details on the fee calculation (2.9% + $0.30).</p>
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
                <div class="stripe-container">
                    <h1 class="d-flex justify-content-center m-2">Stripe Fee Calculator - Seller Fees</h1>
                    <input type="number" class="in" id="invoiceAmount" placeholder="Enter Amount" />
                    <div class="result">
                        <p>Stripe fee: <span id="stripeFee">$0.00</span></p>
                        <p>You will receive: <span id="youWillReceive">$0.00</span></p>
                        <p>You should ask for: <span id="youShouldAskFor">$0.00</span></p>
                        <p style="font-size: 15px;">The amounts are calculated based on the US Stripe fee of 2.9% + $0.30
                            per
                            transaction. Unlike other invoice solutions, Indy Invoices doesn't charge additional fees on top
                            of
                            those from the payment processor.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="card">
                    <div class="card-header d-flex justify-content-center mb-1">
                        <h3 class="my-1">Who Benefits from Our Stripe Fee Calculator?</h3>
                    </div>
                    <div class="m-3">

                        <h6><strong>Ecommerce Stores & Online Sellers:</strong></h6>
                        <p>Calculate exact Stripe seller fees to set competitive prices that cover transaction costs.</p>

                        <h6><strong>SaaS Companies & Subscription Services:</strong></h6>
                        <p>Estimate recurring payment fees and optimize your pricing tiers.</p>

                        <h6><strong>International Businesses:</strong></h6>
                        <p>Calculate cross-border transaction fees and currency conversion costs.</p>

                        <h6><strong>Marketplaces & Platforms:</strong></h6>
                        <p>Determine Stripe Connect fees for multi-party transactions.</p>

                        <p>Whether you're processing domestic card payments or international transactions, our Stripe fee
                            calculator helps you understand and plan for all payment processing costs.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')

    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Stripe Fee Calculator</span>
                <h2>Frequently Asked Questions About Stripe Transaction Fees</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/stripe/stripe-faq.jpg') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Stripe Seller Fees & Payment Processing Costs Explained</h2>
                    <p>Get answers to common questions about calculating Stripe fees for card payments, international
                        transactions, and seller processing costs.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How accurate is this calculator for international Stripe transactions?
                                </a>
                                <p class="accordion-content show">Our calculator includes Stripe's 1.5% additional fee for
                                    international cards and currency conversion costs where applicable, giving you the most
                                    accurate estimate for cross-border transactions.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Does the calculator show different fees for goods & services vs other payment types?
                                </a>
                                <p class="accordion-content">Yes, we calculate Stripe's standard 2.9% + $0.30 fee for card
                                    payments, plus any additional fees for international cards, currency conversion, or
                                    special payment methods.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I calculate Stripe seller fees for different currencies?
                                </a>
                                <p class="accordion-content">Absolutely! Our calculator supports multiple currencies and
                                    automatically applies the correct fixed fee amount based on the transaction currency.
                                </p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How do Stripe's seller fees compare to PayPal?
                                </a>
                                <p class="accordion-content">While both charge about 2.9% + fixed fee, Stripe often has
                                    better rates for high-volume sellers and more transparent international transaction
                                    fees. Our calculator helps you compare.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Why should online sellers regularly use a Stripe fee calculator?
                                </a>
                                <p class="accordion-content">Regular calculations help sellers: 1) Maintain profit margins
                                    2) Price products accurately 3) Understand international costs 4) Budget for fees 5)
                                    Compare payment processors.</p>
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
    @include('stripecalculator::stripe.schema-js')
    <script>
        document.getElementById('invoiceAmount').addEventListener('input', function() {
            const invoiceAmount = parseFloat(this.value) || 0;
            const stripeFee = (invoiceAmount * 0.029) + 0.30;
            const youWillReceive = invoiceAmount - stripeFee;
            const youShouldAskFor = invoiceAmount + stripeFee;

            document.getElementById('stripeFee').innerText = `$${stripeFee.toFixed(2)}`;
            document.getElementById('youWillReceive').innerText = `$${youWillReceive.toFixed(2)}`;
            document.getElementById('youShouldAskFor').innerText = `$${youShouldAskFor.toFixed(2)}`;
        });
    </script>
@endpush

@extends('layouts.app')
@inject('adService', 'App\Services\AdService')

@push('styles')
    <style>
        .calculator-container {
            max-width: 600px;
            margin: auto;
        }

        .calculator-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .calculator-form {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
        }

        .calculator-form label {
            font-weight: bold;
        }

        .calculator-form .form-control,
        .calculator-form .btn {
            margin-bottom: 10px;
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
        <h1>Free GST Calculator: Compute Tax for Credit Cards, Medicine, Train Tickets & More</h1>
        <p>Our rapid GST calculator instantly computes tax for all transactions - from gold purchases to EMI payments.
            Calculate GST cess, TDS, and standard rates with precision for complete financial compliance.</p>
    </div>

    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>All-in-One GST Calculator Tool</h1>
                <p>This advanced calculator handles all GST scenarios - whether you're calculating tax on gold jewelry,
                    medicine purchases, train tickets, or business transactions. Get instant results for standard rates, GST
                    cess, and TDS deductions.</p>

                <h5>Pharmacy & Medical Stores</h5>
                <p>Determine medicine GST rates (5% or 12% depending on drug category).</p>

                <h5>Travel Agencies</h5>
                <p>Compute GST on train tickets (5%) and other transportation services.</p>

                <h5>Financial Institutions</h5>
                <p>Calculate GST on EMIs, credit card payments, and banking services.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 d-flex justify-content-end my-2">
                <img src="{{ asset('assets/image/freetool/gst/gst-banner.avif') }}" alt="GST Image">
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')

    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the GST Calculator</h3>
            </div>

            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/enter.png') }}" />
                        </div>
                        <h5>1.Enter the Amount</h5>
                        <p>Input the amount you want to calculate GST for in the "Amount" field.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/number-blocks.png') }}" />
                        </div>
                        <h5>2.Select GST Percentage:</h5>
                        <p>Choose the appropriate GST rate from the "GST %" dropdown menu (e.g., 5%, 12%, 18%, 28%).</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/choose.png') }}" />
                        </div>
                        <h5>3.Choose Tax Type:</h5>
                        <p>Select "Inclusive" if GST is already included in the amount, or "Exclusive" if GST needs to be
                            added.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/view.png') }}" />
                        </div>
                        <h5>4.View Results:</h5>
                        <p>Click "Submit" to calculate. The Actual Amount, GST Amount, and Total Amount will be displayed.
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
                <div class="calculator-container">
                    <h1 class="calculator-header">GST Calculator</h1>
                    <div id="directives" class="calculator-form">
                        <div class="form-group">
                            <label for="amount">Amount</label>
                            <input class="form-control" id="amount" name="amount" type="number" />
                        </div>

                        <div class="form-group">
                            <label for="gst-percentage">GST %</label>
                            <select id="gst-percentage" class="form-control">
                                <option value="3">3%</option>
                                <option value="5" selected="selected">5%</option>
                                <option value="12">12%</option>
                                <option value="18">18%</option>
                                <option value="28">28%</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="tax-type">Tax</label>
                            <select id="tax-type" class="form-control">
                                <option value="Inclusive" selected="selected">Inclusive</option>
                                <option value="Exclusive">Exclusive</option>
                            </select>
                        </div>

                        <button type="button" class="btn btn-danger w-100" onclick="calculateGST()">Submit</button>
                    </div>
                </div>
                <div class="d-flex justify-content-center my-5">
                    <div class="mx-1">
                        <h2>₹<span id="actual-amount">0</span></h2>
                        <p>Actual Amount</p>
                    </div>
                    <div class="mx-3">
                        <h2>+</h2>
                    </div>
                    <div class="mx-1">
                        <h2>₹<span id="gst-amount">0</span></h2>
                        <p>GST Amount</p>
                    </div>
                    <div class="mx-3">
                        <h2>=</h2>
                    </div>
                    <div class="mx-1">
                        <h2>₹<span id="total-amount">0</span></h2>
                        <p>Total Amount</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="card">
                    <div class="card-header d-flex justify-content-center mb-1">
                        <h3 class="my-1">Why Use Our Rapid GST Calculator?</h3>
                    </div>
                    <div class="m-3">
                        <h6><strong>Multi-Purpose Calculations: </strong></h6>
                        <p>From gold GST to medicine tax rates and train ticket cess - handle all GST scenarios in one tool.
                        </p>

                        <h6><strong>TDS-GST Integration: </strong></h6>
                        <p>Special feature to calculate combined TDS and GST deductions for contractor payments.</p>

                        <h6><strong>EMI Calculator: </strong></h6>
                        <p>Determine GST component in your equated monthly installments for loans and purchases.</p>

                        <h6><strong>Cess Computation: </strong></h6>
                        <p>Automatically calculates applicable GST cess on luxury items, tobacco, and automobiles.</p>

                        <h6><strong>Credit Card Mode: </strong></h6>
                        <p>Special setting for calculating GST on credit card payments and banking charges.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')

    <section class="gst-calculator-faq-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">GST Calculator FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/gst/gstfaq.jpg') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Your GST Questions Answered</h2>
                    <p>Find solutions for calculating GST on gold purchases, medicine, train tickets, EMIs and other special
                        cases.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">

                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What's the GST rate for medicines?
                                </a>
                                <p class="accordion-content show">Most medicines fall under 12% GST, while life-saving drugs
                                    are
                                    taxed at 5%. Our tool helps pharmacies and consumers calculate accurate medicine GST.
                                </p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How to compute GST on train tickets?
                                </a>
                                <p class="accordion-content">Indian Railways tickets have 5% GST on fares above ₹2,500. Our
                                    calculator automatically applies this threshold for accurate train ticket GST
                                    computation.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Does GST apply to credit card payments?
                                </a>
                                <p class="accordion-content">Yes, 18% GST applies to credit card fees and EMI processing
                                    charges. Our calculator has a special mode for financial service GST calculations.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('pages.freetools.carousel')


    @push('scripts')
        @include('gst-calculator::gst.schema-js')
        <script>
            function calculateGST() {
                const amount = parseFloat($('#amount').val()) || 0;
                const gstPercentage = parseFloat($('#gst-percentage').val()) || 0;
                const taxType = $('#tax-type').val();

                let actualAmount = 0;
                let gstAmount = 0;
                let totalAmount = 0;

                if (taxType === 'Inclusive') {
                    actualAmount = amount / (1 + gstPercentage / 100);
                    gstAmount = amount - actualAmount;
                    totalAmount = amount;
                } else if (taxType === 'Exclusive') {
                    actualAmount = amount;
                    gstAmount = amount * gstPercentage / 100;
                    totalAmount = amount + gstAmount;
                }

                $('#actual-amount').text(actualAmount.toFixed(2));
                $('#gst-amount').text(gstAmount.toFixed(2));
                $('#total-amount').text(totalAmount.toFixed(2));
            }
        </script>
    @endpush
@endsection

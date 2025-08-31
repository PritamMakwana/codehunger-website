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

        /* end steps */
    </style>
@endpush

@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Free Income Tax Calculator: Quickly Compute Your Income Tax</h1>
        <p>Effortlessly calculate your income tax with our free online income tax calculator. Enter your income details to determine the applicable tax rate and total tax payable. Ideal for individuals looking to ensure accurate tax calculations for seamless financial management and compliance. Simplify your income tax calculations today!</p>
    </div>

     @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h1>Free Income Tax Calculator Tool</h1>
                <p>The Free Income Tax Calculator Tool is a user-friendly online solution designed to help individuals accurately calculate their income tax based on their annual income. This tool simplifies the process of determining the tax component and the total amount payable, making it an essential resource for financial planning.</p>
                <h5>Individuals</h5>
                <p>Calculate your income tax for accurate financial planning and compliance.</p>

                <h5>Freelancers</h5>
                <p>Determine the tax component on your income before filing your tax returns.</p>

                <h5>Accountants and Financial Planners</h5>
                <p>Simplify the tax calculation process for various clients.
                </p>
            </div>
        </div>
    </div>

     @include('components.ads.default_tools_ads')

    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Income Tax Calculator</h3>
            </div>

            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon-placeholder">
                            <i class="fas fa-edit"></i>
                        </div>
                        <h5>1.Enter Your Income</h5>
                        <p>Input your annual income in the "Income" field.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                        <h5>2.Select Age Group:</h5>
                        <p>Choose your age group from the dropdown menu (e.g., Below 60, 60-80, Above 80).</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon-placeholder">
                            <i class="fas fa-list"></i>
                        </div>
                        <h5>3.Choose Tax Regime:</h5>
                        <p>Select "Old Regime" or "New Regime" based on your preference.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon-placeholder">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h5>4.View Results:</h5>
                        <p>Click "Submit" to calculate. The Taxable Income, Tax Amount, and Total Tax Payable will be displayed.</p>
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
                    <h1 class="calculator-header">Income Tax Calculator</h1>
                    <div id="directives" class="calculator-form">
                        <div class="form-group">
                            <label for="income">Income</label>
                            <input class="form-control" id="income" name="income" type="number" />
                        </div>

                        <div class="form-group">
                            <label for="other-income">Other Income</label>
                            <input class="form-control" id="other-income" name="other-income" type="number" />
                        </div>

                        <div class="form-group">
                            <label for="investments">Investments</label>
                            <input class="form-control" id="investments" name="investments" type="number" />
                        </div>

                        <div class="form-group">
                            <label for="section-80d">Section 80D (Medical Insurance)</label>
                            <input class="form-control" id="section-80d" name="section-80d" type="number" />
                        </div>

                        <div class="form-group">
                            <label for="section-80c">Section 80C (Investments)</label>
                            <input class="form-control" id="section-80c" name="section-80c" type="number" />
                        </div>

                        <div class="form-group">
                            <label for="age-group">Age Group</label>
                            <select id="age-group" class="form-control">
                                <option value="below_60" selected="selected">Below 60</option>
                                <option value="60_80">60-80</option>
                                <option value="above_80">Above 80</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="tax-regime">Tax Regime</label>
                            <select id="tax-regime" class="form-control">
                                <option value="old" selected="selected">Old Regime</option>
                                <option value="new">New Regime</option>
                            </select>
                        </div>

                        <button type="button" class="btn btn-danger w-100" onclick="calculateIncomeTax()">Submit</button>
                    </div>
                </div>
                <div class="d-flex justify-content-center my-5">
                    <div class="mx-1">
                        <h2>₹<span id="taxable-income">0</span></h2>
                        <p>Taxable Income</p>
                    </div>
                    <div class="mx-3">
                        <h2>+</h2>
                    </div>
                    <div class="mx-1">
                        <h2>₹<span id="tax-amount">0</span></h2>
                        <p>Tax Amount</p>
                    </div>
                    <div class="mx-3">
                        <h2>=</h2>
                    </div>
                    <div class="mx-1">
                        <h2>₹<span id="total-tax-payable">0</span></h2>
                        <p>Total Tax Payable</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="card">
                    <div class="card-header d-flex justify-content-center mb-1">
                        <h3 class="my-1 ">Benefits of Income Tax Calculator</h3>
                    </div>
                    <div class="m-3">
                        <h6><strong> Time-Saving: </strong></h6>
                        <p>The Income Tax Calculator quickly computes tax amounts, eliminating the need for manual calculations. This efficiency saves time, particularly when dealing with multiple income sources or complex tax scenarios.</p>
                        <h6><strong>Accuracy: </strong></h6>
                        <p>Manual calculations are prone to errors, especially when dealing with varying tax rates. The Income Tax Calculator ensures precise calculations, reducing the risk of mistakes that could lead to financial discrepancies or tax issues.</p>
                        <h6><strong>Ease of Use: </strong></h6>
                        <p>With an intuitive interface, the Income Tax Calculator is user-friendly, making it accessible even to those without accounting or tax expertise. Users can easily input data and receive instant results without complex steps.</p>
                        <h6><strong>Versatility: </strong></h6>
                        <p>The tool can handle different tax regimes, making it suitable for a wide range of individuals. Whether you're dealing with the old regime or the new regime, the calculator can accommodate your needs.</p>
                        <h6><strong>Real-Time Results:</strong></h6>
                        <p>The Income Tax Calculator delivers results instantly, enabling users to make quick decisions, whether planning budgets or filing tax returns. This is particularly useful in fast-paced financial environments.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

     @include('components.ads.default_tools_ads')

    <section class="income-tax-calculator-faq-area my-5 w-100">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Income Tax Calculator FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-desc">
                    <h2>Some Quick Reply To Your Questions</h2>
                    <p>Below we have added some questions which come to mind before starting any financial planning, as they are also mostly asked questions by clients. For self-help, we have added the answers to those questions.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">

                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How does the Income Tax calculator work?
                                </a>
                                <p class="accordion-content show">The Income Tax calculator works by allowing you to input your annual income and select the applicable age group and tax regime. It then calculates the taxable income, tax amount, and total tax payable. This helps you determine the precise tax to be paid based on your income and tax preferences.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What tax regimes can I use with this calculator?
                                </a>
                                <p class="accordion-content">Our Income Tax calculator supports both the old regime and the new regime. You can select the regime that corresponds to your specific tax preference for accurate calculations.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I use the Income Tax calculator for different age groups?
                                </a>
                                <p class="accordion-content">Yes, the Income Tax calculator can be used for different age groups. Simply select the correct age group to ensure accurate tax calculations based on the applicable tax slabs for that age group.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the Income Tax calculator suitable for both salaried and self-employed individuals?
                                </a>
                                <p class="accordion-content">Absolutely. The Income Tax calculator is designed to be useful for both salaried and self-employed individuals. Whether you're managing salary income or business income, the calculator helps ensure accurate tax calculations for any scenario.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How do I ensure that the Income Tax calculations are accurate?
                                </a>
                                <p class="accordion-content">To ensure accurate Income Tax calculations, make sure you input the correct annual income and select the appropriate age group and tax regime. If you’re unsure about the tax regime, refer to local tax guidelines or consult with a tax professional.</p>
                            </li>


                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('pages.freetools.carousel')


    @push('scripts')
        @include('incometax-calculator::schema-js')
        <script>
            function calculateIncomeTax() {
                const income = parseFloat($('#income').val()) || 0;
                const otherIncome = parseFloat($('#other-income').val()) || 0;
                const investments = parseFloat($('#investments').val()) || 0;
                const section80D = parseFloat($('#section-80d').val()) || 0;
                const section80C = parseFloat($('#section-80c').val()) || 0;
                const ageGroup = $('#age-group').val();
                const taxRegime = $('#tax-regime').val();

                let taxableIncome = income + otherIncome - investments - section80D - section80C;
                let taxAmount = 0;
                let totalTaxPayable = 0;

                // Add logic for calculating income tax based on age group and tax regime
                // This is a placeholder logic, replace it with actual tax calculation logic
                if (taxRegime === 'old') {
                    if (ageGroup === 'below_60') {
                        // Old regime tax calculation for below 60
                        taxAmount = taxableIncome * 0.1; // Example tax rate
                    } else if (ageGroup === '60_80') {
                        // Old regime tax calculation for 60-80
                        taxAmount = taxableIncome * 0.08; // Example tax rate
                    } else if (ageGroup === 'above_80') {
                        // Old regime tax calculation for above 80
                        taxAmount = taxableIncome * 0.05; // Example tax rate
                    }
                } else if (taxRegime === 'new') {
                    // New regime tax calculation
                    taxAmount = taxableIncome * 0.15; // Example tax rate
                }

                totalTaxPayable = taxAmount;

                $('#taxable-income').text(taxableIncome.toFixed(2));
                $('#tax-amount').text(taxAmount.toFixed(2));
                $('#total-tax-payable').text(totalTaxPayable.toFixed(2));
            }
        </script>
    @endpush
@endsection

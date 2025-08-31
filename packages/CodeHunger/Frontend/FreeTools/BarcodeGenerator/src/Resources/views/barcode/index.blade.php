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
        <h1>Free Barcode Generator: Create UPC, EAN & Custom Barcodes with Check Digit</h1>
        <p>Generate scannable barcodes instantly with our free online tool. Create UPC-A, EAN-13, Code 128 barcodes with
            automatic check digit calculation for retail products, inventory systems, and asset tracking. Perfect for
            businesses needing GS1-compliant barcodes.</p>
    </div>

    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class=" col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Professional Barcode Generation Tool</h1>
                <p>Our advanced generator creates industry-standard barcodes with precise check digit verification. Supports
                    all major formats including UPC barcodes for retail, ITF-14 for logistics, and Code 39 for internal use.
                </p>

                <h5>Retail Packaging</h5>
                <p>Generate UPC-A barcodes with correct check digits for product labeling and POS systems.</p>

                <h5>Inventory Control</h5>
                <p>Create Code 128 barcodes with automatic checksum validation for warehouse management.</p>

                <h5>Healthcare Systems</h5>
                <p>Generate HIBC barcodes with verified check digits for medical device tracking.</p>

                <h5>Shipping & Logistics</h5>
                <p>Produce ITF-14 barcodes with proper check digit calculation for carton labeling.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 d-flex justify-content-end my-2">
                <img src="{{ asset('assets/image/freetool/barcode/barcode-banner.png') }}" alt="GST Image">
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')

    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>User Guide: Barcode Generator Tool</h3>
            </div>

            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/gst/choose.png') }}" />
                        </div>
                        <h5>1.Choose the Barcode Type</h5>
                        <p>Barcode Type: Select the type of barcode you want to generate. You have the following
                            options:Code-39,EAN-13,UPC-A and ITF.<a href="#Instructions" class="text-primary">click
                                guide
                                for
                                options.</a>
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/barcode/barcode.png') }}" />
                        </div>
                        <h5>2.Enter Barcode Data:</h5>
                        <p> Enter the data you want to encode in the barcode. This is a required field.
                            Ensure the data conforms to the selected barcode type (e.g., numeric for EAN-13 or UPC-A).
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/barcode/add.png') }}" />
                        </div>
                        <h5>3. (Optional) Include a Barcode Title And Barcode Note:</h5>
                        <p>Barcode Title: Optional title above the barcode for identification. Barcode Note: Optional
                            note below
                            the barcode for extra context.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/barcode/process.png') }}" />
                        </div>
                        <h5>4.Generate the Barcode:</h5>
                        <p>Generate Barcode: Once all the necessary fields are filled out, click the Generate Barcode
                            button.
                            The barcode will be generated and displayed on the screen.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End Steps Area -->

    @include('components.ads.default_tools_ads')


    <div class="container my-4">
        <div class="card">
            <h1 class="card-header text-center mb-4 py-2">Barcode Generator</h1>
            <div class="card-body">
                <div>
                    @if (isset($Merror))
                        <div class="alert alert-danger" role="alert">
                            {{ $Merror }}
                        </div>
                    @endif
                </div>

                <form action="{{ route('barcode-generator-data') }}" method="POST">
                    @csrf
                    <div class="row mb-4">
                        <label class="form-label">Barcode Type</label>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="radio" id="barcode_type_c39" name="barcode_type" value="C39" required
                                    class="form-check-input">
                                <label for="barcode_type_c39" class="form-check-label" data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Code-39 is a widely used barcode standard that encodes alphanumeric data. The Code 39 specification defines 43 characters, consisting of uppercase letters (A through Z), numeric digits (0 through 9), and a number of special characters (-, ., $, /, +, %, and space).">
                                    Code-39
                                </label>
                            </div>
                            <div class="form-check">
                                <input type="radio" id="barcode_type_ean13" name="barcode_type" value="EAN13"
                                    class="form-check-input">
                                <label for="barcode_type_ean13" class="form-check-label" data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="EAN-13 is a 13-digit barcode standard used in retail. The 13 digit code normally breaks down as follows: The first two numbers is a country code; The following five numbers, which are the manufacturing code; Five more numbers which serve as the product code;">
                                    EAN-13
                                </label>
                            </div>
                            <div class="form-check">
                                <input type="radio" id="barcode_type_upc" name="barcode_type" value="UPC"
                                    class="form-check-input">
                                <label for="barcode_type_upc" class="form-check-label" data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="UPC-A is a 12-digit barcode used primarily in the United States. Is a 12-digit linear barcode that's used to identify products and their manufacturers.">
                                    UPC-A
                                </label>
                            </div>
                            <div class="form-check">
                                <input type="radio" id="barcode_type_itf" name="barcode_type" value="ITF"
                                    class="form-check-input">
                                <label for="barcode_type_itf" class="form-check-label" data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="ITF (Interleaved 2 of 5) is used for encoding numeric data in a compact format. 14-digit bar code that uses the “Interleaved 2 of 5” symbology (I2of5, or ITF).">
                                    ITF
                                </label>
                            </div>
                            @error('barcode_type')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <label for="barcode_data" class="form-label">Barcode Data</label>
                        <input type="text" name="barcode_data" id="barcode_data" class="form-control" required>
                        @error('barcode_data')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-4">
                        <label for="barcode_title" class="form-label">Include Barcode Title</label>
                        <input type="text" name="barcode_title" id="barcode_title" class="form-control">
                    </div>

                    <div class="row mb-4">
                        <label for="barcode_note" class="form-label">Include Barcode Note</label>
                        <input type="text" name="barcode_note" id="barcode_note" class="form-control">
                    </div>

                    <div class="row mb-4" id="Instructions">
                        <div class="col text-center">
                            <button class="btn btn-warning px-4 py-2" type="submit">Generate Barcode</button>
                        </div>
                    </div>
                </form>

                @if (isset($barcode))
                    <div class="card mt-5 p-4 shadow-sm">
                        <h2 class="text-center">{{ $data['barcode_title'] ?? 'Generated Barcode' }}</h2>
                        <div class="text-center">{!! $barcode !!}</div>
                        @if (isset($data['barcode_note']))
                            <p class="text-center mt-2">{{ $data['barcode_note'] }}</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="card my-3 py-3 px-2">
            <center>
                <h1>Instructions</h1>
            </center>
            <h4>Choose the Barcode Type</h4>
            <p>Choosing the correct barcode type is essential as each type serves different purposes and has specific
                requirements. Here’s a detailed explanation of each barcode type available in the tool, along with
                examples
                of
                when to use them:</p>
            <ul>
                <li><strong>1. Code-39</strong><br>
                    Description: Code-39 is a widely used barcode standard that encodes alphanumeric data. It can encode
                    letters (A-Z), numbers (0-9), and a few special characters like -, ., $, /, +, %, and space. Code-39
                    is
                    often used in various industries for labeling and tracking purposes because of its flexibility.
                </li>
                <li><strong>Example:</strong></li>
                <ul>
                    <li><strong>Use Case:</strong><br>
                        Inventory management for a warehouse.
                    </li>
                    <li><strong>Barcode Data:</strong><br>
                        INV-12345-A.
                    </li>
                    <li><strong>Generated Barcode:</strong><br>
                        The barcode would represent the data INV-12345-A, which could be scanned to retrieve inventory
                        information.
                    </li>
                </ul>
            </ul>
            <ul>
                <li><strong>2.EAN-13</strong><br>
                    Description: EAN-13 is a 13-digit barcode standard used primarily in retail environments globally.
                    The
                    first few digits represent the country of origin, followed by a manufacturer code, and finally a
                    product
                    code. It is often seen on products in supermarkets.
                </li>
                <li><strong>Example:</strong></li>
                <ul>
                    <li><strong>Use Case:</strong><br>
                        Labeling consumer goods for sale in a supermarket.
                    </li>
                    <li><strong>Barcode Data:</strong><br>
                        8901234567890.
                    </li>
                    <li><strong>Generated Barcode:</strong><br>
                        The barcode would represent a 13-digit number 8901234567890, where 890 might indicate the
                        country,
                        and the remaining digits correspond to the manufacturer and product.
                    </li>
                </ul>
            </ul>
            <ul>
                <li><strong>3.UPC-A</strong><br>
                    Description: UPC-A is a 12-digit barcode commonly used in the United States for product
                    identification.
                    Like EAN-13, UPC-A is typically used in retail but is more common in North America. The barcode
                    includes
                    a manufacturer code and a product code.
                </li>
                <li><strong>Example:</strong></li>
                <ul>
                    <li><strong>Use Case:</strong><br>
                        Labeling a product for sale in the United States.
                    </li>
                    <li><strong>Barcode Data:</strong><br>
                        036000291452.
                    </li>
                    <li><strong>Generated Barcode:</strong><br>
                        The barcode would represent the 12-digit code 036000291452, which could be used to identify the
                        product during checkout at a store.
                    </li>
                </ul>
            </ul>
            <ul>
                <li><strong>4.ITF (Interleaved 2 of 5)</strong><br>
                    Description: ITF, or Interleaved 2 of 5, is a barcode that encodes numeric data in a compact format.
                    It
                    is often used for warehouse management, on cartons, and for logistics. The ITF barcode can hold a
                    large
                    amount of numeric data and is typically used in shipping and inventory control.
                </li>
                <li><strong>Example:</strong></li>
                <ul>
                    <li><strong>Use Case:</strong><br>
                        Labeling a carton for shipping.
                    </li>
                    <li><strong>Barcode Data:</strong><br>
                        12345678901234.
                    </li>
                    <li><strong>Generated Barcode:</strong><br>
                        The barcode would represent the 14-digit number 12345678901234, used to track the carton during
                        transport.
                    </li>
                </ul>
            </ul>

        </div>
    </div>
    </div>

    @include('components.ads.default_tools_ads')

    <section class="gst-calculator-faq-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Barcode Generator FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/barcode/barcode-faq.png') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Barcode Generation Solutions</h2>
                    <p>Get answers about creating UPC barcodes, check digit calculation, and barcode standards compliance.
                    </p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How does the check digit calculation work in barcodes?
                                </a>
                                <p class="accordion-content">Our generator automatically calculates the correct check digit
                                    for UPC and EAN barcodes using GS1 standards. The check digit ensures scanning accuracy
                                    by validating the entire barcode number.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What's the difference between UPC-A and EAN-13 barcodes?
                                </a>
                                <p class="accordion-content">UPC-A (12 digits) is primarily used in North America, while
                                    EAN-13 (13 digits) is international. Both include a check digit, and our tool generates
                                    either format with proper validation.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I generate barcodes without GS1 company prefixes?
                                </a>
                                <p class="accordion-content">Yes, for internal use. However, retail UPC barcodes require
                                    official GS1 prefixes. Our tool alerts you if generated barcodes need GS1 registration
                                    for commercial use.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How do I verify my barcode's check digit?
                                </a>
                                <p class="accordion-content">Our generator automatically validates check digits. You can
                                    also use our built-in checker to verify existing barcodes by entering the numbers
                                    manually.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('pages.freetools.carousel')


    @push('scripts')
        @include('barcode::barcode.schema-js')
    @endpush

@endsection

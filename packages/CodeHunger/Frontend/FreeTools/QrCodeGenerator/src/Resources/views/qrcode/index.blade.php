@extends('layouts.app')
@inject('adService', 'App\Services\AdService')

@push('styles')
    <style>
        .card {
            border: 1px solid #e3e6f0;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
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
        <h1>Free QR Code Generator | Create Custom QR Codes Instantly Online</h1>
        <p>Generate and customize your own QR codes in seconds with our free online QR code generator tool. No signup
            required—create professional QR codes with ease and download in multiple formats. Perfect for business cards,
            marketing materials, and personal use!</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="mb-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                    <h1>Free QR Code Generator Tool</h1>
                    <p>Generate QR codes effortlessly with our advanced code generator. Create customized QR codes for
                        multiple data types with just a few clicks. Our generator produces high-quality, scannable codes
                        that work across all devices.</p>

                    <h5>Generate URL Codes</h5>
                    <p>Create QR codes that encode website links, making it simple to generate traffic-driving codes for
                        your marketing campaigns.</p>

                    <h5>Text Code Generator</h5>
                    <p>Generate QR codes containing text messages, notes, or instructions—perfect for sharing information
                        without typing.</p>

                    <h5>Contact QR Generator</h5>
                    <p>Generate vCard QR codes with contact details that users can save instantly by scanning your generated
                        code.</p>

                    <h5>Email QR Code Generator</h5>
                    <p>Create QR codes that generate pre-filled emails when scanned, streamlining customer communication.
                    </p>

                    <h5>Phone Number Code Generator</h5>
                    <p>Generate call-initiation QR codes that let users dial your number with a simple scan.</p>
                </div>
                <div class="col-lg-6 col-sm-12 col-md-12 d-flex justify-content-end my-2">
                    <img src="{{ asset('assets/image/freetool/Qr code/qrcode banner.jpeg') }}" alt="QR Code and Dog Image">
                </div>
            </div>
        </div>

        @include('components.ads.default_tools_ads')

        <!-- Start Steps Area -->
        <section class="featured-services-area ptb-100 pt-0">
            <div class="container">
                <div class="section-title">
                    <h2>How to make a QR Code Generate</h2>
                </div>

                <div class="row">
                    <div class="col-lg-4 col-sm-6 col-md-6">
                        <div class="single-featured-box">
                            <div class="icon">
                                <img class="p-1 mb-2" style="height: 50px;"
                                    src="{{ asset('assets/image/freetool/Qr code/scroll-down.png') }}" />
                            </div>
                            <h3>1.Scroll down</h3>
                            <p>Scroll down to the QR Code Generator section.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-md-6">
                        <div class="single-featured-box">
                            <div class="icon color-facd60">
                                <img class="p-1 mb-2" style="height: 50px;"
                                    src="{{ asset('assets/image/freetool/Qr code/entrance.png') }}" />
                            </div>

                            <h3>2.Enter Your Data</h3>
                            <p>Fill in the field with your URL, text, contact information, or other data. Then, click
                                "Generate
                                QR Code" to create your QR code.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-md-6 offset-lg-0 offset-md-3 offset-sm-3">
                        <div class="single-featured-box">
                            <div class="icon color-1ac0c6">
                                <img class="p-2 mb-2" style="height: 50px;"
                                    src="{{ asset('assets/image/freetool/Qr code/downloads.png') }}" />
                            </div>
                            <h3>3.Download the QR Code</h3>
                            <p>Click the "Download" button to save the QR code as a PNG image on your device.</p>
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
                        <div class="card-header d-flex justify-content-center">
                            <h1 class="my-1">QR Code Generator</h1>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('qrcode-generator-data') }}">
                                @csrf
                                <div class="mb-3">
                                    <input type="text" class="form-control" name="text" placeholder="Enter Text">
                                    <span class="text-danger">
                                        @error('text')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <button type="submit" class="btn btn-danger w-100">Generate QR Code</button>
                            </form>

                            @if (isset($qrCode))
                                <div class="text-center mt-5">
                                    <p><b>Data:</b> {{ $text }}</p>
                                    <center>
                                        <div class="mt-2 mb-4 py-5" id="qrCodeDiv">
                                            {!! $qrCode !!}
                                        </div>
                                    </center>
                                    <button id="downloadBtn" class="btn btn-success mt-3">Download</button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                    <div class="card">
                        <div class="card-header d-flex justify-content-center mb-1">
                            <h3 class="my-1">Benefits of Using Our QR Code Generator</h3>
                        </div>
                        <div class="m-3">
                            <h6><strong>Instant Code Generation: </strong></h6>
                            <p>Our generator creates QR codes in seconds, providing immediate access to information without
                                manual data entry.</p>

                            <h6><strong>Generate Multiple Code Types: </strong></h6>
                            <p>Create different QR codes for various purposes—from Wi-Fi access to payment information—with
                                our versatile generator.</p>

                            <h6><strong>Generate Engagement: </strong></h6>
                            <p>QR codes generated by our tool can link to interactive content, generating higher engagement
                                than traditional media.</p>

                            <h6><strong>Generate Space-Saving Codes: </strong></h6>
                            <p>Our generator produces compact codes that store extensive information in minimal space, ideal
                                for packaging and print materials.</p>

                            <h6><strong>Generate Trackable Codes:</strong></h6>
                            <p>Create marketing QR codes that generate valuable analytics about scan rates and user
                                behavior.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


    @include('components.ads.default_tools_ads')

    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">QR Code Generator FAQ</span>
                <h2>Frequently Asked Questions About Our Generator</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/Qr code/qr-code faq.jpg') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>QR Code Generator Questions Answered</h2>
                    <p>Get quick answers about our QR code generator tool—the easiest way to create professional QR codes
                        for any purpose.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is your QR code generator completely free?
                                </a>
                                <p class="accordion-content show">Yes, our QR code generator is 100% free. Generate
                                    unlimited codes without any hidden costs.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How quickly can I generate a QR code?
                                </a>
                                <p class="accordion-content">Our generator creates QR codes instantly—just enter your data
                                    and download your code in seconds.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I generate colored QR codes?
                                </a>
                                <p class="accordion-content">Yes, our generator lets you create custom-colored QR codes to
                                    match your brand identity.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What formats can I generate my QR code in?
                                </a>
                                <p class="accordion-content">Generate your codes in PNG, SVG, or PDF format for maximum
                                    compatibility.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Does the generator create dynamic or static codes?
                                </a>
                                <p class="accordion-content">Our generator currently creates static QR codes that
                                    permanently link to your content.</p>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

    @include('pages.freetools.carousel')

    @push('scripts')
        @include('qrcode::qrcode.schema-js')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

        <script>
            document.getElementById('downloadBtn').addEventListener('click', function() {
                html2canvas(document.querySelector("#qrCodeDiv")).then(canvas => {
                    let link = document.createElement('a');
                    link.download = 'qrCode.png';
                    link.href = canvas.toDataURL("image/png");
                    link.click();
                });
            });
        </script>
    @endpush
@endsection

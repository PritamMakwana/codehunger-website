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

        /* css editor */
        .editor-container {
            flex: 1;
            padding: 20px;
            border-right: 1px solid #ccc;
        }

        .editor-container h2 {
            margin-top: 0;
        }

        .output-container {
            flex: 1;
            background-color: #f9f9f9;
            padding: 20px;
            height: 500px;
        }

        @media (max-width: 769px) {

            .output-container {
                height: 300px;
            }

        }

        @media (max-width: 500px) {

            .output-container {
                height: 200px;
            }

        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* css editor end */
    </style>

    <!-- Include CodeMirror CSS from CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/theme/eclipse.min.css">
    <!-- White theme -->
@endpush

@section('content')
    @include('layouts.title')


    <div class="section-title mt-3">
        <h1>Online CSS Compiler</h1>
        <p>An online CSS compiler allows you to write, test, and preview CSS code directly in your web browser without
            needing to set up a local development environment. These tools are particularly helpful for quick styling
            experiments or learning CSS.</p>
    </div>

    @include('components.ads.default_tools_ads')

    {{-- code editor --}}
    <div class="editor-container">
        <h2 class="py-3 bg-light text-center">HTML Editor</h2>
        <!-- Textarea for HTML -->
        <textarea id="html-editor" name="html" rows="10" cols="80"><h2 class="glow">Hello World !</h2>
    </textarea>

        <h2 class="py-3 bg-light text-center">CSS Editor</h2>
        <!-- Textarea for CSS -->
        <textarea id="css-editor" name="css" rows="10" cols="80">/* Write your CSS here */
        body {
            background-color: black;
            font-family: cursive;
          }

          .glow {
            font-size: 80px;
            color: #fff;
            text-align: center;
            animation: glow 1s ease-in-out infinite alternate;
          }

          @-webkit-keyframes glow {
            from {
              text-shadow: 0 0 10px #fff, 0 0 20px #fff, 0 0 30px #e60073, 0 0 40px #e60073, 0 0 50px #e60073, 0 0 60px #e60073, 0 0 70px #e60073;
            }

            to {
              text-shadow: 0 0 20px #fff, 0 0 30px #ff4da6, 0 0 40px #ff4da6, 0 0 50px #ff4da6, 0 0 60px #ff4da6, 0 0 70px #ff4da6, 0 0 80px #ff4da6;
            }
          }
    </textarea>
    </div>
    {{-- end code editor --}}

    {{-- code editor outout --}}
    <div class="output-container">
        <h2 class="py-2 bg-light text-center">Live Preview</h2>
        <iframe id="output-frame"></iframe>
    </div>
    {{-- end code editor outout --}}

    <div class="mt-5" style="height: 30%;">
        @include('components.ads.default_tools_ads')
    </div>
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Online CSS Compiler</h1>
                <p>An online CSS compiler allows you to write, test, and preview CSS code directly in your web browser
                    without needing to set up a local development environment. These tools are particularly helpful for
                    quick styling experiments or learning CSS.</p>
                <h5>Code Editor</h5>
                <p>Provides a space to write or paste CSS code. Often includes features like syntax highlighting, code
                    completion, and live preview.</p>

                <h5>Execution Environment</h5>
                <p>Applies the CSS code to an HTML document and shows the styled output. The execution environment typically
                    includes a live preview pane to visualize the changes instantly.</p>

                <h5>Output Display</h5>
                <p>Displays the rendered HTML with applied CSS, allowing you to see the visual results of your styling
                    efforts in real time.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 d-flex justify-content-end my-2">
                <img src="{{ asset('assets/image/freetool/css-compiler/banner-css.png') }}" alt="CSS Image">
            </div>
        </div>
    </div>


    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the CSS Online Compiler</h3>
            </div>

            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/css-compiler/html-s-1.png') }}" />
                        </div>
                        <h5>1.Enter HTML Code:</h5>
                        <p>In the HTML Editor section, write or paste your HTML code into the provided text area. This HTML
                            will be used as the structure of your web page.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/css-compiler/css-s-2.png') }}" />
                        </div>
                        <h5>2.Enter CSS Code:</h5>
                        <p>In the CSS Editor section, write or paste your CSS code. This CSS will style the HTML content you
                            provided.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/css-compiler/review-s-3.png') }}" />
                        </div>
                        <h5>3.View the Live Preview:</h5>
                        <p>The Live Preview section on the right side will automatically update to reflect changes made in
                            both the HTML and CSS editors. You can see how your styles affect the HTML content in real-time.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/css-compiler/change-s-4.png') }}" />
                        </div>
                        <h5>4.Make Changes and See Results:</h5>
                        <p>As you make changes to your HTML or CSS code, the preview will update immediately, allowing you
                            to see the effects of your styling changes.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End Steps Area -->
    @include('components.ads.default_tools_ads')
    <section class="gst-calculator-faq-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">CSS Online Compiler FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/css-compiler/faq-css.png') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Some Quick Reply To Your Questions</h2>
                    <p>Below we have added some questions which comes inside the mind before starting any website
                        development project, as they are also mostly asked question by client, for the self help we have
                        added the answer to those questions</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">

                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How does the GST calculator work?
                                </a>
                                <p class="accordion-content show">The GST calculator works by allowing you to input the
                                    transaction amount and select the applicable GST rate. It then calculates the GST amount
                                    and the total amount including tax. This helps you determine the precise tax to be added
                                    or subtracted from your transactions.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What GST rates can I use with this calculator?
                                </a>
                                <p class="accordion-content">Our GST calculator supports various GST rates, including
                                    standard rates, reduced rates, and any other applicable rates. You can select the rate
                                    that corresponds to your specific transaction or jurisdiction for accurate calculations.
                                </p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I use the GST calculator for multiple jurisdictions?
                                </a>
                                <p class="accordion-content">Yes, the GST calculator can be used for multiple jurisdictions.
                                    Simply input the correct GST rate for the relevant region to ensure accurate tax
                                    calculations based on local GST laws and regulations.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the GST calculator suitable for both businesses and individuals?
                                </a>
                                <p class="accordion-content">Absolutely. The GST calculator is designed to be useful for
                                    both businesses and individuals. Whether you're managing business transactions or
                                    personal purchases, the calculator helps ensure accurate GST calculations for any
                                    scenario.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How do I ensure that the GST calculations are accurate?
                                </a>
                                <p class="accordion-content">To ensure accurate GST calculations, make sure you input the
                                    correct transaction amount and select the appropriate GST rate for your jurisdiction. If
                                    you’re unsure about the rate, refer to local tax guidelines or consult with a tax
                                    professional.</p>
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
    <!-- Include CodeMirror JS from CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/mode/css/css.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/mode/xml/xml.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/mode/htmlmixed/htmlmixed.min.js"></script>

    <script>
        // code editor
        var htmlEditor = CodeMirror.fromTextArea(document.getElementById("html-editor"), {
            mode: "htmlmixed",
            theme: "eclipse",
            lineNumbers: true,
            matchBrackets: true
        });

        var cssEditor = CodeMirror.fromTextArea(document.getElementById("css-editor"), {
            mode: "css",
            theme: "eclipse",
            lineNumbers: true,
            matchBrackets: true
        });

        function updateOutput() {
            var htmlContent = htmlEditor.getValue();
            var cssContent = `<style>${cssEditor.getValue()}</style>`;
            var iframe = document.getElementById('output-frame');
            var doc = iframe.contentDocument || iframe.contentWindow.document;

            var fullContent = `
               <!DOCTYPE html>
               <html lang="en">
               <head>
                   ${cssContent}
               </head>
               <body>
                   ${htmlContent}
               </body>
               </html>
           `;
            doc.open();
            doc.write(fullContent);
            doc.close();
        }

        htmlEditor.on('change', updateOutput);
        cssEditor.on('change', updateOutput);

        updateOutput();
        // end code editor
    </script>
@endpush

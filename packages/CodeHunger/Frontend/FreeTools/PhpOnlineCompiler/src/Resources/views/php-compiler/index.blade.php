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


        /* Main container with flexbox for equal height */
        .main-container {
            display: flex;
            gap: 20px;
            justify-content: space-between;
            flex-wrap: wrap;
            align-items: stretch;
            /* Ensures both sections stretch equally */
        }

        /* Editor and Output should have the same styling */
        .editor-container,
        .output-container {
            flex: 1;
            min-width: 48%;
            background: #f9f9f9;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 500px;
            /* Ensuring same height */
        }

        /* Header styling for both sections */
        .editor-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            background: #f8f9fa;
            border-bottom: 1px solid #ccc;
        }

        /* CodeMirror and output div should fill the container */
        .CodeMirror,
        #php-output {
            flex-grow: 1;
            width: 100%;
            height: 100%;
            padding: 10px;
            border: none;
            background: white;
            overflow-y: auto;
        }

        /* Button styling */
        .btn {
            padding: 8px 16px;
            font-size: 16px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }

            .editor-container,
            .output-container {
                min-width: 100%;
                height: 400px;
                /* Adjust height for smaller screens */
            }
        }

        @media (max-width: 480px) {
            .editor-header h2 {
                font-size: 18px;
            }

            .btn {
                font-size: 14px;
                padding: 6px 12px;
            }

            .editor-container,
            .output-container {
                height: 300px;
            }
        }
    </style>
    <!-- Include CodeMirror CSS from CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/theme/eclipse.min.css">
@endpush

@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Online PHP Compiler</h1>
        <p>An online PHP compiler or interpreter allows you to run and test PHP code in your web browser
            without needing to set up a local server environment. These tools are especially useful for
            quick testing or learning PHP.</p>
    </div>

    @include('components.ads.default_tools_ads')


    {{-- <div class="container my-5">
        <div class="row">
            <!-- PHP Compiler Form -->
            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="card">
                    <div class="card-header d-flex justify-content-center mb-1">
                        <h3 class="my-1">Online PHP Compiler</h3>
                    </div>
                    <div class="card-body">
                        <form id="php-compiler-form">
                            @csrf
                            <div class="form-group text-end mb-1">
                                <button type="button" id="execute-btn" class="btn btn-primary">Execute</button>
                                <button type="button" id="clear-output-btn" class="btn btn-secondary">Clear Output</button>
                            </div>
                            <div class="form-group">
                                <textarea id="code" name="code" style="height: auto; width: -webkit-fill-available; overflow: scroll;"
                                    class="form-control" rows="20" placeholder="Enter your PHP code here...">
                                     </textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Output Display -->
            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="card">
                    <div class="card-header d-flex justify-content-center mb-1">
                        <h3 class="my-1">Output</h3>
                    </div>
                    <div style="height: 200px;" class="card-body" id="output">
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <div class="main-container">
        <!-- PHP Editor -->
        <div class="editor-container">
            <div class="editor-header">
                <h2 class="editor-title">Online PHP Compiler</h2>
                <div>
                    <button type="button" id="execute-btn" class="btn btn-danger">Run Code</button>
                    <button type="button" id="clear-output-btn" class="btn btn-secondary">Clear</button>
                </div>
            </div>
            <textarea id="php-editor" name="code" placeholder="Enter your PHP code here...">
            </textarea>
        </div>

        <!-- Output Section -->
        <div class="output-container">
            <div class="editor-header">
                <h2 class="editor-title">Output</h2>
            </div>
            <div id="php-output"></div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')


    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Online PHP Compiler</h1>
                <p>An online PHP compiler or interpreter allows you to run and test PHP code in your web browser
                    without needing to set up a local server environment. These tools are especially useful for
                    quick testing or learning PHP.</p>
                <h5>Code Editor</h5>
                <p>Provides a space to write or paste PHP code. Often includes features like syntax highlighting and code
                    completion.</p>

                <h5>Execution Environment</h5>
                <p>Runs the PHP code on a server and shows the output. The execution environment typically includes a PHP
                    interpreter and sometimes a database like MySQL.</p>

                <h5>Output Display</h5>
                <p> Shows the results of the PHP script, including any errors or debug information.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 d-flex justify-content-end my-2">
                <img src="{{ asset('assets/image/freetool/php-compiler/php-banner.png') }}" alt="Php Image">
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the php Compiler</h3>
            </div>

            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/php-compiler/php-types-1.png') }}" />
                        </div>
                        <h5>1.Enter Your PHP Code:</h5>
                        <p>Open the code editor and write or paste your PHP code into the provided text area.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/php-compiler/php-execute-2.png') }}" />
                        </div>
                        <h5>2.Execute the Code:</h5>
                        <p>Click the "Execute" button to run the PHP code. The code will be sent to the server for
                            processing.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/php-compiler/view-3.png') }}" />
                        </div>
                        <h5>3.View Output:</h5>
                        <p>The output of the PHP code, including any errors or results, will be displayed in the "Output"
                            section.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/php-compiler/clear-4.png') }}" />
                        </div>
                        <h5>4.Clear Output:</h5>
                        <p>If you need to reset the output area, click the "Clear Output" button to remove any previous
                            results.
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
                <span class="sub-title">Online PHP Compiler FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/php-compiler/php-faq.png') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Online PHP Compiler</h2>
                    <p>Below are some common questions and answers to help you understand and use the Online PHP Compiler
                        effectively.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">

                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What is an Online PHP Compiler?
                                </a>
                                <p class="accordion-content show">An Online PHP Compiler is a web-based tool that allows you
                                    to write, execute, and test PHP code directly in your browser without needing to set up
                                    a local server environment.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How does the Online PHP Compiler work?
                                </a>
                                <p class="accordion-content">The Online PHP Compiler sends your PHP code to a server where
                                    it is executed. The server processes the code and returns the output, which is displayed
                                    in the output section of the tool.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I use the Online PHP Compiler for debugging?
                                </a>
                                <p class="accordion-content">Yes, the Online PHP Compiler is useful for debugging small
                                    snippets of PHP code. It displays errors and outputs, helping you identify issues in
                                    your code.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the Online PHP Compiler suitable for beginners?
                                </a>
                                <p class="accordion-content">Absolutely. The Online PHP Compiler is designed to be
                                    beginner-friendly, providing a simple interface for writing and testing PHP code without
                                    requiring complex setups.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Are there any limitations to using the Online PHP Compiler?
                                </a>
                                <p class="accordion-content">While the Online PHP Compiler is great for testing small pieces
                                    of code, it may not be suitable for running large or complex applications. Additionally,
                                    certain server-side functionalities may be restricted.</p>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/mode/javascript/javascript.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#execute-btn').click(function() {
                var code = phpEditor.getValue();
                $.ajax({
                    url: "{{ route('php-online-compiler-data') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        code: code
                    },
                    success: function(response) {
                        $('#php-output').text(response.output);
                    },
                    error: function(xhr) {
                        $('#php-output').text('An error occurred: ' + xhr.status + ' ' + xhr
                            .statusText);
                    }
                });
            });

            $('#clear-output-btn').click(function() {
                phpEditor.setValue(""); // Clear the PHP editor
                $('#php-output').html(""); // Clear the output section
            });
        });

        // Initialize CodeMirror for PHP
        var phpEditor = CodeMirror.fromTextArea(document.getElementById("php-editor"), {
            mode: "application/x-httpd-php",
            theme: "eclipse",
            lineNumbers: true,
            matchBrackets: true
        });
        phpEditor.setValue(`<?php\n    echo 'Hello, World!';\n?> ?>`);
    </script>
@endpush

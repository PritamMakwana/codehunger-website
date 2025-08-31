@extends('layouts.app')
@inject('adService', 'App\Services\AdService')
@push('styles')
    <style>
        /* steps */
        .single-featured-box {
            height: 85%;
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

        .editor-container {
            flex: 1;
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

        /* js-editor */
        .main-container {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .editor-container,
        .output-container {
            /* width: 48%; */
            margin-bottom: 20px;
        }

        textarea#js-editor {
            width: 100%;
            height: 400px;
        }

        iframe#output-frame {
            width: 100%;
            height: 400px;
            border: 1px solid #ccc;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
        }

        /* Responsive styles */
        @media (max-width: 768px) {

            .editor-container,
            .output-container {
                l width: 100%;
            }

            .main-container {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            h2 {
                font-size: 18px;
            }

            textarea#js-editor,
            iframe#output-frame {
                height: 200px;
            }

            .btn {
                width: 100%;
                padding: 10px;
                font-size: 14px;
            }
        }

        .editor-container,
        .output-container {
            height: 500px;
            display: flex;
            flex-direction: column;
        }

        #js-editor {
            height: 100%;
        }

        .CodeMirror {
            height: 100% !important;
        }

        #output-frame {
            width: 100%;
            height: 500px;
            border: 1px solid #ccc;
        }

        .editor-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            background: #f8f9fa;
            border-bottom: 1px solid #ccc;
        }

        .editor-title {
            margin: 0;
            font-size: 20px;
        }

        #run-code,
        #clear-code {
            padding: 8px 16px;
            font-size: 16px;
        }

        /* js editor */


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

        /* CodeMirror and iframe should fill the container */
        .CodeMirror,
        iframe {
            flex-grow: 1;
            border: none;
            width: 100%;
            height: 100%;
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
        <h1>Online JavaScript Compiler</h1>
        <p>An online JavaScript compiler allows you to write, test, and run JavaScript code directly in your web browser
            without needing to set up a local development environment. These tools are particularly helpful for quick coding
            experiments or learning JavaScript.</p>
    </div>

    @include('components.ads.default_tools_ads')

    {{-- <div class="main-container">
        <!-- code editor -->
        <div class="editor-container col-sm-12 col-md-12 col-lg-6">
            <div class="editor-header">
                <h2 class="editor-title">JavaScript Editor</h2>
                <div>
                    <button id="run-code" class="btn btn-danger">Run Code</button>
                    <button id="clear-code" class="btn btn-secondary">Clear</button>
                </div>
            </div>
            <!-- Textarea for JavaScript -->
            <textarea id="js-editor" name="js" rows="10" cols="80">console.log('Hello World!');</textarea>
        </div>
        <!-- end code editor -->

        <!-- code editor output -->
        <div class="output-container col-sm-12 col-md-12 col-lg-6">
            <h2 class="py-2 bg-light text-center">Output</h2>
            <iframe id="output-frame" style="background-color: white;">Hello World!</iframe>
        </div>
        <!-- end code editor output -->
    </div> --}}

    <div class="main-container">
        <!-- Code Editor -->
        <div class="editor-container">
            <div class="editor-header">
                <h2 class="editor-title">JavaScript Editor</h2>
                <div>
                    <button id="run-code" class="btn btn-danger">Run Code</button>
                    <button id="clear-code" class="btn btn-secondary">Clear</button>
                </div>
            </div>
            <!-- CodeMirror Editor -->
            <textarea id="js-editor" name="js">console.log('Hello World!');</textarea>
        </div>

        <!-- Output Section -->
        <div class="output-container">
            <div class="editor-header">
                <h2 class="editor-title">Output</h2>
            </div>
            <iframe id="output-frame"></iframe>
        </div>
    </div>

    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Online JavaScript Compiler</h1>
                <p>An online JavaScript compiler allows you to write, test, and run JavaScript code directly in your web
                    browser without needing to set up a local development environment. These tools are particularly helpful
                    for quick coding experiments or learning JavaScript.</p>
                <h5>Code Editor</h5>
                <p>Provides a space to write or paste JavaScript code. Often includes features like syntax highlighting,
                    code completion, and live preview.</p>

                <h5>Execution Environment</h5>
                <p>Executes the JavaScript code and shows the output or logs any errors. The execution environment typically
                    includes a console or output pane to visualize the results instantly.</p>

                <h5>Output Display</h5>
                <p>Displays the output of the executed JavaScript code, allowing you to see the results of your coding
                    efforts in real time.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 d-flex justify-content-end my-2">
                <img src="{{ asset('assets/image/freetool/javascript-compiler/Banner-javascript.png') }}"
                    alt="JavaScript Image">
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')

    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Online JavaScript Compiler</h3>
            </div>

            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/javascript-compiler/s-1-js.png') }}" />
                        </div>
                        <h5>1.Enter Code:</h5>
                        <p> Write or paste your JavaScript code into the JavaScript Editor.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/javascript-compiler/s-2-js.png') }}" />
                        </div>
                        <h5>2.Run Code:</h5>
                        <p>Click the Run Code button to execute your code.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/javascript-compiler/s-3-js.png') }}" />
                        </div>
                        <h5>3.View Output:</h5>
                        <p>Check the Output section to see the results and any console messages.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6 ">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/javascript-compiler/s-4-js.png') }}" />
                        </div>
                        <h5>4.Modify & Re-run:</h5>
                        <p>Edit your code and click Run Code again to update the output.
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
                <span class="sub-title">JavaScript Online Compiler FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/javascript-compiler/faq-javascript.png') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Some Quick Replies To Your Questions</h2>
                    <p>Below we have added some questions which come to mind before starting any website development
                        project. These are also commonly asked questions by clients. For self-help, we have added answers to
                        those questions.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <!-- FAQ items can be added here -->
                            <!-- Example -->
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What is an online JavaScript compiler?
                                </a>
                                <p class="accordion-content show">An online JavaScript compiler allows you to write, test,
                                    and run JavaScript code directly in your web browser, providing a convenient environment
                                    for quick experiments and learning.</p>
                            </li>
                            <!-- Add more FAQ items as needed -->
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/mode/javascript/javascript.min.js"></script>

    <script>
        // Code editor initialization
        var jsEditor = CodeMirror.fromTextArea(document.getElementById("js-editor"), {
            mode: "javascript",
            theme: "eclipse",
            lineNumbers: true,
            matchBrackets: true
        });

        //click run button
        document.getElementById('run-code').addEventListener('click', function() {
            var jsContent = jsEditor.getValue();
            var iframe = document.getElementById('output-frame');
            var doc = iframe.contentDocument || iframe.contentWindow.document;

            var fullContent = `
            <!DOCTYPE html>
            <html lang="en">
            <body>
                <div id="console-output"></div>
                <script>
                    (function() {
                        var output = document.getElementById('console-output');
                        console.log = function(message) {
                            var newMessage = document.createElement('div');
                            newMessage.textContent = message;
                            output.appendChild(newMessage);
                        };

                        // Optional: Override other methods if needed
                        console.error = console.log;
                        console.warn = console.log;
                    })();
                    ${jsContent}
                <\/script>
            </body>
            </html>
        `;

            doc.open();
            doc.write(fullContent);
            doc.close();
        });

        // Click Clear button
        document.getElementById('clear-code').addEventListener('click', function() {
            jsEditor.setValue(""); // Clears the CodeMirror editor
            clearOutputFrame(); // Clears the iframe output
        });

        // Initialize with default content
        setDefaultContent();

        // Function to set default content in the iframe
        function setDefaultContent() {
            var iframe = document.getElementById('output-frame');
            var doc = iframe.contentDocument || iframe.contentWindow.document;
            var defaultContent = `
                <!DOCTYPE html>
                <html lang="en">
                <body>
                    <div id="console-output">Hello World!</div>
                </body>
                </html>
            `;
            doc.open();
            doc.write(defaultContent);
            doc.close();
        }
    </script>
@endpush

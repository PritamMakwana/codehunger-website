@extends('layouts.app')
@inject('adService', 'App\Services\AdService')
@push('styles')
    <style>
        /* basic page ui*/
        .tool-container {
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;
            text-align: center;
        }

        .tool-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .tool-title {
            color: #2c3e50;
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .tool-subtitle {
            color: #7f8c8d;
            font-size: 1.1rem;
            margin-top: 0;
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

        .single-featured-box {
            height: 85%;
        }

        .tool-container {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            background-color: #FFFFFF;
        }

        /* end basic page ui*/
        /* CSS Variables */
        :root {
            --primary-color: #dc133b;
            --primary-light: rgba(220, 19, 59, 0.1);
            --text-color: #333;
            --text-light: #666;
            --border-color: #eee;
            --bg-color: #ffffff;
            --success-color: #28a745;
        }

        /* Base Styles */
        .case-converter-container {
            max-width: 100%;
            padding: 2rem;
            background-color: var(--bg-color);
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .case-converter-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .case-converter-title {
            color: var(--primary-color);
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .case-converter-subtitle {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-top: 0;
        }

        /* Features Section */
        .case-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .case-feature-card {
            padding: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            text-align: center;
        }

        .case-feature-icon {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .case-feature-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 0.25rem;
        }

        .case-feature-desc {
            font-size: 0.875rem;
            color: var(--text-light);
        }

        /* Form Styles */
        .case-form-group {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .case-textarea {
            width: 100%;
            min-height: 150px;
            padding: 1rem;
            font-size: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            resize: vertical;
            transition: all 0.3s ease;
        }

        .case-textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-light);
            outline: none;
        }

        /* Button Styles */
        .case-button-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .case-button {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            color: var(--bg-color);
            background-color: var(--primary-color);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .case-button:hover {
            background-color: #b01030;
        }

        .case-button-secondary {
            background-color: var(--border-color);
            color: var(--text-color);
        }

        .case-button-secondary:hover {
            background-color: #e0e0e0;
        }

        /* Result Styles */
        .case-result-container {
            margin-top: 2rem;
        }

        .case-result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .case-result-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-color);
        }

        .case-copy-button {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            background-color: var(--success-color);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .case-copy-button:hover {
            background-color: #218838;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .case-converter-container {
                padding: 1rem;
            }

            .case-button-group {
                flex-direction: column;
            }

            .case-button {
                width: 100%;
            }
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Case Converter Tool – Convert Text to Any Case Online</h1>
        <p>Instantly convert your text to UPPERCASE, lowercase, Sentence case, Title Case, or Capitalized Case with our free
            online tool.</p>
        </div>
        @include('components.ads.default_tools_ads')
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                    <h2>Quickly Format Your Text with One Click</h2>
                    <p>This tool helps writers, developers, and marketers easily change the case format of their content for
                        consistent presentation and readability.</p>

                    <h5>Key Features:</h5>
                    <ul>
                        <li>Convert to UPPERCASE, lowercase, Sentence case, Title Case, or Capitalized Case</li>
                        <li>Clean and fast tool with instant results</li>
                        <li>100% free and browser-based – no downloads needed</li>
                        <li>Great for email formatting, headings, content writing, and development</li>
                    </ul>

                    <h5>Example Use Cases:</h5>
                    <ul>
                        <li><strong>Content Writers:</strong> Format headings or clean up blocks of content</li>
                        <li><strong>Students:</strong> Fix sentence case issues in essays or assignments</li>
                        <li><strong>Developers:</strong> Reformat code comments or data strings</li>
                    </ul>

                    <p>This tool is ideal for productivity, editing, and quick online text formatting.</p>
                </div>
                <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                    <img src="{{ asset('assets/image/freetool/text-tools/case-converter/banner.png') }}" alt="Banner"
                        class="img-fluid">
                </div>
            </div>
        </div>
        @include('components.ads.default_tools_ads')
        <!-- Start Steps Area -->
        <section class="featured-services-area ptb-100 pt-0">
            <div class="container">
                <div class="section-title">
                    <h3>How to Use the Case Converter Tool</h3>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-sm-12 col-md-6">
                        <div class="single-featured-box">
                            <div class="icon">
                                <img class="p-1 mb-2" style="height: 50px;"
                                    src="{{ asset('assets/image/freetool/steps/input.png') }}" />
                            </div>
                            <h5>1. Enter Text </h5>
                            <p>Type or paste your text into the input box.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-12 col-md-6">
                        <div class="single-featured-box">
                            <div class="icon">
                                <img class="p-1 mb-2" style="height: 50px;"
                                    src="{{ asset('assets/image/freetool/steps/click-now.png') }}" />
                            </div>
                            <h5>2. Select Case </h5>
                            <p>Click a button (UPPERCASE, lowercase, Title Case, or Sentence Case).</p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-12 col-md-6">
                        <div class="single-featured-box">
                            <div class="icon">
                                <img class="p-2 mb-2" style="height: 50px;"
                                    src="{{ asset('assets/image/freetool/steps/view-3.png') }}" />
                            </div>
                            <h5>3. View Result </h5>
                            <p>See the converted text instantly in the output box.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-12 col-md-6">
                        <div class="single-featured-box">
                            <div class="icon">
                                <img class="p-2 mb-2" style="height: 50px;"
                                    src="{{ asset('assets/image/freetool/steps/copy.png') }}" />
                            </div>
                            <h5>4. Copy & Use</h5>
                            <p>Click "Copy Text" to save the result to your clipboard.</p>
                        </div>
                    </div>


                </div>
            </div>
        </section>
        <!-- End Steps Area -->
        @include('components.ads.default_tools_ads')
        <div class="container my-2">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 my-1">

                    <div class="tool-container">
                        <div class="tool-header">
                            <h1 class="tool-title text-danger">Case Converter Tool</h1>
                            <p class="tool-subtitle">Transform your text with one click</p>
                        </div>


                        <div class="case-converter-container">
                            <div class="case-features">
                                <div class="case-feature-card">
                                    <div class="case-feature-icon">⇧</div>
                                    <h3 class="case-feature-title">UPPERCASE</h3>
                                    <p class="case-feature-desc">Convert all letters to uppercase</p>
                                </div>
                                <div class="case-feature-card">
                                    <div class="case-feature-icon">⇩</div>
                                    <h3 class="case-feature-title">lowercase</h3>
                                    <p class="case-feature-desc">Convert all letters to lowercase</p>
                                </div>
                                <div class="case-feature-card">
                                    <div class="case-feature-icon">T</div>
                                    <h3 class="case-feature-title">Title Case</h3>
                                    <p class="case-feature-desc">Capitalize first letter of each word</p>
                                </div>
                                <div class="case-feature-card">
                                    <div class="case-feature-icon">S</div>
                                    <h3 class="case-feature-title">Sentence case</h3>
                                    <p class="case-feature-desc">Capitalize first letter of sentences</p>
                                </div>
                            </div>

                            <div class="case-form-group">
                                <textarea id="caseInputText" class="case-textarea" placeholder="Enter or paste your text here..."></textarea>
                            </div>

                            <div class="case-button-group">
                                <button id="caseUppercaseBtn" class="case-button">UPPERCASE</button>
                                <button id="caseLowercaseBtn" class="case-button">lowercase</button>
                                <button id="caseTitleBtn" class="case-button">Title Case</button>
                                <button id="caseSentenceBtn" class="case-button">Sentence Case</button>
                                <button id="caseClearBtn" class="case-button case-button-secondary">Clear</button>
                            </div>

                            <div class="case-result-container">
                                <div class="case-result-header">
                                    <h2 class="case-result-title">Converted Text</h2>
                                    <button id="caseCopyBtn" class="case-copy-button">Copy Text</button>
                                </div>
                                <textarea id="caseOutputText" class="case-textarea" readonly></textarea>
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
                    <span class="sub-title">Case Converter FAQ</span>
                    <h2>Frequently Asked Questions</h2>
                </div>
                <div class="services-details-overview mt-2">
                    <div class="services-details-image wow animate__ animate__fadeInUp animated"
                        style="visibility: visible; animation-name: fadeInUp;">
                        <img src="{{ asset('assets/image/freetool/text-tools/case-converter/faq.png') }}"
                            alt="FAQ">
                    </div>

                    <div class="services-details-desc">
                        <h2>Common Questions About Case Converter</h2>
                        <p>Learn how this tool helps you quickly format text for different use cases.</p>

                        <div class="services-details-accordion">
                            <ul class="accordion">
                                <li class="accordion-item">
                                    <a class="accordion-title active" href="javascript:void(0)">
                                        <i class="fas fa-plus"></i>
                                        What is a Case Converter Tool?
                                    </a>
                                    <p class="accordion-content show">
                                        It’s an online tool that allows you to convert text to various cases like uppercase,
                                        lowercase, title case, and sentence case.
                                    </p>
                                </li>
                                <li class="accordion-item">
                                    <a class="accordion-title" href="javascript:void(0)">
                                        <i class="fas fa-plus"></i>
                                        Is this tool free to use?
                                    </a>
                                    <p class="accordion-content">
                                        Yes, it's completely free and requires no registration or installation.
                                    </p>
                                </li>
                                <li class="accordion-item">
                                    <a class="accordion-title" href="javascript:void(0)">
                                        <i class="fas fa-plus"></i>
                                        What text formats are supported?
                                    </a>
                                    <p class="accordion-content">
                                        You can paste plain text from any source including documents, emails, or web pages.
                                    </p>
                                </li>
                                <li class="accordion-item">
                                    <a class="accordion-title" href="javascript:void(0)">
                                        <i class="fas fa-plus"></i>
                                        Does it support mobile devices?
                                    </a>
                                    <p class="accordion-content">
                                        Yes, the tool is fully responsive and works on phones, tablets, and desktops.
                                    </p>
                                </li>
                                <li class="accordion-item">
                                    <a class="accordion-title" href="javascript:void(0)">
                                        <i class="fas fa-plus"></i>
                                        Are my texts stored?
                                    </a>
                                    <p class="accordion-content">
                                        No, this tool does not store or track any user input. Everything happens on your
                                        device.
                                    </p>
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
        @include('text-tools::case-converter.schema-js')

        <script>
            // DOM Elements
            const inputText = document.getElementById('caseInputText');
            const outputText = document.getElementById('caseOutputText');
            const uppercaseBtn = document.getElementById('caseUppercaseBtn');
            const lowercaseBtn = document.getElementById('caseLowercaseBtn');
            const titleBtn = document.getElementById('caseTitleBtn');
            const sentenceBtn = document.getElementById('caseSentenceBtn');
            const clearBtn = document.getElementById('caseClearBtn');
            const copyBtn = document.getElementById('caseCopyBtn');

            // Event Listeners
            inputText.addEventListener('input', updateOutput);
            uppercaseBtn.addEventListener('click', convertToUppercase);
            lowercaseBtn.addEventListener('click', convertToLowercase);
            titleBtn.addEventListener('click', convertToTitleCase);
            sentenceBtn.addEventListener('click', convertToSentenceCase);
            clearBtn.addEventListener('click', clearText);
            copyBtn.addEventListener('click', copyToClipboard);

            // Update output in real-time
            function updateOutput() {
                outputText.value = inputText.value;
            }

            // Conversion Functions
            function convertToUppercase() {
                outputText.value = inputText.value.toUpperCase();
            }

            function convertToLowercase() {
                outputText.value = inputText.value.toLowerCase();
            }

            function convertToTitleCase() {
                outputText.value = inputText.value
                    .toLowerCase()
                    .split(' ')
                    .map(word => word.charAt(0).toUpperCase() + word.slice(1))
                    .join(' ');
            }

            function convertToSentenceCase() {
                outputText.value = inputText.value
                    .toLowerCase()
                    .replace(/(^\s*\w|[.!?]\s*\w)/g, match => match.toUpperCase());
            }

            // Clear both text areas
            function clearText() {
                inputText.value = '';
                outputText.value = '';
                inputText.focus();
            }

            // Copy to clipboard
            function copyToClipboard() {
                if (!outputText.value) return;

                outputText.select();
                document.execCommand('copy');

                // Visual feedback
                const originalText = copyBtn.textContent;
                copyBtn.textContent = 'Copied!';
                copyBtn.style.backgroundColor = '#218838';

                setTimeout(() => {
                    copyBtn.textContent = originalText;
                    copyBtn.style.backgroundColor = '';
                }, 2000);
            }

            // Initialize with empty output
            updateOutput();
        </script>
    @endpush

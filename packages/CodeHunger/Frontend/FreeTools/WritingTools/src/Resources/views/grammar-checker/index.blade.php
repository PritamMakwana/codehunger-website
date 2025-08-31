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
        .container-box {
            width: 100%;
            max-width: 800px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 2rem;
        }

        .primary-color {
            color: #dc133b;
        }

        .primary-bg {
            background-color: #dc133b;
        }

        .primary-border {
            border-color: #dc133b;
        }

        .btn-primary-custom {
            background-color: #dc133b;
            color: white;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-primary-custom:hover {
            background-color: #b91030;
        }

        .btn-primary-custom:focus {
            box-shadow: 0 0 0 0.25rem rgba(220, 19, 59, 0.25);
        }

        .loader {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #dc133b;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        textarea {
            min-height: 200px;
        }

        textarea:focus {
            border-color: #dc133b;
            box-shadow: 0 0 0 0.25rem rgba(220, 19, 59, 0.25);
        }

        /* Custom scrollbar */
        textarea::-webkit-scrollbar {
            width: 8px;
        }

        textarea::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        textarea::-webkit-scrollbar-thumb {
            background: #dc133b;
            border-radius: 10px;
        }

        textarea::-webkit-scrollbar-thumb:hover {
            background: #b91030;
        }

        .result-box {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 1rem;
            max-height: 300px;
            /* Set a fixed height or max-height */
            overflow-y: auto;
            /* Enable vertical scrollbar when needed */
            white-space: pre-wrap;
            text-align: justify;
        }

        /* Optional: Style the scrollbar */
        .result-box::-webkit-scrollbar {
            width: 8px;
        }

        .result-box::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .result-box::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        .result-box::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        .copy-message {
            display: none;
            color: #28a745;
            font-size: 0.875rem;
            margin-left: 0.5rem;
        }

        .error-message {
            display: none;
        }

        #inputText {
            height: 200px;
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Grammar Checker - Correct Your Writing Online for Free - Improve Grammar, Spelling, and Punctuation Easily!</h1>
        <p>Need to correct your grammar, spelling, and punctuation quickly? Our free online Grammar Checker tool helps you
            instantly refine your text, improving clarity and professionalism!</p>
    </div>
    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free Online Grammar Checker Tool</h1>
                <p>This tool allows you to paste your text and instantly check it for grammar, spelling, and punctuation
                    errors. Easily improve the readability and professionalism of your writing.</p>

                <h5>Key Benefits:</h5>
                <ul>
                    <li>Correct grammar mistakes</li>
                    <li>Fix spelling errors</li>
                    <li>Improve punctuation</li>
                    <li>Enhance sentence structure and clarity</li>
                    <li>Ideal for essays, reports, emails, and more</li>
                    <li>No software installation required</li>
                    <li>100% free to use</li>
                </ul>

                <h5>Example Usage:</h5>
                <ul>
                    <li>If a user pastes text:</li>
                    <ul>
                        <li><strong>Input:</strong>
                            <p>Paste: The quick brown fox jumps over their lazy dog.</p>
                        </li>
                        <li><strong>Actions:</strong>
                            <ul>
                                <li>Click "Check Grammar"</li>
                            </ul>
                        </li>
                        <li><strong>Output:</strong>
                            <p>Corrected: The quick brown fox jumps over <span class="text-success">the</span> lazy dog.</p>
                        </li>
                    </ul>
                </ul>

                <p>Our Grammar Checker Tool is essential for anyone who needs to quickly and easily proofread their writing
                    for flawless communication.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/WritingTools/grammar-checker/banner.jpg') }}"
                    alt="Grammar Checker Banner" class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Grammar Checker</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/ai-text-summarizer.png') }}" />
                        </div>
                        <h5>1. Enter Your Text </h5>
                        <p>Paste or type your text in the provided text box.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/check-process.png') }}" />
                        </div>
                        <h5>2. Check Grammar</h5>
                        <p>Click the "Check Grammar" button to analyze and correct errors.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/summary.png') }}" />
                        </div>
                        <h5>3. Review Corrections</h5>
                        <p>View the corrected text displayed below.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/copy.png') }}" />
                        </div>
                        <h5>4. Copy or Reset</h5>
                        <p>Use "Copy Corrected Text" to save it.Click "Reset" to clear and start fresh.</p>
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
                        <h1 class="tool-title text-danger">Grammar Checker</h1>
                        <p class="tool-subtitle">Improve your writing with our AI-powered grammar tool</p>
                    </div>

                    <main>
                        <div class="mb-4">
                            <textarea class="form-control" id="inputText" rows="10" placeholder="Paste or type your text here..."></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button id="checkButton"
                                class="btn btn-primary-custom w-100 py-2 d-flex align-items-center justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-check-circle me-2" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                                    <path
                                        d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z" />
                                </svg>
                                Check Grammar
                            </button>

                            <button id="resetButton"
                                class="btn btn-outline-danger w-100 py-2 d-flex align-items-center justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-arrow-clockwise me-2" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 1 1 .908-.418A6 6 0 1 1 8 2v1z" />
                                    <path
                                        d="M8 1a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5H5a.5.5 0 0 1 0-1h2.5V1.5A.5.5 0 0 1 8 1z" />
                                </svg>
                                Reset
                            </button>
                        </div>
                        <div id="loadingIndicator" class="loader d-none my-4"></div>
                        <div id="errorMessage" class="alert alert-danger mt-3 d-none"></div>

                        <div id="resultContainer" class="mt-4 d-none">

                            <div class="d-flex align-items-center mt-3 justify-content-between">
                                <div>
                                    <h3 class="primary-color fw-semibold mb-3 text-start">Corrected Text:</h3>
                                </div>
                                <div>
                                    <button id="copyButton" class="btn btn-primary-custom btn-sm d-flex align-items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                            fill="currentColor" class="bi bi-clipboard me-2" viewBox="0 0 16 16">
                                            <path
                                                d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z" />
                                            <path
                                                d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3z" />
                                        </svg>
                                        Copy Corrected Text
                                    </button>
                                    <span id="copyMessage" class="copy-message">Copied!</span>
                                </div>
                            </div>
                            <div id="correctedText" class="result-box"></div>
                        </div>

                    </main>
                </div>
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')
    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Grammar Checker Tool FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/WritingTools/grammar-checker/faq.png') }}"
                        alt="Grammar Checker Tool FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Grammar Checking</h2>
                    <p>Below are some common questions about using our online grammar checker. These answers will help you
                        understand how to use the tool and get the best results for your writing.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What types of errors does the Grammar Checker detect?
                                </a>
                                <p class="accordion-content show">Our tool detects a wide range of errors including grammar
                                    mistakes, spelling errors, punctuation issues, and suggests improvements for style and
                                    clarity.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How do I use the online Grammar Checker?
                                </a>
                                <p class="accordion-content">Simply paste your text into the provided text area, and click
                                    the "Check Grammar" button. The tool will then highlight errors and suggest corrections.
                                </p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I check long documents with this tool?
                                </a>
                                <p class="accordion-content">Yes, you can check documents of varying lengths. For very long
                                    texts, consider checking them in smaller sections for optimal performance.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is my text private when I use the tool?
                                </a>
                                <p class="accordion-content">Absolutely. Your text is processed securely and is never
                                    stored on our servers. We prioritize your privacy.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Will using a grammar checker improve my writing skills?
                                </a>
                                <p class="accordion-content">Yes, by reviewing the suggested corrections, you can learn
                                    from your mistakes and gradually improve your understanding of grammar and writing
                                    conventions.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the Grammar Checker completely free?
                                </a>
                                <p class="accordion-content">Yes, our online Grammar Checker is completely free to use
                                    without any hidden costs or subscription requirements.</p>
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
    @include('writing-tools::grammar-checker.schema-js')

    <script>
        const inputText = document.getElementById('inputText');
        const checkButton = document.getElementById('checkButton');
        const resetButton = document.getElementById('resetButton');
        const loadingIndicator = document.getElementById('loadingIndicator');
        const resultContainer = document.getElementById('resultContainer');
        const correctedTextDiv = document.getElementById('correctedText');
        const errorMessageDiv = document.getElementById('errorMessage');
        const copyButton = document.getElementById('copyButton');
        const copyMessage = document.getElementById('copyMessage');

        checkButton.addEventListener('click', handleGrammarCheck);
        copyButton.addEventListener('click', copyToClipboard);


        resetButton.addEventListener('click', resetForm);

        function resetForm() {
            inputText.value = '';
            correctedTextDiv.textContent = '';
            resultContainer.classList.add('d-none');
            errorMessageDiv.classList.add('d-none');
            errorMessageDiv.textContent = '';
            copyMessage.style.display = 'none';
        }

        async function handleGrammarCheck() {
            const text = inputText.value.trim();
            if (!text) {
                displayError("Please enter some text to check.");
                return;
            }

            // Clear previous results and errors
            resultContainer.classList.add('d-none');
            correctedTextDiv.textContent = '';
            errorMessageDiv.classList.add('d-none');
            errorMessageDiv.textContent = '';
            loadingIndicator.classList.remove('d-none');
            checkButton.disabled = true;
            checkButton.classList.add('disabled');


            let retries = 1000; // Number of times to retry
            let delay = 1000; // Initial delay in milliseconds (1 second)
            for (let i = 0; i < retries; i++) {
                let responseBreak = true; // Flag to track if we got a response

                try {
                    // --- Gemini API Call ---
                    const prompt =
                        `Please correct the grammar and spelling of the following text. Only return the corrected text, without any introductory phrases like "Here is the corrected text:" or any explanations. If the text is already grammatically correct and has no spelling errors, return the original text. Text to correct: "${text}"`;
                    let chatHistory = [{
                        role: "user",
                        parts: [{
                            text: prompt
                        }]
                    }];
                    const payload = {
                        contents: chatHistory
                    };
                    const apiKey = `{{ $key }}`; // API key will be injected by the environment if needed
                    const apiUrl =
                        `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=${apiKey}`;

                    const response = await fetch(apiUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });

                    if (response.status === 503) {
                        console.warn(
                            `${i+1}. Model overloaded (503). Retrying in ${delay / 1000} seconds...response status: ${response.status}`
                        );
                        responseBreak = false; // Set flag to false to continue retrying
                        await new Promise(resolve => setTimeout(resolve, delay));
                        delay *= 2; // Exponential backoff
                        continue; // Try the loop again
                    }

                    if (!response.ok) {
                        const errorData = await response.json();
                        console.error("API Error:", errorData);
                        throw new Error(
                            `API request failed with status ${response.status}. ${errorData?.error?.message || 'Please try again.'}`
                        );
                    }

                    const result = await response.json();

                    if (result.candidates && result.candidates.length > 0 &&
                        result.candidates[0].content && result.candidates[0].content.parts &&
                        result.candidates[0].content.parts.length > 0) {
                        const corrected = result.candidates[0].content.parts[0].text;
                        correctedTextDiv.textContent = corrected;
                        resultContainer.classList.remove('d-none');
                    } else {
                        console.error("Unexpected API response structure:", result);
                        throw new Error(
                            "Failed to get a valid correction from the AI. The response structure was unexpected.");
                    }
                    // --- End of Gemini API Call ---

                } catch (error) {
                    console.error('Error during grammar check:', error);
                    displayError(`An error occurred: ${error.message}`);
                } finally {
                    loadingIndicator.classList.add('d-none');
                    checkButton.disabled = false;
                    checkButton.classList.remove('disabled');
                }

                if (responseBreak === true) {
                    console.log(
                        `${i+1}. successfully response given status: the API responded successfully with a readability analysis.`
                    );
                    break; // Exit the retry loop after a successful analysis
                }
            }
        }

        function displayError(message) {
            errorMessageDiv.textContent = message;
            errorMessageDiv.classList.remove('d-none');
            resultContainer.classList.add('d-none'); // Hide results if error
        }

        function copyToClipboard() {
            const textToCopy = correctedTextDiv.textContent;
            if (!textToCopy) return;

            // Fallback for browsers that don't support navigator.clipboard or when in insecure contexts
            const textArea = document.createElement("textarea");
            textArea.value = textToCopy;
            textArea.style.position = "fixed"; // Prevent scrolling to bottom of page in MS Edge.
            textArea.style.top = "0";
            textArea.style.left = "0";
            textArea.style.width = "2em";
            textArea.style.height = "2em";
            textArea.style.padding = "0";
            textArea.style.border = "none";
            textArea.style.outline = "none";
            textArea.style.boxShadow = "none";
            textArea.style.background = "transparent";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                document.execCommand('copy');
                copyMessage.style.display = 'inline';
                setTimeout(() => {
                    copyMessage.style.display = 'none';
                }, 2000);
            } catch (err) {
                console.error('Fallback: Oops, unable to copy', err);
                displayError(
                    "Failed to copy text. Your browser might not support this feature or you are in an insecure context."
                );
            }
            document.body.removeChild(textArea);
        }
    </script>
@endpush

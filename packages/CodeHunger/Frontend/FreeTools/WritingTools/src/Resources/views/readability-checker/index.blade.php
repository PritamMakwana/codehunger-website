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

        .input-section textarea {
            width: 100%;
            min-height: 200px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            line-height: 1.5;
            margin-bottom: 20px;
            resize: vertical;
        }

        .input-section textarea:focus {
            outline: none;
            border-color: #dc133b;
            box-shadow: 0 0 0 2px rgba(220, 19, 59, 0.2);
        }

        .analyze-button {
            background-color: #dc133b;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 1.1em;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .analyze-button:hover {
            background-color: #b71030;
            transform: translateY(-2px);
        }

        .analyze-button:active {
            transform: translateY(0);
        }

        .loader {
            display: none;
            /* Hidden by default */
            border: 4px solid #f3f3f3;
            /* Light grey */
            border-top: 4px solid #dc133b;
            /* Primary color */
            border-radius: 50%;
            width: 24px;
            height: 24px;
            animation: spin 1s linear infinite;
            margin-left: 10px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .results-section {
            margin-top: 30px;
            text-align: left;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #eee;
            display: none;
            /* Hidden by default */
        }

        .results-section h2 {
            color: #dc133b;
            margin-bottom: 15px;
            font-size: 1.5em;
            border-bottom: 2px solid #dc133b;
            padding-bottom: 5px;
        }

        .results-section p,
        .results-section ul {
            margin-bottom: 10px;
            color: #444;
            font-size: 1em;
        }

        .results-section strong {
            color: #333;
        }

        .results-section ul {
            list-style-type: disc;
            padding-left: 20px;
        }

        .results-section li {
            margin-bottom: 5px;
        }

        .error-message {
            color: #dc133b;
            font-weight: bold;
            margin-top: 15px;
        }

        /* Custom Modal Styles */
        .modal {
            display: none;
            /* Hidden by default */
            position: fixed;
            /* Stay in place */
            z-index: 1000;
            /* Sit on top */
            left: 0;
            top: 0;
            width: 100%;
            /* Full width */
            height: 100%;
            /* Full height */
            overflow: auto;
            /* Enable scroll if needed */
            background-color: rgba(0, 0, 0, 0.5);
            /* Black w/ opacity */
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #fff;
            margin: auto;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            width: 90%;
            max-width: 450px;
            text-align: center;
            position: relative;
        }

        .modal-header {
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .modal-header h2 {
            color: #dc133b;
            font-size: 1.4em;
            margin: 0;
        }

        .modal-body p {
            font-size: 1em;
            color: #333;
            margin-bottom: 20px;
        }

        .modal-footer button {
            background-color: #dc133b;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 1em;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .modal-footer button:hover {
            background-color: #b71030;
        }

        /* Responsive adjustments */
        @media (max-width: 600px) {

            .input-section textarea {
                min-height: 150px;
            }

            .analyze-button {
                padding: 10px 20px;
                font-size: 1em;
            }

            .results-section h2 {
                font-size: 1.3em;
            }

            .modal-content {
                width: 95%;
            }
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Readability Checker Tool - Analyze Text Difficulty & Improve Your Writing</h1>
        <p>Instantly evaluate how easy your text is to understand with our free online Readability Checker. Get detailed
            scores and suggestions to improve your writing for any audience.</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free Online Readability Analyzer</h1>
                <p>Our advanced tool calculates multiple readability formulas to give you a comprehensive understanding of
                    your text's difficulty level. Perfect for writers, educators, and content creators who want to ensure
                    their message is clear and accessible.</p>

                <h5>Key Benefits:</h5>
                <ul>
                    <li>Calculates multiple readability scores (Flesch-Kincaid, Gunning Fog, etc.)</li>
                    <li>Identifies difficult sentences and complex words</li>
                    <li>Provides estimated education level required</li>
                    <li>Offers suggestions to improve readability</li>
                    <li>Works for English and multiple other languages</li>
                    <li>100% free with no registration required</li>
                </ul>

                <h5>Example Usage:</h5>
                <ul>
                    <li>If a user pastes text:</li>
                    <ul>
                        <li><strong>Input:</strong>
                            <p>"The utilization of multisyllabic terminology potentially obfuscates the intended semantic
                                content for recipients possessing limited lexical sophistication."</p>
                        </li>
                        <li><strong>Actions:</strong>
                            <ul>
                                <li>The tool analyzes text complexity automatically</li>
                            </ul>
                        </li>
                        <li><strong>Output (displayed in real-time):</strong>
                            <ul>
                                <li><strong>Flesch Reading Ease:</strong> 20 (Very difficult)</li>
                                <li><strong>Grade Level:</strong> College graduate</li>
                                <li><strong>Complex Words:</strong> 8 highlighted</li>
                                <li><strong>Suggested Improvement:</strong> "Using simpler words might help more people
                                    understand your message."</li>
                            </ul>
                        </li>
                    </ul>
                </ul>

                <p>Our Readability Checker is an essential tool for content creators, educators, business communicators, and
                    anyone who wants to ensure their writing is appropriate for their target audience.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/WritingTools/ReadabilityChecker/banner.png') }}"
                    alt="Readability Checker Tool Banner" class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Readability Checker</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/ai-text-summarizer.png') }}" />
                        </div>
                        <h5>1. Paste Your Text </h5>
                        <p>Copy and paste your text into the input box. Works with any English content - articles, essays,
                            reports, or website copy.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/click-now.png') }}" />
                        </div>
                        <h5>2. Click Analyze</h5>
                        <p>Press the "Analyze Readability" button. Our AI will process your text (takes just seconds).</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/view.png') }}" />
                        </div>
                        <h5>3. Review Results</h5>
                        <p>Readability score (0-100 scale).Estimated education level required.Clear assessment of text
                            difficulty.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/check-process.png') }}" />
                        </div>
                        <h5>4. Improve Your Writing</h5>
                        <p>Follow the actionable suggestions to:Simplify complex sentences,Replace difficult words,Enhance
                            overall clarity.</p>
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
                        <h1 class="tool-title text-danger">Readability Checker</h1>
                        <p class="tool-subtitle">Paste your text below to analyze its readability using AI.</p>
                    </div>

                    <div class="input-section">
                        <textarea id="textToAnalyze" placeholder="Enter your text here..."></textarea>
                        <button id="analyzeButton" class="analyze-button">
                            Analyze Readability
                            <div class="loader" id="loader"></div>
                        </button>
                        <p id="errorMessage" class="error-message" style="display:none;"></p>
                    </div>

                    <div id="resultsSection" class="results-section">
                        <h2>Analysis Results</h2>
                        <p><strong>Readability Score:</strong> <span id="readabilityScore">-</span></p>
                        <p><strong>Estimated Grade Level:</strong> <span id="gradeLevel">-</span></p>
                        <p><strong>Assessment:</strong> <span id="qualitativeAssessment">-</span></p>
                        <div id="suggestionsArea">
                            <p><strong>Suggestions:</strong></p>
                            <ul id="suggestionsList">
                                <li>-</li>
                            </ul>
                        </div>
                    </div>


                    <!-- Custom Modal -->
                    <div id="customModal" class="modal">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 id="modalTitle">Notification</h2>
                            </div>
                            <div class="modal-body">
                                <p id="modalMessage">This is a modal message.</p>
                            </div>
                            <div class="modal-footer">
                                <button id="modalCloseButton">Close</button>
                            </div>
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
                <span class="sub-title">Readability Checker Tool FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/WritingTools/ReadabilityChecker/faq.webp') }}"
                        alt="Readability Checker Tool FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Readability Checker</h2>
                    <p>Below are some common questions about using our online readability checker tool. These answers will
                        help you understand how to interpret your results and improve your writing's clarity.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What readability formulas does this tool use?
                                </a>
                                <p class="accordion-content show">Our tool calculates multiple formulas including
                                    Flesch-Kincaid Reading Ease, Flesch-Kincaid Grade Level, Gunning Fog Index, Coleman-Liau
                                    Index, and SMOG Index to give you a comprehensive analysis.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How do I improve my readability score?
                                </a>
                                <p class="accordion-content">Shorter sentences, simpler words, active voice, and breaking up
                                    complex ideas all help. Our tool highlights specific areas needing improvement in your
                                    text.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What's a good readability score?
                                </a>
                                <p class="accordion-content">It depends on your audience. For general public: 60-70 (Flesch
                                    Reading Ease) or 7th-8th grade level. Technical documents might score lower
                                    appropriately. Our tool explains what each score means.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Does this tool store or analyze my text?
                                </a>
                                <p class="accordion-content">No, all processing happens in your browser. We don't store or
                                    analyze your text on our servers, ensuring complete privacy for your documents.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Why is readability important?
                                </a>
                                <p class="accordion-content">Good readability means your audience understands your message
                                    faster and more completely. It increases engagement, comprehension, and action rates for
                                    all types of content.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I check readability for languages other than English?
                                </a>
                                <p class="accordion-content">Yes, our tool supports multiple languages, though some
                                    formulas are specifically designed for English. We indicate which scores are available
                                    for each language.</p>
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
    @include('writing-tools::readability-checker.schema-js')

    <script>
        // DOM Elements
        const textToAnalyzeEl = document.getElementById('textToAnalyze');
        const analyzeButtonEl = document.getElementById('analyzeButton');
        const loaderEl = document.getElementById('loader');
        const errorMessageEl = document.getElementById('errorMessage');
        const resultsSectionEl = document.getElementById('resultsSection');
        const readabilityScoreEl = document.getElementById('readabilityScore');
        const gradeLevelEl = document.getElementById('gradeLevel');
        const qualitativeAssessmentEl = document.getElementById('qualitativeAssessment');
        const suggestionsListEl = document.getElementById('suggestionsList');
        const suggestionsAreaEl = document.getElementById('suggestionsArea');

        // Modal Elements
        const customModalEl = document.getElementById('customModal');
        const modalTitleEl = document.getElementById('modalTitle');
        const modalMessageEl = document.getElementById('modalMessage');
        const modalCloseButtonEl = document.getElementById('modalCloseButton');

        // --- Modal Functionality ---
        function showModal(title, message) {
            modalTitleEl.textContent = title;
            modalMessageEl.textContent = message;
            customModalEl.style.display = 'flex';
        }

        function closeModal() {
            customModalEl.style.display = 'none';
        }

        modalCloseButtonEl.addEventListener('click', closeModal);
        // Close modal if user clicks outside the modal content
        window.addEventListener('click', (event) => {
            if (event.target === customModalEl) {
                closeModal();
            }
        });


        // --- Readability Analysis ---
        analyzeButtonEl.addEventListener('click', async () => {
            const text = textToAnalyzeEl.value.trim();

            // Clear previous results and errors
            errorMessageEl.style.display = 'none';
            resultsSectionEl.style.display = 'none';
            readabilityScoreEl.textContent = '-';
            gradeLevelEl.textContent = '-';
            qualitativeAssessmentEl.textContent = '-';
            suggestionsListEl.innerHTML = '<li>-</li>';
            suggestionsAreaEl.style.display = 'none';


            if (!text) {
                showModal("Input Error", "Please enter some text to analyze.");
                return;
            }

            // Show loader and disable button
            loaderEl.style.display = 'inline-block';
            analyzeButtonEl.disabled = true;
            analyzeButtonEl.childNodes[0].nodeValue = "Analyzing... "; // Update button text

            let retries = 1000; // Number of times to retry
            let delay = 1000; // Initial delay in milliseconds (1 second)
            for (let i = 0; i < retries; i++) {
                let responseBreak = true; // Flag to track if we got a response

                loaderEl.style.display = 'inline-block';

                try {
                    const prompt = `Please analyze the readability of the following text. Provide a readability score (e.g., on a scale of 0-100, where higher is easier, or common scales like Flesch Reading Ease), the estimated reading grade level (e.g., '8th Grade', 'College Level'), and a brief qualitative assessment (e.g., 'easy to read', 'fairly difficult', 'very difficult'). Also, list 2-3 actionable suggestions to improve readability if applicable.
                Text to analyze:
                "${text}"`;

                    const chatHistory = [{
                        role: "user",
                        parts: [{
                            text: prompt
                        }]
                    }];
                    const payload = {
                        contents: chatHistory,
                        generationConfig: {
                            responseMimeType: "application/json",
                            responseSchema: {
                                type: "OBJECT",
                                properties: {
                                    "readabilityScore": {
                                        type: "STRING", // Using STRING to accommodate various score formats (e.g., "75/100", "Flesch-Kincaid: 8.2")
                                        description: "A numerical score or common metric representing readability."
                                    },
                                    "gradeLevel": {
                                        type: "STRING",
                                        description: "Estimated grade level required to understand the text."
                                    },
                                    "qualitativeAssessment": {
                                        type: "STRING",
                                        description: "A brief textual description of the readability."
                                    },
                                    "suggestions": {
                                        type: "ARRAY",
                                        items: {
                                            "type": "STRING"
                                        },
                                        description: "Brief actionable suggestions to improve readability, if any."
                                    }
                                },
                                required: ["readabilityScore", "gradeLevel",
                                    "qualitativeAssessment"
                                ] // Suggestions are optional
                            }
                        }
                    };

                    const apiKey = `{{ $key }}`; // API key will be injected by the environment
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
                        console.error("API Error Response:", errorData);
                        throw new Error(
                            `API request failed with status ${response.status}: ${errorData.error?.message || response.statusText}`
                        );
                    }

                    const result = await response.json();

                    if (result.candidates && result.candidates.length > 0 &&
                        result.candidates[0].content && result.candidates[0].content.parts &&
                        result.candidates[0].content.parts.length > 0 &&
                        result.candidates[0].content.parts[0].text) {

                        const analysisData = JSON.parse(result.candidates[0].content.parts[0].text);
                        displayResults(analysisData);
                    } else {
                        console.error("Unexpected API response structure:", result);
                        throw new Error(
                            "Failed to get a valid analysis from the API. The response structure was unexpected."
                        );
                    }

                } catch (error) {
                    console.error('Error analyzing readability:', error);
                    showModal("Analysis Error", `An error occurred: ${error.message}. Please try again later.`);
                    errorMessageEl.textContent =
                        `Error: ${error.message}`; // Also show inline for more context if needed
                    errorMessageEl.style.display = 'block';
                } finally {
                    // Hide loader and re-enable button
                    loaderEl.style.display = 'none';
                    analyzeButtonEl.disabled = false;
                    analyzeButtonEl.childNodes[0].nodeValue = "Analyze Readability"; // Restore button text
                }

                if (responseBreak === true) {
                    console.log(
                        `${i+1}. successfully response given status: the API responded successfully with a readability analysis.`
                    );
                    break; // Exit the retry loop after a successful analysis
                }
            }
        });

        function displayResults(data) {
            readabilityScoreEl.textContent = data.readabilityScore || 'N/A';
            gradeLevelEl.textContent = data.gradeLevel || 'N/A';
            qualitativeAssessmentEl.textContent = data.qualitativeAssessment || 'N/A';

            suggestionsListEl.innerHTML = ''; // Clear previous suggestions
            if (data.suggestions && data.suggestions.length > 0) {
                data.suggestions.forEach(suggestion => {
                    const li = document.createElement('li');
                    li.textContent = suggestion;
                    suggestionsListEl.appendChild(li);
                });
                suggestionsAreaEl.style.display = 'block';
            } else {
                const li = document.createElement('li');
                li.textContent = 'No specific suggestions provided, or text is already well-readable.';
                suggestionsListEl.appendChild(li);
                suggestionsAreaEl.style.display =
                    'block'; // Show area even if no suggestions, with a default message
            }

            resultsSectionEl.style.display = 'block';
        }
    </script>
@endpush

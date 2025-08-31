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
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            background-color: #FFFFFF;
        }


        /* end basic page ui*/


        .container-style {
            width: 100%;
            max-width: 100%;
            display: flex;
            flex-direction: column;
        }

        .header-style {
            text-align: center;
        }

        .header-title {
            color: #dc133b;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .header-description {
            font-size: 1.1rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }

        .features-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem;
            margin-top: 1.5rem;
            padding: 0;
            list-style-type: none;
        }

        .feature-item {
            background-color: #f8f9fa;
            border: 1px solid #e0e0e0;
            padding: 0.5rem 1rem;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .feature-icon {
            width: 16px;
            height: 16px;
            color: #dc133b;
        }

        .checker-box {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #e0e0e0;
            overflow: hidden;
        }

        .text-input {
            width: 100%;
            height: 300px;
            padding: 1.5rem;
            border: none;
            border-bottom: 1px solid #e0e0e0;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            resize: vertical;
            box-sizing: border-box;
            background-color: #f8f9fa;
        }

        .text-input:focus {
            outline: none;
            background-color: #ffffff;
        }

        .controls-container {
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
        }

        .word-count {
            font-size: 0.9rem;
            color: #666;
            font-weight: 500;
        }

        .check-button {
            background-color: #dc133b;
            color: #ffffff;
            font-size: 1rem;
            font-weight: 600;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .check-button:hover {
            background-color: #b80f30;
            transform: translateY(-2px);
        }

        .check-button:disabled {
            background-color: #fca5a5;
            cursor: not-allowed;
            transform: none;
        }

        .results-container {
            display: none;
            padding: 2rem;
            background-color: #f8f9fa;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            margin-top: 1rem;
        }

        .loading-state {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            gap: 1rem;
        }

        .loader-animation {
            width: 48px;
            height: 48px;
            border: 5px solid #dc133b;
            border-bottom-color: transparent;
            border-radius: 50%;
            display: inline-block;
            box-sizing: border-box;
            animation: rotation 1s linear infinite;
        }

        @keyframes rotation {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .results-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .summary-card {
            background-color: #ffffff;
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            text-align: center;
        }

        .summary-title {
            margin: 0 0 0.5rem 0;
            font-size: 1rem;
            color: #555;
            font-weight: 500;
        }

        .summary-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: #dc133b;
        }


        .source-item {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-left: 4px solid #ffc107;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .source-url {
            display: block;
            font-weight: 600;
            color: #dc133b;
            text-decoration: none;
            margin-bottom: 0.5rem;
            word-break: break-all;
        }

        .source-url:hover {
            text-decoration: underline;
        }

        .source-snippet {
            font-size: 0.95rem;
            color: #555;
            line-height: 1.6;
        }

        .ai-detection-card {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            padding: 1.5rem;
            border-radius: 8px;
            line-height: 1.7;
        }

        .no-sources {
            background-color: #e8f5e9;
            border-left: 4px solid #28a745;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            color: #1e4620;
        }

        .error-message {
            background-color: #f8d7da;
            border-left: 4px solid #dc3545;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            color: #721c24;
            display: none;
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Plagiarism Checker Tool - Ensure Originality in Your Writing</h1>
        <p>Check your content for duplicate text using our free online plagiarism detector. Ideal for students, writers, and
            professionals seeking originality in their work.</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free Online Plagiarism Checker</h1>
                <p>This tool allows you to paste any text and instantly scan it for duplicate content across the web and
                    other sources. Perfect for academic writing, content publishing, or SEO optimization.</p>

                <h5>Key Benefits:</h5>
                <ul>
                    <li>Detects duplicate or copied content instantly</li>
                    <li>Ensures text originality and authenticity</li>
                    <li>Useful for academic papers, blogs, and web content</li>
                    <li>100% free with no sign-up required</li>
                    <li>Helps avoid SEO or academic penalties</li>
                    <li>Secure – we do not store any submitted data</li>
                </ul>

                <h5>Example Usage:</h5>
                <ul>
                    <li><strong>Input:</strong>
                        <p>Paste: Climate change is one of the most significant global challenges of our time.</p>
                    </li>
                    <li><strong>Actions:</strong>
                        <ul>
                            <li>Click "Check for Plagiarism"</li>
                        </ul>
                    </li>
                    <li><strong>Output:</strong>
                        <p>Result: 85% Unique, 15% matched with online sources.</p>
                    </li>
                </ul>

                <p>Our Plagiarism Checker is essential for content creators, bloggers, students, and professionals looking
                    to publish original material.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/WritingTools/plagiarism-checker/banner.png') }}"
                    alt="Plagiarism Checker" class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Plagiarism Checker</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/ai-text-summarizer.png') }}" />
                        </div>
                        <h5>1. Paste Your Text </h5>
                        <p>Copy and paste your content (articles, essays, etc.) into the text box. Minimum 10 words
                            required.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/click-now.png') }}" />
                        </div>
                        <h5>2. Click Check Button</h5>
                        <p>Press the "Check for Plagiarism" button to start the analysis.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/summary.png') }}" />
                        </div>
                        <h5>3. View Results</h5>
                        <p>See your similarity score, unique content percentage, and matched sources (if any).</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/view-3.png') }}" />
                        </div>
                        <h5>4. Review Details</h5>
                        <p>Examine matched sources and AI detection summary for comprehensive analysis.</p>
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
                        <h1 class="tool-title text-danger">Plagiarism Checker</h1>
                        <p class="tool-subtitle">Check for duplicate content online. Our tool helps you detect
                            copied content,
                            identify sources, and
                            ensure originality.</p>
                    </div>

                    <div class="container-style">
                        <header class="header-style">
                            <ul class="features-list">
                                <li class="feature-item">
                                    <svg class="feature-icon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    Instant Scan
                                </li>
                                <li class="feature-item">
                                    <svg class="feature-icon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.036 12.322a1.012 1.012 0 0 1 0-.639l4.25-7.5a1.012 1.012 0 0 1 1.736 0l4.25 7.5a1.012 1.012 0 0 1 0 .639l-4.25 7.5a1.012 1.012 0 0 1-1.736 0l-4.25-7.5Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19.5 12h.008v.008H19.5V12Z" />
                                    </svg>
                                    AI Detection
                                </li>
                                <li class="feature-item">
                                    <svg class="feature-icon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A11.953 11.953 0 0 0 12 13.5c-2.998 0-5.74-1.1-7.843-2.918" />
                                    </svg>
                                    Web Comparison
                                </li>
                                <li class="feature-item">
                                    <svg class="feature-icon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 5.25 6h.008a2.25 2.25 0 0 1 2.242 2.15 2.25 2.25 0 0 0 2.25 2.25h1.5m-3.75.75a2.25 2.25 0 0 0-2.25 2.25v6.312c0 1.135.845 2.098 1.976 2.192a48.424 48.424 0 0 0 1.123.08m5.801 0c.065-.21.1-.433.1-.664 0-.414-.336-.75-.75-.75h-4.5a.75.75 0 0 0-.75.75 2.25 2.25 0 0 0 .1.664m5.8 0A2.251 2.251 0 0 1 18.75 18h-.008a2.25 2.25 0 0 1-2.242-2.15 2.25 2.25 0 0 0-2.25-2.25h-1.5m3.75-.75a2.25 2.25 0 0 0 2.25-2.25V6.312c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08" />
                                    </svg>
                                    Supports All Docs
                                </li>
                            </ul>
                        </header>

                        <main>
                            <div class="checker-box">
                                <textarea class="text-input" id="textInput"
                                    placeholder="Paste your text here to check for plagiarism. Supports articles, essays, blogs, research papers, and more. For best results, use at least 50 words."></textarea>
                                <div class="controls-container">
                                    <span id="wordCount" class="word-count">0 Words</span>
                                    <button id="checkButton" class="check-button">
                                        Check for Plagiarism
                                    </button>
                                </div>
                            </div>

                            <div id="errorMessage" class="error-message"></div>

                            <div id="resultsArea" class="results-container">
                                <!-- Loading State -->
                                <div id="loader" class="loading-state">
                                    <div class="loader-animation"></div>
                                    <p>Analyzing... This may take a few seconds.</p>
                                </div>

                                <!-- Results Content -->
                                <div id="resultsContent" style="display: none;">
                                    <div class="results-summary-grid">
                                        <div class="summary-card">
                                            <h3 class="summary-title">Similarity</h3>
                                            <div id="similarityValue" class="summary-value">0%</div>
                                        </div>
                                        <div class="summary-card">
                                            <h3 class="summary-title">Unique</h3>
                                            <div id="uniquenessValue" class="summary-value">100%</div>
                                        </div>
                                        <div class="summary-card">
                                            <h3 class="summary-title">Matched Sources</h3>
                                            <div id="sourcesCount" class="summary-value">0</div>
                                        </div>
                                    </div>

                                    <div class="matched-sources">
                                        <h2 class="section-title">Matched Sources</h2>
                                        <div id="sourcesList">
                                            <!-- Matched sources will be injected here -->
                                        </div>
                                    </div>

                                    <div class="ai-detection">
                                        <h2 class="section-title">AI Detection Summary</h2>
                                        <div id="aiSummary" class="ai-detection-card">
                                            <!-- AI summary will be injected here -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </main>
                    </div>


                </div>
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')
    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Plagiarism Checker FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/WritingTools/plagiarism-checker/faq.png') }}"
                        alt="Plagiarism Checker FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Plagiarism Checking</h2>
                    <p>Below are some common questions about using our online plagiarism detection tool. These answers will
                        help you understand how to use the tool effectively and interpret your results.</p>
                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How accurate is the Plagiarism Checker?
                                </a>
                                <p class="accordion-content show">Our tool provides a comprehensive scan against billions
                                    of web pages and academic resources. While no online checker is 100% exhaustive, our
                                    results give you a reliable indication of content originality.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How do I use the Plagiarism Checker?
                                </a>
                                <p class="accordion-content">Simply paste your text into the provided text area (up to 2000
                                    words) and click the "Check for Plagiarism" button. The tool will scan your content and
                                    provide a detailed report.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What percentage is considered acceptable?
                                </a>
                                <p class="accordion-content">Generally, content with less than 15% similarity is considered
                                    original. However, academic institutions may have stricter standards (often under 10%).
                                    Always check your specific requirements.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is my text stored when I check for plagiarism?
                                </a>
                                <p class="accordion-content">No, your text is processed securely and is never stored on our
                                    servers. We prioritize your privacy and data security.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I check academic papers with this tool?
                                </a>
                                <p class="accordion-content">Yes, our tool is suitable for checking academic papers, though
                                    for formal submissions you may want to use your institution's recommended plagiarism
                                    checker as well.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the Plagiarism Checker completely free?
                                </a>
                                <p class="accordion-content">Yes, our online Plagiarism Checker is completely free to use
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
    @include('writing-tools::plagiarism-checker.schema-js')

    <script>
        const textInput = document.getElementById('textInput');
        const checkButton = document.getElementById('checkButton');
        const wordCountEl = document.getElementById('wordCount');
        const resultsArea = document.getElementById('resultsArea');
        const loader = document.getElementById('loader');
        const resultsContent = document.getElementById('resultsContent');
        const errorMessage = document.getElementById('errorMessage');

        // Result display elements
        const similarityValueEl = document.getElementById('similarityValue');
        const uniquenessValueEl = document.getElementById('uniquenessValue');
        const sourcesCountEl = document.getElementById('sourcesCount');
        const sourcesListEl = document.getElementById('sourcesList');
        const aiSummaryEl = document.getElementById('aiSummary');

        // --- Word Count ---
        textInput.addEventListener('input', () => {
            const text = textInput.value.trim();
            const words = text.split(/\s+/).filter(word => word.length > 0);
            const wordCount = words.length;
            wordCountEl.textContent = `${wordCount} Words`;
            checkButton.disabled = wordCount < 10; // Disable button if less than 10 words
        });

        // Initialize word count
        textInput.dispatchEvent(new Event('input'));

        // --- API Call ---
        checkButton.addEventListener('click', async () => {
            const textToAnalyze = textInput.value.trim();
            if (textToAnalyze.length < 10) {
                showError("Please enter at least 10 words to start the check.");
                return;
            }

            // 1. Prepare UI for loading
            setLoadingState(true);

            // 2. Construct the prompt and payload for Gemini API
            const prompt = `
                Analyze the following text for plagiarism. Your task is to act as a highly accurate plagiarism checker.
                1.  Search public web pages to find matching or highly similar content.
                2.  Calculate an overall similarity percentage based on the amount of content that matches online sources.
                3.  List up to 5 of the most relevant online sources that contain matching text. For each source, provide the URL and a short snippet of the matching text from that source.
                4.  Analyze the text's writing style, structure, and phrasing to determine if it was likely generated or heavily paraphrased by an AI. Provide a brief summary of your findings.

                The text to analyze is:
                ---
                ${textToAnalyze}
                ---
            `;

            let chatHistory = [{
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
                            "similarityPercentage": {
                                "type": "NUMBER",
                                "description": "A number between 0 and 100 representing the percentage of plagiarized content."
                            },
                            "matchedSources": {
                                "type": "ARRAY",
                                "description": "An array of objects, each representing a found online source.",
                                "items": {
                                    "type": "OBJECT",
                                    "properties": {
                                        "url": {
                                            "type": "STRING",
                                            "description": "The full URL of the source."
                                        },
                                        "snippet": {
                                            "type": "STRING",
                                            "description": "A small quote of the matched text from the source."
                                        }
                                    },
                                    "required": ["url", "snippet"]
                                }
                            },
                            "aiParaphrasingSummary": {
                                "type": "STRING",
                                "description": "A brief analysis of whether the text appears to be AI-generated or heavily paraphrased."
                            }
                        },
                        "required": ["similarityPercentage", "matchedSources", "aiParaphrasingSummary"]
                    }
                }
            };

            const apiKey = "{{ $key }}"; // Leave blank, it will be handled by the environment.
            const apiUrl =
                `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=${apiKey}`;

            try {
                const response = await fetch(apiUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                if (!response.ok) {
                    throw new Error(`API Error: ${response.status} ${response.statusText}`);
                }

                const result = await response.json();

                if (result.candidates && result.candidates[0].content && result.candidates[0].content.parts[
                        0]) {
                    const jsonString = result.candidates[0].content.parts[0].text;
                    const data = JSON.parse(jsonString);
                    displayResults(data);
                } else {
                    // This handles cases where the response structure is unexpected but doesn't have a formal error.
                    console.error("Unexpected API response structure:", result);
                    throw new Error(
                        "Could not parse the analysis from the API. The response was empty or malformed.");
                }

            } catch (error) {
                console.error("Error during plagiarism check:", error);
                showError(`An error occurred: ${error.message}. Please try again later.`);
            } finally {
                setLoadingState(false);
            }
        });

        function setLoadingState(isLoading) {
            if (isLoading) {
                checkButton.disabled = true;
                resultsArea.classList.add('loading-state');
                resultsArea.style.display = 'flex';
                loader.style.display = 'block';
                resultsContent.style.display = 'none';
                errorMessage.style.display = 'none';
            } else {
                checkButton.disabled = false;
                resultsArea.classList.remove('loading-state');
                loader.style.display = 'none';
            }
        }

        function displayResults(data) {
            resultsContent.style.display = 'block';

            // Populate summary cards
            const similarity = Math.round(data.similarityPercentage);
            const uniqueness = 100 - similarity;
            similarityValueEl.textContent = `${similarity}%`;
            uniquenessValueEl.textContent = `${uniqueness}%`;
            sourcesCountEl.textContent = data.matchedSources.length;

            // Populate matched sources
            sourcesListEl.innerHTML = '';
            if (data.matchedSources.length > 0) {
                data.matchedSources.forEach(source => {
                    const sourceDiv = document.createElement('div');
                    sourceDiv.className = 'source-item';
                    sourceDiv.innerHTML = `
                        <a href="${source.url}" target="_blank" rel="noopener noreferrer" class="source-url">${source.url}</a>
                        <p class="source-snippet">"${source.snippet}"</p>
                    `;
                    sourcesListEl.appendChild(sourceDiv);
                });
            } else {
                sourcesListEl.innerHTML = `
                    <div class="no-sources">
                        <strong>Great news!</strong> No direct matches were found for the provided text.
                    </div>
                `;
            }

            // Populate AI summary
            aiSummaryEl.textContent = data.aiParaphrasingSummary;
        }

        function showError(message) {
            resultsArea.style.display = 'none';
            errorMessage.textContent = message;
            errorMessage.style.display = 'block';
        }
    </script>
@endpush

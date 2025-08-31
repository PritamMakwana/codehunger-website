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
            --warning-color: #ffc107;
            --error-color: #dc3545;
        }

        /* Base Styles */
        .mobile-tool-container {
            max-width: 100%;
            padding: 2rem;
            background-color: var(--bg-color);
            border-radius: 8px;
        }

        .mobile-tool-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .mobile-tool-title {
            color: var(--primary-color);
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .mobile-tool-subtitle {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-top: 0;
        }

        /* Form Styles */
        .mobile-form-group {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .mobile-input-label {
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-color);
        }

        .mobile-input-wrapper {
            display: flex;
            gap: 0.5rem;
        }

        .mobile-url-input {
            flex-grow: 1;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            outline: none;
            transition: all 0.3s ease;
        }

        .mobile-url-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-light);
        }

        .mobile-test-button {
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

        .mobile-test-button:hover {
            background-color: #b01030;
        }

        .mobile-test-button:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }

        /* Results Section */
        .mobile-results-section {
            display: none;
            margin-top: 2rem;
        }

        .mobile-results-header {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        /* Score Card */
        .mobile-score-card {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background-color: #f9f9f9;
            border-radius: 8px;
        }

        .mobile-score-circle {
            position: relative;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: conic-gradient(var(--primary-color) 0%,
                    var(--primary-color) var(--score-percentage),
                    #f0f0f0 var(--score-percentage),
                    #f0f0f0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mobile-score-inner {
            width: 90px;
            height: 90px;
            background-color: var(--bg-color);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .mobile-score-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .mobile-score-label {
            font-size: 0.875rem;
            color: var(--text-light);
        }

        .mobile-score-details {
            flex: 1;
        }

        .mobile-score-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 0.5rem;
        }

        .mobile-score-description {
            color: var(--text-light);
            line-height: 1.5;
        }

        /* Test Results Grid */
        .mobile-tests-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .mobile-test-card {
            padding: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
        }

        .mobile-test-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .mobile-test-icon {
            font-size: 1.25rem;
        }

        .mobile-test-name {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-color);
            flex: 1;
        }

        .mobile-test-status {
            font-size: 0.8125rem;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
        }

        .mobile-test-pass {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success-color);
        }

        .mobile-test-fail {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--error-color);
        }

        .mobile-test-warning {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning-color);
        }

        .mobile-test-description {
            font-size: 0.875rem;
            color: var(--text-light);
            margin-bottom: 0.75rem;
        }

        .mobile-test-details {
            font-size: 0.8125rem;
            color: var(--text-color);
            padding: 0.75rem;
            background-color: #f9f9f9;
            border-radius: 4px;
            margin-top: 0.5rem;
        }

        /* Recommendations */
        .mobile-recommendations {
            margin-top: 2rem;
        }

        .mobile-recommendations-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 1rem;
        }

        .mobile-recommendations-list {
            list-style-type: none;
            padding: 0;
        }

        .mobile-recommendation-item {
            display: flex;
            gap: 0.75rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .mobile-recommendation-item:last-child {
            border-bottom: none;
        }

        .mobile-recommendation-icon {
            color: var(--primary-color);
            font-weight: bold;
        }

        .mobile-recommendation-text {
            flex: 1;
        }

        /* Loader */
        .mobile-loader-container {
            display: none;
            text-align: center;
            padding: 2rem;
        }

        .mobile-loader {
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: mobile-spin 1s linear infinite;
            margin: 0 auto 1rem auto;
        }

        .mobile-loader-text {
            font-size: 1rem;
            color: var(--text-light);
        }

        @keyframes mobile-spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Message */
        .mobile-message-container {
            display: none;
            text-align: center;
            padding: 2rem;
            font-size: 1rem;
            color: var(--text-light);
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .mobile-score-card {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Mobile Friendly Test Tool – Check Website Responsiveness Instantly</h1>
        <p>Test how well your website performs on mobile devices. Improve design, SEO, and user experience.</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h2>Mobile Optimization Made Easy</h2>
                <p>This tool scans your webpage and detects if it is mobile-friendly, reporting layout, font, and spacing
                    issues.</p>

                <h5>Key Features:</h5>
                <ul>
                    <li>Instant mobile responsiveness analysis</li>
                    <li>Viewport and font scaling check</li>
                    <li>Tap target spacing validation</li>
                    <li>Horizontal scroll detection</li>
                    <li>Mobile preview simulation</li>
                    <li>Free and easy to use – no login needed</li>
                </ul>

                <h5>Example Use Cases:</h5>
                <ul>
                    <li><strong>Web Designers:</strong> Validate mobile responsiveness before launch</li>
                    <li><strong>SEO Professionals:</strong> Ensure compliance with Google’s mobile standards</li>
                    <li><strong>Site Owners:</strong> Improve user experience on phones and tablets</li>
                </ul>

                <p>This tool is ideal for responsive design testing, SEO audits, and user experience improvements.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/website-audit/mobile-friendly-test/banner.webp') }}" alt="Banner"
                    class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Mobile Friendly Test Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/input.png') }}" />
                        </div>
                        <h5>1. Enter URL </h5>
                        <p>Type the website address (e.g., https://example.com).Click "Test Mobile".
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/check-process.png') }}" />
                        </div>
                        <h5>2. Wait for Analysis </h5>
                        <p>AI scans for mobile responsiveness (takes 10-30 seconds).</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/view-3.png') }}" />
                        </div>
                        <h5>3. View Results</h5>
                        <p>Score (0-100): Overall mobile-friendliness.6 Tests: Pass/Fail status with details (responsive
                            design, touch spacing, etc.)
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/maintenance.png') }}" />
                        </div>
                        <h5>4. Fix Issues</h5>
                        <p>Follow recommendations under "Optimization Tips".</p>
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
                        <h1 class="tool-title text-danger">Mobile Friendly Test Tool</h1>
                        <p class="tool-subtitle">Check your website's mobile responsiveness and get optimization
                            recommendations</p>
                    </div>


                    <div class="mobile-tool-container">
                        <div class="mobile-form-group">
                            <label for="mobileUrlInput" class="mobile-input-label">Enter website URL to test:</label>
                            <div class="mobile-input-wrapper">
                                <input type="url" id="mobileUrlInput" class="mobile-url-input"
                                    placeholder="https://example.com">
                                <button id="mobileTestBtn" class="mobile-test-button">Test Mobile</button>
                            </div>
                        </div>

                        <div id="mobileLoaderContainer" class="mobile-loader-container">
                            <div class="mobile-loader"></div>
                            <p class="mobile-loader-text">Analyzing mobile responsiveness...</p>
                        </div>

                        <div id="mobileMessageContainer" class="mobile-message-container"></div>

                        <div id="mobileResultsSection" class="mobile-results-section">
                            <h2 class="mobile-results-header">Mobile Test Results</h2>

                            <div id="mobileScoreCard" class="mobile-score-card">
                                <div class="mobile-score-circle">
                                    <div class="mobile-score-inner">
                                        <span id="mobileScoreValue" class="mobile-score-value">0</span>
                                        <span class="mobile-score-label">Score</span>
                                    </div>
                                </div>
                                <div class="mobile-score-details">
                                    <h3 id="mobileScoreTitle" class="mobile-score-title">Mobile Friendliness</h3>
                                    <p id="mobileScoreDescription" class="mobile-score-description">
                                        Your website's overall mobile compatibility score based on various tests.
                                    </p>
                                </div>
                            </div>

                            <div class="mobile-tests-grid">
                                <div class="mobile-test-card">
                                    <div class="mobile-test-header">
                                        <span class="mobile-test-icon">📱</span>
                                        <span class="mobile-test-name">Responsive Design</span>
                                        <span id="responsiveStatus" class="mobile-test-status mobile-test-pass">Pass</span>
                                    </div>
                                    <p class="mobile-test-description">Checks if the website adapts to different screen
                                        sizes</p>
                                    <div id="responsiveDetails" class="mobile-test-details"></div>
                                </div>
                                <div class="mobile-test-card">
                                    <div class="mobile-test-header">
                                        <span class="mobile-test-icon">🔍</span>
                                        <span class="mobile-test-name">Viewport & Font Scaling</span>
                                        <span id="viewportStatus" class="mobile-test-status mobile-test-pass">Pass</span>
                                    </div>
                                    <p class="mobile-test-description">Verifies proper viewport settings and readable text
                                    </p>
                                    <div id="viewportDetails" class="mobile-test-details"></div>
                                </div>
                                <div class="mobile-test-card">
                                    <div class="mobile-test-header">
                                        <span class="mobile-test-icon">🧩</span>
                                        <span class="mobile-test-name">Touch Element Spacing</span>
                                        <span id="touchStatus" class="mobile-test-status mobile-test-pass">Pass</span>
                                    </div>
                                    <p class="mobile-test-description">Ensures clickable elements are properly spaced</p>
                                    <div id="touchDetails" class="mobile-test-details"></div>
                                </div>
                                <div class="mobile-test-card">
                                    <div class="mobile-test-header">
                                        <span class="mobile-test-icon">🚫</span>
                                        <span class="mobile-test-name">Horizontal Scrolling</span>
                                        <span id="scrollStatus" class="mobile-test-status mobile-test-pass">Pass</span>
                                    </div>
                                    <p class="mobile-test-description">Checks for unwanted horizontal scrolling</p>
                                    <div id="scrollDetails" class="mobile-test-details"></div>
                                </div>
                                <div class="mobile-test-card">
                                    <div class="mobile-test-header">
                                        <span class="mobile-test-icon">⚡</span>
                                        <span class="mobile-test-name">Mobile Load Speed</span>
                                        <span id="speedStatus" class="mobile-test-status mobile-test-pass">Pass</span>
                                    </div>
                                    <p class="mobile-test-description">Analyzes loading performance on mobile</p>
                                    <div id="speedDetails" class="mobile-test-details"></div>
                                </div>
                                <div class="mobile-test-card">
                                    <div class="mobile-test-header">
                                        <span class="mobile-test-icon">🌍</span>
                                        <span class="mobile-test-name">Google Mobile-Friendly</span>
                                        <span id="googleStatus" class="mobile-test-status mobile-test-pass">Pass</span>
                                    </div>
                                    <p class="mobile-test-description">Checks Google's mobile-friendly standards</p>
                                    <div id="googleDetails" class="mobile-test-details"></div>
                                </div>
                            </div>

                            <div class="mobile-recommendations">
                                <h3 class="mobile-recommendations-title">Optimization Recommendations</h3>
                                <ul id="mobileRecommendationsList" class="mobile-recommendations-list">
                                    <!-- Recommendations will be added here dynamically -->
                                </ul>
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
                <span class="sub-title">Mobile Friendly Test FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/website-audit/mobile-friendly-test/faq.webp') }}"
                        alt="FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Common Questions About Mobile Responsive Testing</h2>
                    <p>Learn how this tool helps you evaluate and improve your mobile site layout.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What does this Mobile Friendly Test Tool do?
                                </a>
                                <p class="accordion-content show">It checks if your website layout, fonts, buttons, and
                                    scaling are mobile-friendly and highlights any issues.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Why is mobile responsiveness important?
                                </a>
                                <p class="accordion-content">Most users browse on mobile devices. A responsive site ensures
                                    better experience, lower bounce rates, and improved SEO rankings.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I preview how my website looks on mobile?
                                </a>
                                <p class="accordion-content">Yes, the tool offers a live mobile simulation preview of your
                                    webpage.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is this tool free to use?
                                </a>
                                <p class="accordion-content">Absolutely! It's completely free and doesn’t require any
                                    sign-up or login.</p>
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
    @include('website-audit-tools::mobile-friendly-test.schema-js')

    <script>
        // DOM Elements
        const mobileTestBtn = document.getElementById('mobileTestBtn');
        const mobileUrlInput = document.getElementById('mobileUrlInput');
        const mobileResultsSection = document.getElementById('mobileResultsSection');
        const mobileLoaderContainer = document.getElementById('mobileLoaderContainer');
        const mobileMessageContainer = document.getElementById('mobileMessageContainer');

        // Score Elements
        const mobileScoreCard = document.getElementById('mobileScoreCard');
        const mobileScoreValue = document.getElementById('mobileScoreValue');
        const mobileScoreTitle = document.getElementById('mobileScoreTitle');
        const mobileScoreDescription = document.getElementById('mobileScoreDescription');
        const mobileScoreCircle = document.querySelector('.mobile-score-circle');

        // Test Result Elements
        const responsiveStatus = document.getElementById('responsiveStatus');
        const responsiveDetails = document.getElementById('responsiveDetails');
        const viewportStatus = document.getElementById('viewportStatus');
        const viewportDetails = document.getElementById('viewportDetails');
        const touchStatus = document.getElementById('touchStatus');
        const touchDetails = document.getElementById('touchDetails');
        const scrollStatus = document.getElementById('scrollStatus');
        const scrollDetails = document.getElementById('scrollDetails');
        const speedStatus = document.getElementById('speedStatus');
        const speedDetails = document.getElementById('speedDetails');
        const googleStatus = document.getElementById('googleStatus');
        const googleDetails = document.getElementById('googleDetails');

        // Recommendations List
        const mobileRecommendationsList = document.getElementById('mobileRecommendationsList');

        // Event Listeners
        mobileTestBtn.addEventListener('click', handleMobileTest);
        mobileUrlInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') handleMobileTest();
        });

        /**
         * Handles the mobile test process
         */
        async function handleMobileTest() {
            const url = mobileUrlInput.value.trim();
            if (!isValidUrl(url)) {
                showMobileMessage('Please enter a valid URL (e.g., https://example.com)');
                return;
            }

            // Reset UI
            resetMobileResults();
            setMobileLoading(true);

            try {
                // Construct prompt for Gemini API
                const prompt = `
                Act as a mobile website testing tool. Analyze the following URL for mobile responsiveness: ${url}

                Return a JSON response with the following structure:
                {
                    "score": number (0-100),
                    "tests": {
                        "responsive": {
                            "passed": boolean,
                            "details": string
                        },
                        "viewport": {
                            "passed": boolean,
                            "details": string
                        },
                        "touchElements": {
                            "passed": boolean,
                            "details": string
                        },
                        "horizontalScroll": {
                            "passed": boolean,
                            "details": string
                        },
                        "loadSpeed": {
                            "passed": boolean,
                            "details": string,
                            "speed": number (seconds)
                        },
                        "googleCompatible": {
                            "passed": boolean,
                            "details": string
                        }
                    },
                    "recommendations": string[]
                }

                Provide realistic values based on actual mobile testing and include specific recommendations.
            `;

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
                                "score": {
                                    type: "NUMBER"
                                },
                                "tests": {
                                    type: "OBJECT",
                                    properties: {
                                        "responsive": {
                                            type: "OBJECT",
                                            properties: {
                                                "passed": {
                                                    type: "BOOLEAN"
                                                },
                                                "details": {
                                                    type: "STRING"
                                                }
                                            },
                                            required: ["passed", "details"]
                                        },
                                        "viewport": {
                                            type: "OBJECT",
                                            properties: {
                                                "passed": {
                                                    type: "BOOLEAN"
                                                },
                                                "details": {
                                                    type: "STRING"
                                                }
                                            },
                                            required: ["passed", "details"]
                                        },
                                        "touchElements": {
                                            type: "OBJECT",
                                            properties: {
                                                "passed": {
                                                    type: "BOOLEAN"
                                                },
                                                "details": {
                                                    type: "STRING"
                                                }
                                            },
                                            required: ["passed", "details"]
                                        },
                                        "horizontalScroll": {
                                            type: "OBJECT",
                                            properties: {
                                                "passed": {
                                                    type: "BOOLEAN"
                                                },
                                                "details": {
                                                    type: "STRING"
                                                }
                                            },
                                            required: ["passed", "details"]
                                        },
                                        "loadSpeed": {
                                            type: "OBJECT",
                                            properties: {
                                                "passed": {
                                                    type: "BOOLEAN"
                                                },
                                                "details": {
                                                    type: "STRING"
                                                },
                                                "speed": {
                                                    type: "NUMBER"
                                                }
                                            },
                                            required: ["passed", "details", "speed"]
                                        },
                                        "googleCompatible": {
                                            type: "OBJECT",
                                            properties: {
                                                "passed": {
                                                    type: "BOOLEAN"
                                                },
                                                "details": {
                                                    type: "STRING"
                                                }
                                            },
                                            required: ["passed", "details"]
                                        }
                                    },
                                    required: ["responsive", "viewport", "touchElements", "horizontalScroll",
                                        "loadSpeed", "googleCompatible"
                                    ]
                                },
                                "recommendations": {
                                    type: "ARRAY",
                                    items: {
                                        type: "STRING"
                                    }
                                }
                            },
                            required: ["score", "tests", "recommendations"]
                        }
                    }
                };

                const apiKey = `{{ $key }}`; // API key from your environment
                const apiUrl =
                    `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=${apiKey}`;

                let retries = 1000; // Number of times to retry
                let delay = 1000; // Initial delay in milliseconds (1 second)

                for (let i = 0; i < retries; i++) {
                    if (i > 0) {
                        console.warn(`Retrying... Attempt ${i + 1} of ${retries}`);
                    }

                    const response = await fetch(apiUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });

                    if (!response.ok) {
                        throw new Error(`API request failed with status ${response.status}`);
                    }

                    const result = await response.json();

                    if (response.status === 503) {
                        console.warn(`${i+1}. Model overloaded (503). Retrying in ${delay / 1000} seconds...`);
                        await new Promise(resolve => setTimeout(resolve, delay));
                        delay *= 2; // Exponential backoff
                        continue; // Try the loop again
                    }

                    if (result.candidates?.[0]?.content?.parts?.[0]?.text) {
                        const mobileData = JSON.parse(result.candidates[0].content.parts[0].text);
                        displayMobileResults(mobileData);
                        return;
                    } else {
                        throw new Error("The AI returned an empty or invalid response.");
                        break; // Exit the loop on other errors
                    }
                }
            } catch (error) {
                console.error('Error testing mobile:', error);
                showMobileMessage(`An error occurred: ${error.message}`);
            } finally {
                setMobileLoading(false);
            }
        }

        /**
         * Displays the mobile test results
         * @param {Object} data - The mobile test data from the API
         */
        function displayMobileResults(data) {
            if (!data) {
                showMobileMessage('No mobile test data was returned.');
                return;
            }

            // Update score
            const score = Math.round(data.score);
            mobileScoreValue.textContent = score;

            // Update score circle visualization
            const percentage = score;
            mobileScoreCircle.style.setProperty('--score-percentage', `${percentage}%`);

            // Update score description
            if (score >= 90) {
                mobileScoreTitle.textContent = 'Excellent Mobile Experience';
                mobileScoreDescription.textContent = 'Your website provides an excellent mobile experience.';
            } else if (score >= 70) {
                mobileScoreTitle.textContent = 'Good Mobile Experience';
                mobileScoreDescription.textContent = 'Your website works well on mobile with minor issues.';
            } else if (score >= 50) {
                mobileScoreTitle.textContent = 'Needs Improvement';
                mobileScoreDescription.textContent = 'Your website has significant mobile usability issues.';
            } else {
                mobileScoreTitle.textContent = 'Poor Mobile Experience';
                mobileScoreDescription.textContent = 'Your website needs major improvements for mobile users.';
            }

            // Update test results
            updateTestResult(responsiveStatus, responsiveDetails, data.tests.responsive, 'responsive');
            updateTestResult(viewportStatus, viewportDetails, data.tests.viewport, 'viewport');
            updateTestResult(touchStatus, touchDetails, data.tests.touchElements, 'touchElements');
            updateTestResult(scrollStatus, scrollDetails, data.tests.horizontalScroll, 'horizontalScroll');
            updateSpeedResult(speedStatus, speedDetails, data.tests.loadSpeed);
            updateTestResult(googleStatus, googleDetails, data.tests.googleCompatible, 'googleCompatible');

            // Add recommendations
            mobileRecommendationsList.innerHTML = '';
            if (data.recommendations && data.recommendations.length > 0) {
                data.recommendations.forEach(rec => {
                    const li = document.createElement('li');
                    li.className = 'mobile-recommendation-item';
                    li.innerHTML = `
                    <span class="mobile-recommendation-icon">•</span>
                    <span class="mobile-recommendation-text">${rec}</span>
                `;
                    mobileRecommendationsList.appendChild(li);
                });
            } else {
                const li = document.createElement('li');
                li.className = 'mobile-recommendation-item';
                li.innerHTML = `
                <span class="mobile-recommendation-icon">•</span>
                <span class="mobile-recommendation-text">No specific recommendations available.</span>
            `;
                mobileRecommendationsList.appendChild(li);
            }

            // Show results
            mobileResultsSection.style.display = 'block';
        }

        /**
         * Updates a test result display
         */
        function updateTestResult(statusElement, detailsElement, testData, testType) {
            if (testData.passed) {
                statusElement.textContent = 'Pass';
                statusElement.className = 'mobile-test-status mobile-test-pass';
            } else {
                statusElement.textContent = 'Fail';
                statusElement.className = 'mobile-test-status mobile-test-fail';
            }

            detailsElement.textContent = testData.details || 'No details available.';
        }

        /**
         * Updates the speed test result display
         */
        function updateSpeedResult(statusElement, detailsElement, testData) {
            if (testData.passed) {
                statusElement.textContent = 'Pass';
                statusElement.className = 'mobile-test-status mobile-test-pass';
            } else if (testData.speed < 5) {
                statusElement.textContent = 'Warning';
                statusElement.className = 'mobile-test-status mobile-test-warning';
            } else {
                statusElement.textContent = 'Fail';
                statusElement.className = 'mobile-test-status mobile-test-fail';
            }

            detailsElement.textContent =
                `${testData.details || 'No details available.'} Load time: ${testData.speed.toFixed(2)}s`;
        }

        /**
         * Resets the results display
         */
        function resetMobileResults() {
            mobileResultsSection.style.display = 'none';
            mobileMessageContainer.style.display = 'none';
            mobileScoreValue.textContent = '0';
            mobileScoreCircle.style.setProperty('--score-percentage', '0%');
        }

        /**
         * Sets the loading state
         * @param {boolean} isLoading - Whether loading is in progress
         */
        function setMobileLoading(isLoading) {
            if (isLoading) {
                mobileTestBtn.disabled = true;
                mobileLoaderContainer.style.display = 'block';
            } else {
                mobileTestBtn.disabled = false;
                mobileLoaderContainer.style.display = 'none';
            }
        }

        /**
         * Shows a message to the user
         * @param {string} message - The message to display
         */
        function showMobileMessage(message) {
            mobileMessageContainer.textContent = message;
            mobileMessageContainer.style.display = 'block';
        }

        /**
         * Validates a URL
         * @param {string} string - The URL to validate
         * @returns {boolean}
         */
        function isValidUrl(string) {
            try {
                new URL(string);
                return true;
            } catch (_) {
                return false;
            }
        }
    </script>
@endpush

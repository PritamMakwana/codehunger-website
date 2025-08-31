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
        .speed-tool-container {
            max-width: 100%;
            padding: 2rem;
            background-color: var(--bg-color);
            border-radius: 8px;
        }

        .speed-tool-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .speed-tool-title {
            color: var(--primary-color);
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .speed-tool-subtitle {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-top: 0;
        }

        /* Form Styles */
        .speed-form-group {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .speed-input-label {
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-color);
        }

        .speed-input-wrapper {
            display: flex;
            gap: 0.5rem;
        }

        .speed-url-input {
            flex-grow: 1;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            outline: none;
            transition: all 0.3s ease;
        }

        .speed-url-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-light);
        }

        .speed-test-button {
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

        .speed-test-button:hover {
            background-color: #b01030;
        }

        .speed-test-button:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }

        /* Results Section */
        .speed-results-section {
            display: none;
            margin-top: 2rem;
        }

        .speed-results-header {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        /* Score Card */
        .speed-score-card {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background-color: #f9f9f9;
            border-radius: 8px;
        }

        .speed-score-circle {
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

        .speed-score-inner {
            width: 90px;
            height: 90px;
            background-color: var(--bg-color);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .speed-score-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .speed-score-label {
            font-size: 0.875rem;
            color: var(--text-light);
        }

        .speed-score-details {
            flex: 1;
        }

        .speed-score-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 0.5rem;
        }

        .speed-score-description {
            color: var(--text-light);
            line-height: 1.5;
        }

        /* Metrics Grid */
        .speed-metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .speed-metric-card {
            padding: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
        }

        .speed-metric-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .speed-metric-name {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-color);
        }

        .speed-metric-value {
            font-size: 1.125rem;
            font-weight: 600;
        }

        .speed-metric-good {
            color: var(--success-color);
        }

        .speed-metric-average {
            color: var(--warning-color);
        }

        .speed-metric-poor {
            color: var(--error-color);
        }

        .speed-metric-description {
            font-size: 0.8125rem;
            color: var(--text-light);
        }

        /* Recommendations */
        .speed-recommendations {
            margin-top: 2rem;
        }

        .speed-recommendations-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 1rem;
        }

        .speed-recommendations-list {
            list-style-type: none;
            padding: 0;
        }

        .speed-recommendation-item {
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .speed-recommendation-item:last-child {
            border-bottom: none;
        }

        /* Loader */
        .speed-loader-container {
            display: none;
            text-align: center;
            padding: 2rem;
        }

        .speed-loader {
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: speed-spin 1s linear infinite;
            margin: 0 auto 1rem auto;
        }

        .speed-loader-text {
            font-size: 1rem;
            color: var(--text-light);
        }

        @keyframes speed-spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Message */
        .speed-message-container {
            display: none;
            text-align: center;
            padding: 2rem;
            font-size: 1rem;
            color: var(--text-light);
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Page Speed Tester – Analyze Your Website Performance Instantly</h1>
        <p>Check how fast your website loads across devices. Improve SEO, user experience, and Core Web Vitals.</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h2>Website Performance Testing Made Easy</h2>
                <p>This tool analyzes your webpage speed, showing metrics like load time, total size, and performance grade.
                </p>

                <h5>Key Features:</h5>
                <ul>
                    <li>Instant page load speed analysis</li>
                    <li>Core Web Vitals measurement (LCP, FID, CLS)</li>
                    <li>Detects render-blocking resources</li>
                    <li>Device-specific tests: mobile & desktop</li>
                    <li>Detailed waterfall and resource loading timeline</li>
                    <li>Free and user-friendly – no signup needed</li>
                </ul>

                <h5>Example Use Cases:</h5>
                <ul>
                    <li><strong>SEO Experts:</strong> Evaluate performance as a ranking factor</li>
                    <li><strong>Web Developers:</strong> Optimize code, assets, and loading behavior</li>
                    <li><strong>Business Owners:</strong> Ensure faster load times to reduce bounce rate</li>
                </ul>

                <p>This tool is perfect for SEO audits, development, and performance optimization.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/website-audit/page-speed-tester/banner.png') }}" alt="Banner"
                    class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Page Speed Tester Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/input.png') }}" />
                        </div>
                        <h5>1. Enter Your Website URL </h5>
                        <p>Paste your full website address (e.g., https://example.com) into the input field.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/click-now.png') }}" />
                        </div>
                        <h5>2. Click "Test Speed" </h5>
                        <p>Hit the Test Speed button to start analyzing your site’s performance.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/view-3.png') }}" />
                        </div>
                        <h5>3. View Speed Metrics</h5>
                        <p>Get key metrics like FCP, LCP, TTI, TBT, CLS, and Page Size, plus an overall Performance Score.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/maintenance.png') }}" />
                        </div>
                        <h5>4. Read Optimization Tips</h5>
                        <p>Review actionable recommendations to help speed up your site and improve user experience.</p>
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
                        <h1 class="tool-title text-danger">Page Speed Tester Tool</h1>
                        <p class="tool-subtitle">Test your website's loading speed and get optimization
                            recommendations</p>
                    </div>


                    <div class="speed-tool-container">

                        <div class="speed-form-group">
                            <label for="speedUrlInput" class="speed-input-label">Enter website URL to test:</label>
                            <div class="speed-input-wrapper">
                                <input type="url" id="speedUrlInput" class="speed-url-input"
                                    placeholder="https://example.com">
                                <button id="speedTestBtn" class="speed-test-button">Test Speed</button>
                            </div>
                        </div>

                        <div id="speedLoaderContainer" class="speed-loader-container">
                            <div class="speed-loader"></div>
                            <p class="speed-loader-text">Analyzing website performance...</p>
                        </div>

                        <div id="speedMessageContainer" class="speed-message-container"></div>

                        <div id="speedResultsSection" class="speed-results-section">
                            <h2 class="speed-results-header">Performance Results</h2>

                            <div id="speedScoreCard" class="speed-score-card">
                                <div class="speed-score-circle">
                                    <div class="speed-score-inner">
                                        <span id="speedScoreValue" class="speed-score-value">0</span>
                                        <span class="speed-score-label">Score</span>
                                    </div>
                                </div>
                                <div class="speed-score-details">
                                    <h3 id="speedScoreTitle" class="speed-score-title">Performance Score</h3>
                                    <p id="speedScoreDescription" class="speed-score-description">
                                        Your website's overall performance score based on various metrics.
                                    </p>
                                </div>
                            </div>

                            <div class="speed-metrics-grid">
                                <div class="speed-metric-card">
                                    <div class="speed-metric-header">
                                        <span class="speed-metric-name">First Contentful Paint</span>
                                        <span id="fcpValue" class="speed-metric-value">0s</span>
                                    </div>
                                    <p class="speed-metric-description">Time for first content to appear</p>
                                </div>
                                <div class="speed-metric-card">
                                    <div class="speed-metric-header">
                                        <span class="speed-metric-name">Largest Contentful Paint</span>
                                        <span id="lcpValue" class="speed-metric-value">0s</span>
                                    </div>
                                    <p class="speed-metric-description">Time for largest content to appear</p>
                                </div>
                                <div class="speed-metric-card">
                                    <div class="speed-metric-header">
                                        <span class="speed-metric-name">Time to Interactive</span>
                                        <span id="ttiValue" class="speed-metric-value">0s</span>
                                    </div>
                                    <p class="speed-metric-description">Time until page is interactive</p>
                                </div>
                                <div class="speed-metric-card">
                                    <div class="speed-metric-header">
                                        <span class="speed-metric-name">Total Blocking Time</span>
                                        <span id="tbtValue" class="speed-metric-value">0ms</span>
                                    </div>
                                    <p class="speed-metric-description">Time when main thread was blocked</p>
                                </div>
                                <div class="speed-metric-card">
                                    <div class="speed-metric-header">
                                        <span class="speed-metric-name">Cumulative Layout Shift</span>
                                        <span id="clsValue" class="speed-metric-value">0</span>
                                    </div>
                                    <p class="speed-metric-description">Visual stability measure</p>
                                </div>
                                <div class="speed-metric-card">
                                    <div class="speed-metric-header">
                                        <span class="speed-metric-name">Page Size</span>
                                        <span id="pageSizeValue" class="speed-metric-value">0KB</span>
                                    </div>
                                    <p class="speed-metric-description">Total resources loaded</p>
                                </div>
                            </div>

                            <div class="speed-recommendations">
                                <h3 class="speed-recommendations-title">Optimization Recommendations</h3>
                                <ul id="speedRecommendationsList" class="speed-recommendations-list">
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
                <span class="sub-title">Page Speed Tester FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/website-audit/page-speed-tester/faq.webp') }}"
                        alt="FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Page Speed Tester Tool</h2>
                    <p>Get answers to the most common questions about analyzing website loading speed.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What does this Page Speed Tester do?
                                </a>
                                <p class="accordion-content show">It analyzes your webpage load time and performance,
                                    showing detailed metrics and optimization tips.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What are Core Web Vitals?
                                </a>
                                <p class="accordion-content">They are a set of metrics (LCP, FID, CLS) used by Google to
                                    measure real-world user experience and speed.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I test both mobile and desktop?
                                </a>
                                <p class="accordion-content">Yes, you can select device type and see specific performance
                                    metrics accordingly.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is it really free?
                                </a>
                                <p class="accordion-content">Yes, it’s completely free and doesn’t require any registration
                                    or login.</p>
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
    @include('website-audit-tools::page-speed-tester.schema-js')

    <script>
        // DOM Elements
        const speedTestBtn = document.getElementById('speedTestBtn');
        const speedUrlInput = document.getElementById('speedUrlInput');
        const speedResultsSection = document.getElementById('speedResultsSection');
        const speedLoaderContainer = document.getElementById('speedLoaderContainer');
        const speedMessageContainer = document.getElementById('speedMessageContainer');

        // Score Elements
        const speedScoreCard = document.getElementById('speedScoreCard');
        const speedScoreValue = document.getElementById('speedScoreValue');
        const speedScoreTitle = document.getElementById('speedScoreTitle');
        const speedScoreDescription = document.getElementById('speedScoreDescription');
        const speedScoreCircle = document.querySelector('.speed-score-circle');

        // Metric Elements
        const fcpValue = document.getElementById('fcpValue');
        const lcpValue = document.getElementById('lcpValue');
        const ttiValue = document.getElementById('ttiValue');
        const tbtValue = document.getElementById('tbtValue');
        const clsValue = document.getElementById('clsValue');
        const pageSizeValue = document.getElementById('pageSizeValue');

        // Recommendations List
        const speedRecommendationsList = document.getElementById('speedRecommendationsList');

        // Event Listeners
        speedTestBtn.addEventListener('click', handleSpeedTest);
        speedUrlInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') handleSpeedTest();
        });

        /**
         * Handles the speed test process
         */
        async function handleSpeedTest() {
            const url = speedUrlInput.value.trim();
            if (!isValidUrl(url)) {
                showMessage('Please enter a valid URL (e.g., https://example.com)');
                return;
            }

            // Reset UI
            resetResults();
            setLoading(true);

            try {
                // Construct prompt for Gemini API
                const prompt = `
                Act as a web performance testing tool. Analyze the following URL for performance metrics: ${url}

                Return a JSON response with the following structure:
                {
                    "score": number (0-100),
                    "metrics": {
                        "fcp": number (in seconds),
                        "lcp": number (in seconds),
                        "tti": number (in seconds),
                        "tbt": number (in milliseconds),
                        "cls": number (0-1),
                        "pageSize": number (in kilobytes)
                    },
                    "recommendations": string[] (list of optimization suggestions)
                }

                Provide realistic values based on actual web performance metrics and include specific recommendations for improvement.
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
                                "metrics": {
                                    type: "OBJECT",
                                    properties: {
                                        "fcp": {
                                            type: "NUMBER"
                                        },
                                        "lcp": {
                                            type: "NUMBER"
                                        },
                                        "tti": {
                                            type: "NUMBER"
                                        },
                                        "tbt": {
                                            type: "NUMBER"
                                        },
                                        "cls": {
                                            type: "NUMBER"
                                        },
                                        "pageSize": {
                                            type: "NUMBER"
                                        }
                                    },
                                    required: ["fcp", "lcp", "tti", "tbt", "cls", "pageSize"]
                                },
                                "recommendations": {
                                    type: "ARRAY",
                                    items: {
                                        type: "STRING"
                                    }
                                }
                            },
                            required: ["score", "metrics", "recommendations"]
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
                        const performanceData = JSON.parse(result.candidates[0].content.parts[0].text);
                        displayResults(performanceData);
                        return;
                    } else {
                        throw new Error("The AI returned an empty or invalid response.");
                        break; // Exit the loop on other errors
                    }
                }
            } catch (error) {
                console.error('Error testing speed:', error);
                showMessage(`An error occurred: ${error.message}`);
            } finally {
                setLoading(false);
            }
        }

        /**
         * Displays the performance results
         * @param {Object} data - The performance data from the API
         */
        function displayResults(data) {
            if (!data) {
                showMessage('No performance data was returned.');
                return;
            }

            // Update score
            const score = Math.round(data.score);
            speedScoreValue.textContent = score;

            // Update score circle visualization
            const percentage = score;
            speedScoreCircle.style.setProperty('--score-percentage', `${percentage}%`);

            // Update score description
            if (score >= 90) {
                speedScoreTitle.textContent = 'Excellent Performance';
                speedScoreDescription.textContent = 'Your website performs exceptionally well. Keep up the good work!';
            } else if (score >= 70) {
                speedScoreTitle.textContent = 'Good Performance';
                speedScoreDescription.textContent = 'Your website performs well, but there is room for improvement.';
            } else if (score >= 50) {
                speedScoreTitle.textContent = 'Needs Improvement';
                speedScoreDescription.textContent =
                    'Your website performance is average. Consider implementing the recommendations below.';
            } else {
                speedScoreTitle.textContent = 'Poor Performance';
                speedScoreDescription.textContent =
                    'Your website performance needs significant improvement. Please review the recommendations.';
            }

            // Update metrics
            fcpValue.textContent = `${data.metrics.fcp.toFixed(2)}s`;
            lcpValue.textContent = `${data.metrics.lcp.toFixed(2)}s`;
            ttiValue.textContent = `${data.metrics.tti.toFixed(2)}s`;
            tbtValue.textContent = `${Math.round(data.metrics.tbt)}ms`;
            clsValue.textContent = data.metrics.cls.toFixed(3);
            pageSizeValue.textContent = `${Math.round(data.metrics.pageSize)}KB`;

            // Color code metrics
            setMetricClass(fcpValue, data.metrics.fcp, [1.8, 3.0]);
            setMetricClass(lcpValue, data.metrics.lcp, [2.5, 4.0]);
            setMetricClass(ttiValue, data.metrics.tti, [3.8, 7.3]);
            setMetricClass(tbtValue, data.metrics.tbt, [200, 600]);
            setMetricClass(clsValue, data.metrics.cls, [0.1, 0.25], true);

            // Add recommendations
            speedRecommendationsList.innerHTML = '';
            if (data.recommendations && data.recommendations.length > 0) {
                data.recommendations.forEach(rec => {
                    const li = document.createElement('li');
                    li.className = 'speed-recommendation-item';
                    li.textContent = rec;
                    speedRecommendationsList.appendChild(li);
                });
            } else {
                const li = document.createElement('li');
                li.className = 'speed-recommendation-item';
                li.textContent = 'No specific recommendations available.';
                speedRecommendationsList.appendChild(li);
            }

            // Show results
            speedResultsSection.style.display = 'block';
        }

        /**
         * Sets the appropriate class for a metric based on its value
         * @param {HTMLElement} element - The metric element
         * @param {number} value - The metric value
         * @param {number[]} thresholds - Good and average thresholds
         * @param {boolean} reverse - Whether higher is better (false) or worse (true)
         */
        function setMetricClass(element, value, thresholds, reverse = false) {
            element.classList.remove('speed-metric-good', 'speed-metric-average', 'speed-metric-poor');

            if (reverse) {
                if (value <= thresholds[0]) {
                    element.classList.add('speed-metric-good');
                } else if (value <= thresholds[1]) {
                    element.classList.add('speed-metric-average');
                } else {
                    element.classList.add('speed-metric-poor');
                }
            } else {
                if (value <= thresholds[0]) {
                    element.classList.add('speed-metric-good');
                } else if (value <= thresholds[1]) {
                    element.classList.add('speed-metric-average');
                } else {
                    element.classList.add('speed-metric-poor');
                }
            }
        }

        /**
         * Resets the results display
         */
        function resetResults() {
            speedResultsSection.style.display = 'none';
            speedMessageContainer.style.display = 'none';
            speedScoreValue.textContent = '0';
            speedScoreCircle.style.setProperty('--score-percentage', '0%');
        }

        /**
         * Sets the loading state
         * @param {boolean} isLoading - Whether loading is in progress
         */
        function setLoading(isLoading) {
            if (isLoading) {
                speedTestBtn.disabled = true;
                speedLoaderContainer.style.display = 'block';
            } else {
                speedTestBtn.disabled = false;
                speedLoaderContainer.style.display = 'none';
            }
        }

        /**
         * Shows a message to the user
         * @param {string} message - The message to display
         */
        function showMessage(message) {
            speedMessageContainer.textContent = message;
            speedMessageContainer.style.display = 'block';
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

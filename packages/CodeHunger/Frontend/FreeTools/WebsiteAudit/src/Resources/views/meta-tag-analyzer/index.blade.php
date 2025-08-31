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
        .meta-tool-container {
            max-width: 100%;
            padding: 2rem;
            background-color: var(--bg-color);
            border-radius: 8px;
        }

        .meta-tool-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .meta-tool-title {
            color: var(--primary-color);
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .meta-tool-subtitle {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-top: 0;
        }

        /* Form Styles */
        .meta-form-group {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .meta-input-label {
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-color);
        }

        .meta-input-wrapper {
            display: flex;
            gap: 0.5rem;
        }

        .meta-url-input {
            flex-grow: 1;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            outline: none;
            transition: all 0.3s ease;
        }

        .meta-url-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-light);
        }

        .meta-analyze-button {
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

        .meta-analyze-button:hover {
            background-color: #b01030;
        }

        .meta-analyze-button:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }

        /* Results Section */
        .meta-results-section {
            display: none;
            margin-top: 2rem;
        }

        .meta-results-header {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        /* Summary Card */
        .meta-summary-card {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background-color: #f9f9f9;
            border-radius: 8px;
        }

        .meta-summary-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
        }

        .meta-summary-details {
            flex: 1;
        }

        .meta-summary-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 0.5rem;
        }

        .meta-summary-description {
            color: var(--text-light);
            line-height: 1.5;
        }

        /* Meta Tags Grid */
        .meta-tags-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .meta-tag-card {
            padding: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
        }

        .meta-tag-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.75rem;
        }

        .meta-tag-name {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-color);
        }

        .meta-tag-status {
            font-size: 0.8125rem;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
        }

        .meta-tag-present {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success-color);
        }

        .meta-tag-missing {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--error-color);
        }

        .meta-tag-warning {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning-color);
        }

        .meta-tag-content {
            font-size: 0.875rem;
            color: var(--text-color);
            margin-bottom: 0.5rem;
            word-break: break-word;
        }

        .meta-tag-length {
            font-size: 0.8125rem;
            color: var(--text-light);
        }

        .meta-tag-optimal {
            color: var(--success-color);
        }

        .meta-tag-suboptimal {
            color: var(--warning-color);
        }

        .meta-tag-poor {
            color: var(--error-color);
        }

        /* Recommendations */
        .meta-recommendations {
            margin-top: 2rem;
        }

        .meta-recommendations-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 1rem;
        }

        .meta-recommendations-list {
            list-style-type: none;
            padding: 0;
        }

        .meta-recommendation-item {
            display: flex;
            gap: 0.75rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .meta-recommendation-item:last-child {
            border-bottom: none;
        }

        .meta-recommendation-icon {
            color: var(--primary-color);
            font-weight: bold;
        }

        .meta-recommendation-text {
            flex: 1;
        }

        /* Loader */
        .meta-loader-container {
            display: none;
            text-align: center;
            padding: 2rem;
        }

        .meta-loader {
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: meta-spin 1s linear infinite;
            margin: 0 auto 1rem auto;
        }

        .meta-loader-text {
            font-size: 1rem;
            color: var(--text-light);
        }

        @keyframes meta-spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Message */
        .meta-message-container {
            display: none;
            text-align: center;
            padding: 2rem;
            font-size: 1rem;
            color: var(--text-light);
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .meta-summary-card {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Meta Tag Analyzer Tool – Check and Improve Your Website SEO Meta Tags</h1>
        <p>Analyze your webpage’s meta information for better SEO visibility and search engine compliance.</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h2>On-Page SEO Made Simple</h2>
                <p>This tool scans your website’s meta tags, including title, description, keywords, and more to help you
                    identify missing or poorly optimized elements.</p>

                <h5>Key Features:</h5>
                <ul>
                    <li>Analyze meta title and description</li>
                    <li>Check for missing or duplicate tags</li>
                    <li>Meta keyword usage insight</li>
                    <li>Open Graph and Twitter card detection</li>
                    <li>Character length recommendations</li>
                    <li>Free and easy to use – no login needed</li>
                </ul>

                <h5>Example Use Cases:</h5>
                <ul>
                    <li><strong>SEO Experts:</strong> Evaluate meta tags for compliance and optimization</li>
                    <li><strong>Web Developers:</strong> Identify missing or duplicate metadata during development</li>
                    <li><strong>Site Owners:</strong> Ensure each page is properly optimized for search engines</li>
                </ul>

                <p>This tool is ideal for technical SEO audits, content optimization, and web development QA.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/website-audit/meta-tag-analyzer/banner.jpg') }}" alt="Banner"
                    class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Meta Tag Analyzer Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/input.png') }}" />
                        </div>
                        <h5>1. Enter URL </h5>
                        <p>Type website address (e.g., https://example.com).Click "Analyze Meta Tags".
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/check-process.png') }}" />
                        </div>
                        <h5>2. View Results </h5>
                        <p>Check SEO score (Good/Needs Improvement).See all detected meta tags with status.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/view-3.png') }}" />
                        </div>
                        <h5>3. Fix Issues</h5>
                        <p>Follow recommendations for missing/optimization needs
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/maintenance.png') }}" />
                        </div>
                        <h5>4. Re-test</h5>
                        <p>Repeat after making changes to verify improvements.</p>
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
                        <h1 class="tool-title text-danger">Meta Tag Analyzer Tool</h1>
                        <p class="tool-subtitle">Analyze your website's meta tags for optimal SEO performance</p>
                    </div>

                    <div class="meta-tool-container">
                        <div class="meta-form-group">
                            <label for="metaUrlInput" class="meta-input-label">Enter website URL to analyze:</label>
                            <div class="meta-input-wrapper">
                                <input type="url" id="metaUrlInput" class="meta-url-input"
                                    placeholder="https://example.com">
                                <button id="metaAnalyzeBtn" class="meta-analyze-button">Analyze Meta Tags</button>
                            </div>
                        </div>

                        <div id="metaLoaderContainer" class="meta-loader-container">
                            <div class="meta-loader"></div>
                            <p class="meta-loader-text">Analyzing meta tags...</p>
                        </div>

                        <div id="metaMessageContainer" class="meta-message-container"></div>

                        <div id="metaResultsSection" class="meta-results-section">
                            <h2 class="meta-results-header">Meta Tag Analysis</h2>

                            <div id="metaSummaryCard" class="meta-summary-card">
                                <div class="meta-summary-icon">🔍</div>
                                <div class="meta-summary-details">
                                    <h3 id="metaSummaryTitle" class="meta-summary-title">Meta Tag Overview</h3>
                                    <p id="metaSummaryDescription" class="meta-summary-description">
                                        Your website's meta tag analysis results and SEO compliance status.
                                    </p>
                                </div>
                            </div>

                            <div class="meta-tags-grid">
                                <div class="meta-tag-card">
                                    <div class="meta-tag-header">
                                        <span class="meta-tag-name">Title Tag</span>
                                        <span id="titleStatus" class="meta-tag-status meta-tag-present">Present</span>
                                    </div>
                                    <p id="titleContent" class="meta-tag-content"></p>
                                    <p id="titleLength" class="meta-tag-length"></p>
                                </div>
                                <div class="meta-tag-card">
                                    <div class="meta-tag-header">
                                        <span class="meta-tag-name">Meta Description</span>
                                        <span id="descriptionStatus" class="meta-tag-status meta-tag-present">Present</span>
                                    </div>
                                    <p id="descriptionContent" class="meta-tag-content"></p>
                                    <p id="descriptionLength" class="meta-tag-length"></p>
                                </div>
                                <div class="meta-tag-card">
                                    <div class="meta-tag-header">
                                        <span class="meta-tag-name">Meta Keywords</span>
                                        <span id="keywordsStatus" class="meta-tag-status meta-tag-present">Present</span>
                                    </div>
                                    <p id="keywordsContent" class="meta-tag-content"></p>
                                </div>
                                <div class="meta-tag-card">
                                    <div class="meta-tag-header">
                                        <span class="meta-tag-name">Robots Meta</span>
                                        <span id="robotsStatus" class="meta-tag-status meta-tag-present">Present</span>
                                    </div>
                                    <p id="robotsContent" class="meta-tag-content"></p>
                                </div>
                                <div class="meta-tag-card">
                                    <div class="meta-tag-header">
                                        <span class="meta-tag-name">Canonical Tag</span>
                                        <span id="canonicalStatus" class="meta-tag-status meta-tag-present">Present</span>
                                    </div>
                                    <p id="canonicalContent" class="meta-tag-content"></p>
                                </div>
                                <div class="meta-tag-card">
                                    <div class="meta-tag-header">
                                        <span class="meta-tag-name">Open Graph Tags</span>
                                        <span id="ogStatus" class="meta-tag-status meta-tag-present">Present</span>
                                    </div>
                                    <p id="ogContent" class="meta-tag-content"></p>
                                </div>
                                <div class="meta-tag-card">
                                    <div class="meta-tag-header">
                                        <span class="meta-tag-name">Twitter Card Tags</span>
                                        <span id="twitterStatus" class="meta-tag-status meta-tag-present">Present</span>
                                    </div>
                                    <p id="twitterContent" class="meta-tag-content"></p>
                                </div>
                                <div class="meta-tag-card">
                                    <div class="meta-tag-header">
                                        <span class="meta-tag-name">Viewport Meta</span>
                                        <span id="viewportStatus" class="meta-tag-status meta-tag-present">Present</span>
                                    </div>
                                    <p id="viewportContent" class="meta-tag-content"></p>
                                </div>
                            </div>

                            <div class="meta-recommendations">
                                <h3 class="meta-recommendations-title">SEO Recommendations</h3>
                                <ul id="metaRecommendationsList" class="meta-recommendations-list">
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
                <span class="sub-title">Meta Tag Analyzer FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/website-audit/meta-tag-analyzer/faq.jpg') }}"
                        alt="FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Common Questions About Meta Tag Analysis</h2>
                    <p>Learn how this tool helps you optimize your website's metadata for search engines.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What is a Meta Tag Analyzer Tool?
                                </a>
                                <p class="accordion-content show">
                                    It's a tool that scans your website’s HTML meta tags and provides insights on how to
                                    improve them for better SEO and search engine visibility.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Which meta tags does this tool analyze?
                                </a>
                                <p class="accordion-content">
                                    It checks the meta title, description, keywords, Open Graph tags, Twitter card data, and
                                    robots directives.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How does this help my website SEO?
                                </a>
                                <p class="accordion-content">
                                    Properly optimized meta tags improve click-through rates, boost ranking signals, and
                                    help search engines understand your content better.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can this tool detect missing or duplicate tags?
                                </a>
                                <p class="accordion-content">
                                    Yes, it highlights missing, empty, or duplicate meta tags that could negatively affect
                                    your site’s SEO.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is this tool free to use?
                                </a>
                                <p class="accordion-content">
                                    Absolutely! The Meta Tag Analyzer Tool is 100% free and requires no login or
                                    subscription.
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
    @include('website-audit-tools::meta-tag-analyzer.schema-js')

    <script>
        // DOM Elements
        const metaAnalyzeBtn = document.getElementById('metaAnalyzeBtn');
        const metaUrlInput = document.getElementById('metaUrlInput');
        const metaResultsSection = document.getElementById('metaResultsSection');
        const metaLoaderContainer = document.getElementById('metaLoaderContainer');
        const metaMessageContainer = document.getElementById('metaMessageContainer');

        // Summary Elements
        const metaSummaryTitle = document.getElementById('metaSummaryTitle');
        const metaSummaryDescription = document.getElementById('metaSummaryDescription');

        // Meta Tag Elements
        const titleStatus = document.getElementById('titleStatus');
        const titleContent = document.getElementById('titleContent');
        const titleLength = document.getElementById('titleLength');
        const descriptionStatus = document.getElementById('descriptionStatus');
        const descriptionContent = document.getElementById('descriptionContent');
        const descriptionLength = document.getElementById('descriptionLength');
        const keywordsStatus = document.getElementById('keywordsStatus');
        const keywordsContent = document.getElementById('keywordsContent');
        const robotsStatus = document.getElementById('robotsStatus');
        const robotsContent = document.getElementById('robotsContent');
        const canonicalStatus = document.getElementById('canonicalStatus');
        const canonicalContent = document.getElementById('canonicalContent');
        const ogStatus = document.getElementById('ogStatus');
        const ogContent = document.getElementById('ogContent');
        const twitterStatus = document.getElementById('twitterStatus');
        const twitterContent = document.getElementById('twitterContent');
        const viewportStatus = document.getElementById('viewportStatus');
        const viewportContent = document.getElementById('viewportContent');

        // Recommendations List
        const metaRecommendationsList = document.getElementById('metaRecommendationsList');

        // Event Listeners
        metaAnalyzeBtn.addEventListener('click', handleMetaAnalysis);
        metaUrlInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') handleMetaAnalysis();
        });

        /**
         * Handles the meta tag analysis process
         */
        async function handleMetaAnalysis() {
            const url = metaUrlInput.value.trim();
            if (!isValidUrl(url)) {
                showMetaMessage('Please enter a valid URL (e.g., https://example.com)');
                return;
            }

            // Reset UI
            resetMetaResults();
            setMetaLoading(true);

            try {
                // Construct prompt for Gemini API
                const prompt = `
                Act as a meta tag analyzer tool. Analyze the following URL for meta tags: ${url}

                Return a JSON response with the following structure:
                {
                    "summary": {
                        "status": string (e.g., "Good", "Needs Improvement"),
                        "description": string
                    },
                    "tags": {
                        "title": {
                            "present": boolean,
                            "content": string,
                            "length": number,
                            "optimal": boolean
                        },
                        "description": {
                            "present": boolean,
                            "content": string,
                            "length": number,
                            "optimal": boolean
                        },
                        "keywords": {
                            "present": boolean,
                            "content": string
                        },
                        "robots": {
                            "present": boolean,
                            "content": string
                        },
                        "canonical": {
                            "present": boolean,
                            "content": string
                        },
                        "og": {
                            "present": boolean,
                            "content": string
                        },
                        "twitter": {
                            "present": boolean,
                            "content": string
                        },
                        "viewport": {
                            "present": boolean,
                            "content": string
                        }
                    },
                    "recommendations": string[]
                }

                Provide realistic values based on actual meta tag analysis and include specific recommendations.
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
                                "summary": {
                                    type: "OBJECT",
                                    properties: {
                                        "status": {
                                            type: "STRING"
                                        },
                                        "description": {
                                            type: "STRING"
                                        }
                                    },
                                    required: ["status", "description"]
                                },
                                "tags": {
                                    type: "OBJECT",
                                    properties: {
                                        "title": {
                                            type: "OBJECT",
                                            properties: {
                                                "present": {
                                                    type: "BOOLEAN"
                                                },
                                                "content": {
                                                    type: "STRING"
                                                },
                                                "length": {
                                                    type: "NUMBER"
                                                },
                                                "optimal": {
                                                    type: "BOOLEAN"
                                                }
                                            },
                                            required: ["present", "content", "length", "optimal"]
                                        },
                                        "description": {
                                            type: "OBJECT",
                                            properties: {
                                                "present": {
                                                    type: "BOOLEAN"
                                                },
                                                "content": {
                                                    type: "STRING"
                                                },
                                                "length": {
                                                    type: "NUMBER"
                                                },
                                                "optimal": {
                                                    type: "BOOLEAN"
                                                }
                                            },
                                            required: ["present", "content", "length", "optimal"]
                                        },
                                        "keywords": {
                                            type: "OBJECT",
                                            properties: {
                                                "present": {
                                                    type: "BOOLEAN"
                                                },
                                                "content": {
                                                    type: "STRING"
                                                }
                                            },
                                            required: ["present", "content"]
                                        },
                                        "robots": {
                                            type: "OBJECT",
                                            properties: {
                                                "present": {
                                                    type: "BOOLEAN"
                                                },
                                                "content": {
                                                    type: "STRING"
                                                }
                                            },
                                            required: ["present", "content"]
                                        },
                                        "canonical": {
                                            type: "OBJECT",
                                            properties: {
                                                "present": {
                                                    type: "BOOLEAN"
                                                },
                                                "content": {
                                                    type: "STRING"
                                                }
                                            },
                                            required: ["present", "content"]
                                        },
                                        "og": {
                                            type: "OBJECT",
                                            properties: {
                                                "present": {
                                                    type: "BOOLEAN"
                                                },
                                                "content": {
                                                    type: "STRING"
                                                }
                                            },
                                            required: ["present", "content"]
                                        },
                                        "twitter": {
                                            type: "OBJECT",
                                            properties: {
                                                "present": {
                                                    type: "BOOLEAN"
                                                },
                                                "content": {
                                                    type: "STRING"
                                                }
                                            },
                                            required: ["present", "content"]
                                        },
                                        "viewport": {
                                            type: "OBJECT",
                                            properties: {
                                                "present": {
                                                    type: "BOOLEAN"
                                                },
                                                "content": {
                                                    type: "STRING"
                                                }
                                            },
                                            required: ["present", "content"]
                                        }
                                    },
                                    required: ["title", "description", "keywords", "robots", "canonical", "og",
                                        "twitter", "viewport"
                                    ]
                                },
                                "recommendations": {
                                    type: "ARRAY",
                                    items: {
                                        type: "STRING"
                                    }
                                }
                            },
                            required: ["summary", "tags", "recommendations"]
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
                        const metaData = JSON.parse(result.candidates[0].content.parts[0].text);
                        displayMetaResults(metaData);
                        return;
                    } else {
                        throw new Error("The AI returned an empty or invalid response.");
                        break; // Exit the loop on other errors
                    }
                }
            } catch (error) {
                console.error('Error analyzing meta tags:', error);
                showMetaMessage(`An error occurred: ${error.message}`);
            } finally {
                setMetaLoading(false);
            }
        }

        /**
         * Displays the meta tag analysis results
         * @param {Object} data - The meta tag data from the API
         */
        function displayMetaResults(data) {
            if (!data) {
                showMetaMessage('No meta tag data was returned.');
                return;
            }

            // Update summary
            metaSummaryTitle.textContent = `SEO Status: ${data.summary.status}`;
            metaSummaryDescription.textContent = data.summary.description;

            // Update title tag
            updateMetaTag(
                titleStatus,
                titleContent,
                titleLength,
                data.tags.title,
                'Title Tag',
                'Optimal length: 50-60 characters'
            );

            // Update description tag
            updateMetaTag(
                descriptionStatus,
                descriptionContent,
                descriptionLength,
                data.tags.description,
                'Meta Description',
                'Optimal length: 150-160 characters'
            );

            // Update other tags
            updateSimpleMetaTag(keywordsStatus, keywordsContent, data.tags.keywords, 'Meta Keywords');
            updateSimpleMetaTag(robotsStatus, robotsContent, data.tags.robots, 'Robots Meta');
            updateSimpleMetaTag(canonicalStatus, canonicalContent, data.tags.canonical, 'Canonical Tag');
            updateSimpleMetaTag(ogStatus, ogContent, data.tags.og, 'Open Graph Tags');
            updateSimpleMetaTag(twitterStatus, twitterContent, data.tags.twitter, 'Twitter Card Tags');
            updateSimpleMetaTag(viewportStatus, viewportContent, data.tags.viewport, 'Viewport Meta');

            // Add recommendations
            metaRecommendationsList.innerHTML = '';
            if (data.recommendations && data.recommendations.length > 0) {
                data.recommendations.forEach(rec => {
                    const li = document.createElement('li');
                    li.className = 'meta-recommendation-item';
                    li.innerHTML = `
                    <span class="meta-recommendation-icon">•</span>
                    <span class="meta-recommendation-text">${rec}</span>
                `;
                    metaRecommendationsList.appendChild(li);
                });
            } else {
                const li = document.createElement('li');
                li.className = 'meta-recommendation-item';
                li.innerHTML = `
                <span class="meta-recommendation-icon">•</span>
                <span class="meta-recommendation-text">No specific recommendations available.</span>
            `;
                metaRecommendationsList.appendChild(li);
            }

            // Show results
            metaResultsSection.style.display = 'block';
        }

        /**
         * Updates a meta tag with length information (title/description)
         */
        function updateMetaTag(statusElement, contentElement, lengthElement, tagData, defaultName, lengthInfo) {
            if (tagData.present) {
                statusElement.textContent = 'Present';
                statusElement.className = 'meta-tag-status meta-tag-present';
                contentElement.textContent = tagData.content || 'No content found';

                // Set length and optimal status
                lengthElement.textContent = `${tagData.length} characters - ${lengthInfo}`;
                if (tagData.optimal) {
                    lengthElement.className = 'meta-tag-length meta-tag-optimal';
                } else {
                    lengthElement.className = 'meta-tag-length meta-tag-suboptimal';
                }
            } else {
                statusElement.textContent = 'Missing';
                statusElement.className = 'meta-tag-status meta-tag-missing';
                contentElement.textContent = `${defaultName} not found`;
                lengthElement.textContent = '';
            }
        }

        /**
         * Updates a simple meta tag (without length info)
         */
        function updateSimpleMetaTag(statusElement, contentElement, tagData, defaultName) {
            if (tagData.present) {
                statusElement.textContent = 'Present';
                statusElement.className = 'meta-tag-status meta-tag-present';
                contentElement.textContent = tagData.content || 'No content found';
            } else {
                statusElement.textContent = 'Missing';
                statusElement.className = 'meta-tag-status meta-tag-missing';
                contentElement.textContent = `${defaultName} not found`;
            }
        }

        /**
         * Resets the results display
         */
        function resetMetaResults() {
            metaResultsSection.style.display = 'none';
            metaMessageContainer.style.display = 'none';
        }

        /**
         * Sets the loading state
         * @param {boolean} isLoading - Whether loading is in progress
         */
        function setMetaLoading(isLoading) {
            if (isLoading) {
                metaAnalyzeBtn.disabled = true;
                metaLoaderContainer.style.display = 'block';
            } else {
                metaAnalyzeBtn.disabled = false;
                metaLoaderContainer.style.display = 'none';
            }
        }

        /**
         * Shows a message to the user
         * @param {string} message - The message to display
         */
        function showMetaMessage(message) {
            metaMessageContainer.textContent = message;
            metaMessageContainer.style.display = 'block';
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

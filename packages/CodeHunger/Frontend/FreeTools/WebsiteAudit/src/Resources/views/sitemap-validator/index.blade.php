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
        .sitemap-tool-container {
            max-width: 100%;
            padding: 2rem;
            background-color: var(--bg-color);
            border-radius: 8px;
        }

        .sitemap-tool-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .sitemap-tool-title {
            color: var(--primary-color);
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .sitemap-tool-subtitle {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-top: 0;
        }

        /* Form Styles */
        .sitemap-form-group {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .sitemap-input-label {
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-color);
        }

        .sitemap-input-wrapper {
            display: flex;
            gap: 0.5rem;
        }

        .sitemap-url-input {
            flex-grow: 1;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            outline: none;
            transition: all 0.3s ease;
        }

        .sitemap-url-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-light);
        }

        .sitemap-validate-button {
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

        .sitemap-validate-button:hover {
            background-color: #b01030;
        }

        .sitemap-validate-button:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }

        /* File Upload Styles */
        .sitemap-file-upload {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem;
            border: 2px dashed var(--border-color);
            border-radius: 8px;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .sitemap-file-upload:hover {
            border-color: var(--primary-color);
        }

        .sitemap-file-input {
            display: none;
        }

        .sitemap-file-label {
            font-size: 1rem;
            color: var(--text-light);
            margin-bottom: 0.5rem;
        }

        .sitemap-file-name {
            font-size: 0.875rem;
            color: var(--primary-color);
            margin-top: 0.5rem;
        }

        /* Results Section */
        .sitemap-results-section {
            display: none;
            margin-top: 2rem;
        }

        .sitemap-results-header {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        /* Summary Card */
        .sitemap-summary-card {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background-color: #f9f9f9;
            border-radius: 8px;
        }

        .sitemap-summary-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
        }

        .sitemap-summary-details {
            flex: 1;
        }

        .sitemap-summary-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 0.5rem;
        }

        .sitemap-summary-description {
            color: var(--text-light);
            line-height: 1.5;
        }

        /* Validation Results */
        .sitemap-validation-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .sitemap-validation-card {
            padding: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
        }

        .sitemap-validation-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.75rem;
        }

        .sitemap-validation-name {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-color);
        }

        .sitemap-validation-status {
            font-size: 0.8125rem;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
        }

        .sitemap-validation-valid {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success-color);
        }

        .sitemap-validation-invalid {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--error-color);
        }

        .sitemap-validation-warning {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning-color);
        }

        .sitemap-validation-content {
            font-size: 0.875rem;
            color: var(--text-color);
            margin-bottom: 0.5rem;
            word-break: break-word;
        }

        /* URL List */
        .sitemap-url-list {
            margin-top: 2rem;
        }

        .sitemap-url-list-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 1rem;
        }

        .sitemap-url-table {
            width: 100%;
            border-collapse: collapse;
        }

        .sitemap-url-table th {
            text-align: left;
            padding: 0.75rem;
            background-color: #f5f5f5;
            border-bottom: 1px solid var(--border-color);
        }

        .sitemap-url-table td {
            padding: 0.75rem;
            border-bottom: 1px solid var(--border-color);
            vertical-align: top;
        }

        .sitemap-url-table tr:last-child td {
            border-bottom: none;
        }

        .sitemap-url-status {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .sitemap-url-valid {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success-color);
        }

        .sitemap-url-error {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--error-color);
        }

        .sitemap-url-warning {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning-color);
        }

        /* Loader */
        .sitemap-loader-container {
            display: none;
            text-align: center;
            padding: 2rem;
        }

        .sitemap-loader {
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: sitemap-spin 1s linear infinite;
            margin: 0 auto 1rem auto;
        }

        .sitemap-loader-text {
            font-size: 1rem;
            color: var(--text-light);
        }

        @keyframes sitemap-spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Message */
        .sitemap-message-container {
            display: none;
            text-align: center;
            padding: 2rem;
            font-size: 1rem;
            color: var(--text-light);
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .sitemap-summary-card {
                flex-direction: column;
                text-align: center;
            }

            .sitemap-input-wrapper {
                flex-direction: column;
            }

            .sitemap-validate-button {
                width: 100%;
            }
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Sitemap Validator Tool – Check & Validate Your XML Sitemap Online</h1>
        <p>Validate your website’s sitemap to ensure all URLs are accessible, correct, and SEO-friendly.</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h2>Improve SEO with Clean Sitemaps</h2>
                <p>This tool scans your sitemap XML file for syntax errors, unreachable links, and SEO compliance issues.
                </p>

                <h5>Key Features:</h5>
                <ul>
                    <li>Validate XML sitemap structure</li>
                    <li>Check for broken or invalid URLs</li>
                    <li>Supports `.xml` files and sitemap index files</li>
                    <li>Verifies `<loc>`, `<lastmod>`, `<priority>`, and `<changefreq>` tags</li>
                    <li>Identify incorrect status codes (404, 500, etc.)</li>
                    <li>No sign-up required – 100% free to use</li>
                </ul>

                <h5>Example Use Cases:</h5>
                <ul>
                    <li><strong>SEO Professionals:</strong> Ensure the sitemap is error-free for better indexing</li>
                    <li><strong>Web Developers:</strong> Validate sitemap generation logic during deployment</li>
                    <li><strong>Site Owners:</strong> Monitor sitemap health and maintain visibility in search engines</li>
                </ul>

                <p>This tool is ideal for SEO audits, website maintenance, and technical health checks.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/website-audit/sitemap-validator/banner.webp') }}" alt="Banner"
                    class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Sitemap Validator Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/input.png') }}" />
                        </div>
                        <h5>1. Enter URL or Upload File </h5>
                        <p>Paste your sitemap URL (e.g., https://example.com/sitemap.xml).OR upload an XML file.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/click-now.png') }}" />
                        </div>
                        <h5>2. Click "Validate Sitemap" </h5>
                        <p>The tool will analyze the sitemap structure.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/view-3.png') }}" />
                        </div>
                        <h5>3. View Results</h5>
                        <p>Check validation status (✅ Valid / ❌ Invalid).Review broken URLs, lastmod, changefreq, and priority tags.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/share.png') }}" />
                        </div>
                        <h5>4. Follow Recommendations</h5>
                        <p>Fix errors based on the tool’s suggestions for better SEO</p>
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
                        <h1 class="tool-title text-danger">Sitemap Validator Tool</h1>
                        <p class="tool-subtitle">Validate your XML sitemap for optimal search engine indexing</p>
                    </div>


                    <div class="sitemap-tool-container">

                        <div class="sitemap-form-group">
                            <label for="sitemapUrlInput" class="sitemap-input-label">Enter sitemap URL to validate:</label>
                            <div class="sitemap-input-wrapper">
                                <input type="url" id="sitemapUrlInput" class="sitemap-url-input"
                                    placeholder="https://example.com/sitemap.xml">
                                <button id="sitemapValidateBtn" class="sitemap-validate-button">Validate Sitemap</button>
                            </div>
                        </div>

                        <div class="sitemap-file-upload" id="sitemapFileUpload">
                            <label for="sitemapFileInput" class="sitemap-file-label">Or upload XML sitemap file</label>
                            <input type="file" id="sitemapFileInput" class="sitemap-file-input" accept=".xml">
                            <div id="sitemapFileName" class="sitemap-file-name">No file selected</div>
                        </div>

                        <div id="sitemapLoaderContainer" class="sitemap-loader-container">
                            <div class="sitemap-loader"></div>
                            <p class="sitemap-loader-text">Validating sitemap...</p>
                        </div>

                        <div id="sitemapMessageContainer" class="sitemap-message-container"></div>

                        <div id="sitemapResultsSection" class="sitemap-results-section">
                            <h2 class="sitemap-results-header">Sitemap Validation Results</h2>

                            <div id="sitemapSummaryCard" class="sitemap-summary-card">
                                <div class="sitemap-summary-icon">🔍</div>
                                <div class="sitemap-summary-details">
                                    <h3 id="sitemapSummaryTitle" class="sitemap-summary-title">Sitemap Overview</h3>
                                    <p id="sitemapSummaryDescription" class="sitemap-summary-description">
                                        Your sitemap validation results and SEO compliance status.
                                    </p>
                                </div>
                            </div>

                            <div class="sitemap-validation-grid">
                                <div class="sitemap-validation-card">
                                    <div class="sitemap-validation-header">
                                        <span class="sitemap-validation-name">XML Format</span>
                                        <span id="xmlStatus"
                                            class="sitemap-validation-status sitemap-validation-valid">Valid</span>
                                    </div>
                                    <p id="xmlContent" class="sitemap-validation-content">Proper XML structure and syntax
                                    </p>
                                </div>
                                <div class="sitemap-validation-card">
                                    <div class="sitemap-validation-header">
                                        <span class="sitemap-validation-name">URLs Reachable</span>
                                        <span id="reachableStatus"
                                            class="sitemap-validation-status sitemap-validation-valid">Valid</span>
                                    </div>
                                    <p id="reachableContent" class="sitemap-validation-content">All URLs return 200 OK
                                        status</p>
                                </div>
                                <div class="sitemap-validation-card">
                                    <div class="sitemap-validation-header">
                                        <span class="sitemap-validation-name">Lastmod Tags</span>
                                        <span id="lastmodStatus"
                                            class="sitemap-validation-status sitemap-validation-valid">Valid</span>
                                    </div>
                                    <p id="lastmodContent" class="sitemap-validation-content">Proper date format detected
                                    </p>
                                </div>
                                <div class="sitemap-validation-card">
                                    <div class="sitemap-validation-header">
                                        <span class="sitemap-validation-name">Changefreq Tags</span>
                                        <span id="changefreqStatus"
                                            class="sitemap-validation-status sitemap-validation-valid">Valid</span>
                                    </div>
                                    <p id="changefreqContent" class="sitemap-validation-content">Valid frequency values
                                    </p>
                                </div>
                                <div class="sitemap-validation-card">
                                    <div class="sitemap-validation-header">
                                        <span class="sitemap-validation-name">Priority Tags</span>
                                        <span id="priorityStatus"
                                            class="sitemap-validation-status sitemap-validation-valid">Valid</span>
                                    </div>
                                    <p id="priorityContent" class="sitemap-validation-content">Valid priority values
                                        (0.0-1.0)</p>
                                </div>
                                <div class="sitemap-validation-card">
                                    <div class="sitemap-validation-header">
                                        <span class="sitemap-validation-name">Sitemap Index</span>
                                        <span id="indexStatus"
                                            class="sitemap-validation-status sitemap-validation-valid">Valid</span>
                                    </div>
                                    <p id="indexContent" class="sitemap-validation-content">Proper sitemap index structure
                                    </p>
                                </div>
                            </div>

                            <div class="sitemap-url-list">
                                <h3 class="sitemap-url-list-title">URL Details</h3>
                                <table class="sitemap-url-table">
                                    <thead>
                                        <tr>
                                            <th>URL</th>
                                            <th>Status</th>
                                            <th>Last Modified</th>
                                            <th>Priority</th>
                                        </tr>
                                    </thead>
                                    <tbody id="sitemapUrlTableBody">
                                        <!-- URL rows will be added here dynamically -->
                                    </tbody>
                                </table>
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
                <span class="sub-title">Sitemap Validator FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/website-audit/sitemap-validator/faq.jpg') }}"
                        alt="FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Common Questions About Sitemap Validation</h2>
                    <p>Understand how our tool can help your website’s SEO and sitemap accuracy.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What is a Sitemap Validator Tool?
                                </a>
                                <p class="accordion-content show">
                                    It’s a tool that checks your XML sitemap for errors, broken links, and compliance with
                                    search engine standards.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What types of sitemaps are supported?
                                </a>
                                <p class="accordion-content">
                                    The tool supports standard XML sitemaps, sitemap index files, and dynamic sitemaps from
                                    a URL.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How does this help SEO?
                                </a>
                                <p class="accordion-content">
                                    A valid sitemap helps search engines efficiently crawl and index your pages, improving
                                    visibility and rankings.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I check for broken links in the sitemap?
                                </a>
                                <p class="accordion-content">
                                    Yes, it detects broken, redirected, or error-prone links in your sitemap.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the tool free?
                                </a>
                                <p class="accordion-content">
                                    Yes, it’s completely free with no registration or download needed.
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
    @include('website-audit-tools::sitemap-validator.schema-js')

    <script>
        // DOM Elements
        const sitemapValidateBtn = document.getElementById('sitemapValidateBtn');
        const sitemapUrlInput = document.getElementById('sitemapUrlInput');
        const sitemapFileInput = document.getElementById('sitemapFileInput');
        const sitemapFileUpload = document.getElementById('sitemapFileUpload');
        const sitemapFileName = document.getElementById('sitemapFileName');
        const sitemapResultsSection = document.getElementById('sitemapResultsSection');
        const sitemapLoaderContainer = document.getElementById('sitemapLoaderContainer');
        const sitemapMessageContainer = document.getElementById('sitemapMessageContainer');

        // Summary Elements
        const sitemapSummaryTitle = document.getElementById('sitemapSummaryTitle');
        const sitemapSummaryDescription = document.getElementById('sitemapSummaryDescription');

        // Validation Elements
        const xmlStatus = document.getElementById('xmlStatus');
        const xmlContent = document.getElementById('xmlContent');
        const reachableStatus = document.getElementById('reachableStatus');
        const reachableContent = document.getElementById('reachableContent');
        const lastmodStatus = document.getElementById('lastmodStatus');
        const lastmodContent = document.getElementById('lastmodContent');
        const changefreqStatus = document.getElementById('changefreqStatus');
        const changefreqContent = document.getElementById('changefreqContent');
        const priorityStatus = document.getElementById('priorityStatus');
        const priorityContent = document.getElementById('priorityContent');
        const indexStatus = document.getElementById('indexStatus');
        const indexContent = document.getElementById('indexContent');

        // URL Table Body
        const sitemapUrlTableBody = document.getElementById('sitemapUrlTableBody');

        // Event Listeners
        sitemapValidateBtn.addEventListener('click', handleSitemapValidation);
        sitemapUrlInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') handleSitemapValidation();
        });
        sitemapFileInput.addEventListener('change', handleFileUpload);
        sitemapFileUpload.addEventListener('click', () => sitemapFileInput.click());

        /**
         * Handles file upload
         */
        function handleFileUpload() {
            const file = sitemapFileInput.files[0];
            if (file) {
                sitemapFileName.textContent = file.name;
                // Clear URL input when file is selected
                sitemapUrlInput.value = '';
            } else {
                sitemapFileName.textContent = 'No file selected';
            }
        }

        /**
         * Handles the sitemap validation process
         */
        async function handleSitemapValidation() {
            const url = sitemapUrlInput.value.trim();
            const file = sitemapFileInput.files[0];

            if (!url && !file) {
                showSitemapMessage('Please enter a sitemap URL or upload an XML file');
                return;
            }

            // Reset UI
            resetSitemapResults();
            setSitemapLoading(true);

            try {
                let prompt;
                if (file) {
                    // Read file content
                    const fileContent = await readFileAsText(file);
                    prompt = `Act as a sitemap validator tool. Analyze the following sitemap XML content:

                ${fileContent}

                Return a JSON response with the following structure:
                {
                    "summary": {
                        "status": string (e.g., "Valid", "Invalid"),
                        "description": string
                    },
                    "validation": {
                        "xmlFormat": {
                            "valid": boolean,
                            "message": string
                        },
                        "urlsReachable": {
                            "valid": boolean,
                            "message": string,
                            "brokenUrls": number
                        },
                        "lastmod": {
                            "valid": boolean,
                            "message": string,
                            "invalidDates": number
                        },
                        "changefreq": {
                            "valid": boolean,
                            "message": string,
                            "invalidValues": number
                        },
                        "priority": {
                            "valid": boolean,
                            "message": string,
                            "invalidValues": number
                        },
                        "sitemapIndex": {
                            "valid": boolean,
                            "message": string,
                            "isIndex": boolean
                        }
                    },
                    "urls": [
                        {
                            "url": string,
                            "status": string (e.g., "Valid", "Error", "Warning"),
                            "lastmod": string,
                            "priority": string,
                            "message": string
                        }
                    ],
                    "recommendations": string[]
                }`;
                } else {
                    prompt = `Act as a sitemap validator tool. Analyze the sitemap at the following URL: ${url}

                Return a JSON response with the following structure:
                {
                    "summary": {
                        "status": string (e.g., "Valid", "Invalid"),
                        "description": string
                    },
                    "validation": {
                        "xmlFormat": {
                            "valid": boolean,
                            "message": string
                        },
                        "urlsReachable": {
                            "valid": boolean,
                            "message": string,
                            "brokenUrls": number
                        },
                        "lastmod": {
                            "valid": boolean,
                            "message": string,
                            "invalidDates": number
                        },
                        "changefreq": {
                            "valid": boolean,
                            "message": string,
                            "invalidValues": number
                        },
                        "priority": {
                            "valid": boolean,
                            "message": string,
                            "invalidValues": number
                        },
                        "sitemapIndex": {
                            "valid": boolean,
                            "message": string,
                            "isIndex": boolean
                        }
                    },
                    "urls": [
                        {
                            "url": string,
                            "status": string (e.g., "Valid", "Error", "Warning"),
                            "lastmod": string,
                            "priority": string,
                            "message": string
                        }
                    ],
                    "recommendations": string[]
                }`;
                }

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
                                "validation": {
                                    type: "OBJECT",
                                    properties: {
                                        "xmlFormat": {
                                            type: "OBJECT",
                                            properties: {
                                                "valid": {
                                                    type: "BOOLEAN"
                                                },
                                                "message": {
                                                    type: "STRING"
                                                }
                                            },
                                            required: ["valid", "message"]
                                        },
                                        "urlsReachable": {
                                            type: "OBJECT",
                                            properties: {
                                                "valid": {
                                                    type: "BOOLEAN"
                                                },
                                                "message": {
                                                    type: "STRING"
                                                },
                                                "brokenUrls": {
                                                    type: "NUMBER"
                                                }
                                            },
                                            required: ["valid", "message", "brokenUrls"]
                                        },
                                        "lastmod": {
                                            type: "OBJECT",
                                            properties: {
                                                "valid": {
                                                    type: "BOOLEAN"
                                                },
                                                "message": {
                                                    type: "STRING"
                                                },
                                                "invalidDates": {
                                                    type: "NUMBER"
                                                }
                                            },
                                            required: ["valid", "message", "invalidDates"]
                                        },
                                        "changefreq": {
                                            type: "OBJECT",
                                            properties: {
                                                "valid": {
                                                    type: "BOOLEAN"
                                                },
                                                "message": {
                                                    type: "STRING"
                                                },
                                                "invalidValues": {
                                                    type: "NUMBER"
                                                }
                                            },
                                            required: ["valid", "message", "invalidValues"]
                                        },
                                        "priority": {
                                            type: "OBJECT",
                                            properties: {
                                                "valid": {
                                                    type: "BOOLEAN"
                                                },
                                                "message": {
                                                    type: "STRING"
                                                },
                                                "invalidValues": {
                                                    type: "NUMBER"
                                                }
                                            },
                                            required: ["valid", "message", "invalidValues"]
                                        },
                                        "sitemapIndex": {
                                            type: "OBJECT",
                                            properties: {
                                                "valid": {
                                                    type: "BOOLEAN"
                                                },
                                                "message": {
                                                    type: "STRING"
                                                },
                                                "isIndex": {
                                                    type: "BOOLEAN"
                                                }
                                            },
                                            required: ["valid", "message", "isIndex"]
                                        }
                                    },
                                    required: ["xmlFormat", "urlsReachable", "lastmod", "changefreq", "priority",
                                        "sitemapIndex"
                                    ]
                                },
                                "urls": {
                                    type: "ARRAY",
                                    items: {
                                        type: "OBJECT",
                                        properties: {
                                            "url": {
                                                type: "STRING"
                                            },
                                            "status": {
                                                type: "STRING"
                                            },
                                            "lastmod": {
                                                type: "STRING"
                                            },
                                            "priority": {
                                                type: "STRING"
                                            },
                                            "message": {
                                                type: "STRING"
                                            }
                                        },
                                        required: ["url", "status", "lastmod", "priority", "message"]
                                    }
                                },
                                "recommendations": {
                                    type: "ARRAY",
                                    items: {
                                        type: "STRING"
                                    }
                                }
                            },
                            required: ["summary", "validation", "urls", "recommendations"]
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
                        const sitemapData = JSON.parse(result.candidates[0].content.parts[0].text);
                        displaySitemapResults(sitemapData);
                        return;
                    } else {
                        throw new Error("The AI returned an empty or invalid response.");
                        break; // Exit the loop on other errors
                    }
                }
            } catch (error) {
                console.error('Error validating sitemap:', error);
                showSitemapMessage(`An error occurred: ${error.message}`);
            } finally {
                setSitemapLoading(false);
            }
        }

        /**
         * Reads a file as text
         * @param {File} file - The file to read
         * @returns {Promise<string>}
         */
        function readFileAsText(file) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onload = event => resolve(event.target.result);
                reader.onerror = error => reject(error);
                reader.readAsText(file);
            });
        }

        /**
         * Displays the sitemap validation results
         * @param {Object} data - The sitemap data from the API
         */
        function displaySitemapResults(data) {
            if (!data) {
                showSitemapMessage('No sitemap data was returned.');
                return;
            }

            // Update summary
            sitemapSummaryTitle.textContent = `Validation Status: ${data.summary.status}`;
            sitemapSummaryDescription.textContent = data.summary.description;

            // Update validation results
            updateValidationStatus(xmlStatus, xmlContent, data.validation.xmlFormat, 'XML Format');
            updateValidationStatus(reachableStatus, reachableContent, data.validation.urlsReachable, 'URLs Reachable');
            updateValidationStatus(lastmodStatus, lastmodContent, data.validation.lastmod, 'Lastmod Tags');
            updateValidationStatus(changefreqStatus, changefreqContent, data.validation.changefreq, 'Changefreq Tags');
            updateValidationStatus(priorityStatus, priorityContent, data.validation.priority, 'Priority Tags');
            updateValidationStatus(indexStatus, indexContent, data.validation.sitemapIndex, 'Sitemap Index');

            // Update URL table
            sitemapUrlTableBody.innerHTML = '';
            if (data.urls && data.urls.length > 0) {
                data.urls.forEach(url => {
                    const row = document.createElement('tr');

                    let statusClass = 'sitemap-url-valid';
                    if (url.status === 'Error') statusClass = 'sitemap-url-error';
                    if (url.status === 'Warning') statusClass = 'sitemap-url-warning';

                    row.innerHTML = `
                    <td>${url.url}</td>
                    <td><span class="sitemap-url-status ${statusClass}">${url.status}</span><br>${url.message || ''}</td>
                    <td>${url.lastmod || 'N/A'}</td>
                    <td>${url.priority || 'N/A'}</td>
                `;
                    sitemapUrlTableBody.appendChild(row);
                });
            } else {
                const row = document.createElement('tr');
                row.innerHTML = '<td colspan="4">No URL data available</td>';
                sitemapUrlTableBody.appendChild(row);
            }

            // Show results
            sitemapResultsSection.style.display = 'block';
        }

        /**
         * Updates a validation status element
         */
        function updateValidationStatus(statusElement, contentElement, validationData, defaultName) {
            if (validationData.valid) {
                statusElement.textContent = 'Valid';
                statusElement.className = 'sitemap-validation-status sitemap-validation-valid';
            } else {
                statusElement.textContent = 'Invalid';
                statusElement.className = 'sitemap-validation-status sitemap-validation-invalid';
            }
            contentElement.textContent = validationData.message || `${defaultName} validation result`;
        }

        /**
         * Resets the results display
         */
        function resetSitemapResults() {
            sitemapResultsSection.style.display = 'none';
            sitemapMessageContainer.style.display = 'none';
        }

        /**
         * Sets the loading state
         * @param {boolean} isLoading - Whether loading is in progress
         */
        function setSitemapLoading(isLoading) {
            if (isLoading) {
                sitemapValidateBtn.disabled = true;
                sitemapLoaderContainer.style.display = 'block';
            } else {
                sitemapValidateBtn.disabled = false;
                sitemapLoaderContainer.style.display = 'none';
            }
        }

        /**
         * Shows a message to the user
         * @param {string} message - The message to display
         */
        function showSitemapMessage(message) {
            sitemapMessageContainer.textContent = message;
            sitemapMessageContainer.style.display = 'block';
        }
    </script>
@endpush

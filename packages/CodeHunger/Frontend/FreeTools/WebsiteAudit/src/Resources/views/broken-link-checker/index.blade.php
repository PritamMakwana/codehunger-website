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
        /* Main Content Area */
        .main-content {
            padding: 30px;
        }

        /* Input Form */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .input-label {
            font-size: 16px;
            font-weight: 500;
            color: #555;
        }

        .input-wrapper {
            display: flex;
            gap: 10px;
        }

        .url-input {
            flex-grow: 1;
            padding: 12px 15px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .url-input:focus {
            border-color: #dc133b;
            box-shadow: 0 0 0 3px rgba(220, 19, 59, 0.1);
        }

        .check-button {
            padding: 12px 25px;
            font-size: 16px;
            font-weight: 600;
            color: #ffffff;
            background-color: #dc133b;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        .check-button:hover {
            background-color: #b01030;
        }

        .check-button:active {
            transform: scale(0.98);
        }

        .check-button.loading {
            cursor: not-allowed;
            background-color: #b01030;
        }

        /* Results Section */
        .results-section {
            margin-top: 30px;
        }

        .results-header {
            font-size: 22px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        /* Summary Cards */
        .summary-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .summary-card {
            background-color: #f9f9f9;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }

        .summary-card-value {
            font-size: 28px;
            font-weight: 700;
            color: #dc133b;
        }

        .summary-card-label {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }

        /* Link List */
        .links-list {
            list-style: none;
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #eee;
            border-radius: 8px;
        }

        .link-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            font-size: 15px;
            border-bottom: 1px solid #eee;
        }

        .link-item:last-child {
            border-bottom: none;
        }

        .link-url {
            word-break: break-all;
            margin-right: 15px;
            color: #333;
        }

        .link-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 20px;
            white-space: nowrap;
            font-size: 13px;
        }

        .status-ok {
            color: #28a745;
            background-color: rgba(40, 167, 69, 0.1);
        }

        .status-broken {
            color: #dc3545;
            background-color: rgba(220, 53, 69, 0.1);
        }

        .status-unknown {
            color: #6c757d;
            background-color: rgba(108, 117, 125, 0.1);
        }

        /* Loader */
        .loader-container {
            text-align: center;
            padding: 40px;
        }

        .loader {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #dc133b;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px auto;
        }

        .loader-text {
            font-size: 16px;
            color: #555;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Message Display */
        .message-container {
            text-align: center;
            padding: 40px;
            font-size: 16px;
            color: #666;
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Broken Link Checker – Find & Fix Dead Links Instantly</h1>
        <p>Scan any webpage or entire website for broken links (404 errors). Perfect for improving SEO, user experience, and
            website credibility.</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h2>Broken Link Detection Made Simple</h2>
                <p>This tool scans your website or specific webpage and lists all broken or unreachable links instantly.</p>

                <h5>Key Features:</h5>
                <ul>
                    <li>Instant broken link detection (404 errors, unreachable URLs)</li>
                    <li>Enter single page or entire domain for scanning</li>
                    <li>Real-time status of every scanned URL</li>
                    <li>Export broken links list for reporting</li>
                    <li>Free and easy-to-use, no registration required</li>
                    <li>Perfect for SEO audits and web maintenance</li>
                </ul>

                <h5>Example Use Cases:</h5>
                <ul>
                    <li><strong>SEO Experts:</strong> Audit client websites for dead links</li>
                    <li><strong>Web Developers:</strong> Fix broken anchor tags during development</li>
                    <li><strong>Bloggers & Marketers:</strong> Ensure all external and internal links work correctly</li>
                </ul>

                <p>This tool is ideal for SEOs, developers, content creators, and anyone managing a website.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/website-audit/broken-link-checker/banner.png') }}" alt="Banner"
                    class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Broken Link Checker Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/paste.png') }}" />
                        </div>
                        <h5>1. Enter URL </h5>
                        <p>Type/paste the website URL you want to check (e.g., https://example.com).
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/click-now.png') }}" />
                        </div>
                        <h5>2. Click "Check Links" </h5>
                        <p>The tool will scan the page for all links.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/result.png') }}" />
                        </div>
                        <h5>3. View Results</h5>
                        <p>See total links, broken links, and OK links with status codes.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/maintenance.png') }}" />
                        </div>
                        <h5>4. Fix Issues </h5>
                        <p>Review the broken links list and update/remove them as needed.</p>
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
                        <h1 class="tool-title text-danger">Broken Link Checker Tool</h1>
                        <p class="tool-subtitle">Scan any web page for broken links and get instant results. Ensure your
                            website’s links are healthy and improve user experience!</p>
                    </div>

                    <section class="main-content">
                        <div class="form-group">
                            <label for="urlInput" class="input-label">Enter a URL to scan for broken links:</label>
                            <div class="input-wrapper">
                                <input type="url" id="urlInput" class="url-input"
                                    placeholder="https://www.codehunger.in/our-blogs/">
                                <button id="checkBtn" class="check-button">Check Links</button>
                            </div>
                        </div>

                        <div id="resultsSection" class="results-section" style="display: none;">
                            <h2 class="results-header">Scan Results</h2>
                            <div class="summary-container">
                                <div class="summary-card">
                                    <p id="totalLinks" class="summary-card-value">0</p>
                                    <p class="summary-card-label">Total Links</p>
                                </div>
                                <div class="summary-card">
                                    <p id="brokenLinks" class="summary-card-value">0</p>
                                    <p class="summary-card-label">Broken Links</p>
                                </div>
                                <div class="summary-card">
                                    <p id="okLinks" class="summary-card-value">0</p>
                                    <p class="summary-card-label">OK Links</p>
                                </div>
                            </div>
                            <ul id="linksList" class="links-list"></ul>
                        </div>
                        <div id="loaderContainer" class="loader-container" style="display: none;">
                            <div class="loader"></div>
                            <p class="loader-text">AI is scanning the page... This may take a moment.</p>
                        </div>
                        <div id="messageContainer" class="message-container" style="display: none;"></div>
                    </section>

                </div>
            </div>
        </div>
    </div>


    @include('components.ads.default_tools_ads')
    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Broken Link Checker FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/website-audit/broken-link-checker/faq.jpg') }}"
                        alt="FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Broken Link Checker Tool</h2>
                    <p>Below are some common questions about using our free Broken Link Checker tool.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What is a broken link?
                                </a>
                                <p class="accordion-content show">A broken link is a hyperlink that points to a page or
                                    resource that no longer exists or is unreachable (commonly shows a 404 error).</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Why should I fix broken links?
                                </a>
                                <p class="accordion-content">Broken links negatively impact user experience and SEO
                                    rankings. Regular audits help maintain site quality.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I check an entire website?
                                </a>
                                <p class="accordion-content">Yes, you can enter a domain or URL, and our tool will scan the
                                    page and its internal links recursively.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is this tool free to use?
                                </a>
                                <p class="accordion-content">Yes, it's 100% free with no sign-up required.</p>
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
    @include('website-audit-tools::broken-link-checker.schema-js')

    <script>
        // DOM element references
        const checkBtn = document.getElementById('checkBtn');
        const urlInput = document.getElementById('urlInput');
        const resultsSection = document.getElementById('resultsSection');
        const linksList = document.getElementById('linksList');
        const totalLinksEl = document.getElementById('totalLinks');
        const brokenLinksEl = document.getElementById('brokenLinks');
        const okLinksEl = document.getElementById('okLinks');
        const loaderContainer = document.getElementById('loaderContainer');
        const messageContainer = document.getElementById('messageContainer');

        // Add event listener to the button
        checkBtn.addEventListener('click', handleCheckLinks);

        /**
         * Handles the click event to start the link checking process.
         */
        async function handleCheckLinks() {
            const url = urlInput.value.trim();
            if (!isValidUrl(url)) {
                displayMessage('Please enter a valid URL (e.g., https://example.com).');
                return;
            }

            // Reset UI
            setLoadingState(true);
            resultsSection.style.display = 'none';
            messageContainer.style.display = 'none';
            linksList.innerHTML = '';

            try {
                // Construct the prompt for the Gemini API
                const prompt = `
                    As a web crawler, perform the following tasks for the URL "${url}":
                    1. Fetch the HTML content of the page.
                    2. Extract all unique anchor ('a') tag href attributes. Resolve relative URLs to absolute URLs based on the original URL.
                    3. For each unique URL found, make a HEAD request to check its HTTP status.
                    4. Return a JSON array where each object represents a link and contains its 'url', 'status' code (as a number), and 'statusText'.
                    Example for one link: {"url": "https://example.com/about", "status": 200, "statusText": "OK"}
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
                            type: "ARRAY",
                            items: {
                                type: "OBJECT",
                                properties: {
                                    "url": {
                                        "type": "STRING"
                                    },
                                    "status": {
                                        "type": "NUMBER"
                                    },
                                    "statusText": {
                                        "type": "STRING"
                                    }
                                },
                                required: ["url", "status", "statusText"]
                            }
                        }
                    }
                };

                const apiKey = `{{ $key }}`; // API key is handled by the environment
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

                    if (result.candidates && result.candidates.length > 0 &&
                        result.candidates[0].content && result.candidates[0].content.parts &&
                        result.candidates[0].content.parts.length > 0) {

                        const jsonText = result.candidates[0].content.parts[0].text;
                        const links = JSON.parse(jsonText);
                        displayResults(links);
                        return;
                    } else {
                        // Handle cases where the response structure is unexpected or empty
                        if (result.promptFeedback && result.promptFeedback.blockReason) {
                            throw new Error(
                                `Request blocked by API. Reason: ${result.promptFeedback.blockReason}. This can happen with requests to certain websites.`
                            );
                        } else {
                            throw new Error("The AI returned an empty or invalid response.");
                        }

                        break; // Exit the loop on other errors
                    }
                }
            } catch (error) {
                console.error('Error checking links:', error);
                displayMessage(`An error occurred: ${error.message}`);
            } finally {
                setLoadingState(false);
            }
        }

        /**
         * Renders the results in the UI.
         * @param {Array} links - An array of link objects from the API.
         */
        function displayResults(links) {
            if (!links || links.length === 0) {
                displayMessage('No links were found on the provided page.');
                return;
            }

            let brokenCount = 0;
            let okCount = 0;

            links.forEach(link => {
                const isBroken = link.status >= 400;
                if (isBroken) {
                    brokenCount++;
                } else {
                    okCount++;
                }

                const statusClass = isBroken ? 'status-broken' : 'status-ok';
                const statusText = `${link.status} ${link.statusText || ''}`.trim();

                const listItem = document.createElement('li');
                listItem.className = 'link-item';
                listItem.innerHTML = `
                    <span class="link-url">${link.url}</span>
                    <span class="link-status ${statusClass}">${statusText}</span>
                `;
                linksList.appendChild(listItem);
            });

            // Update summary cards
            totalLinksEl.textContent = links.length;
            brokenLinksEl.textContent = brokenCount;
            okLinksEl.textContent = okCount;

            // Show the results section
            resultsSection.style.display = 'block';
        }

        /**
         * Manages the loading state of the UI.
         * @param {boolean} isLoading - Whether to show or hide the loader.
         */
        function setLoadingState(isLoading) {
            if (isLoading) {
                checkBtn.disabled = true;
                checkBtn.classList.add('loading');
                checkBtn.innerHTML = 'Checking...';
                loaderContainer.style.display = 'block';
            } else {
                checkBtn.disabled = false;
                checkBtn.classList.remove('loading');
                checkBtn.innerHTML = 'Check Links';
                loaderContainer.style.display = 'none';
            }
        }

        /**
         * Displays a message to the user.
         * @param {string} text - The message to display.
         */
        function displayMessage(text) {
            messageContainer.textContent = text;
            messageContainer.style.display = 'block';
        }

        /**
         * Validates if a string is a valid URL.
         * @param {string} string - The string to validate.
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

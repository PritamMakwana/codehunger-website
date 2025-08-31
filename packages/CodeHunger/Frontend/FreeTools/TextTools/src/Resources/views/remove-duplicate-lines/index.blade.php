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
        .duplicate-remover-container {
            --primary-color: #dc133b;
            --primary-light: rgba(220, 19, 59, 0.1);
            --text-color: #333;
            --text-light: #666;
            --border-color: #eee;
            --bg-color: #ffffff;
            --success-color: #28a745;
        }

        /* Base Styles */
        .duplicate-remover-container {
            max-width: 100%;
            padding: 2rem;
            background-color: var(--bg-color);
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .duplicate-remover-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .duplicate-remover-title {
            color: var(--primary-color);
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .duplicate-remover-subtitle {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-top: 0;
        }

        /* Features Section */
        .duplicate-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .duplicate-feature-card {
            padding: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            text-align: center;
        }

        .duplicate-feature-icon {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .duplicate-feature-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 0.25rem;
        }

        .duplicate-feature-desc {
            font-size: 0.875rem;
            color: var(--text-light);
        }

        /* Form Styles */
        .duplicate-form-group {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .duplicate-textarea {
            width: 100%;
            min-height: 150px;
            padding: 1rem;
            font-size: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            resize: vertical;
            transition: all 0.3s ease;
        }

        .duplicate-textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-light);
            outline: none;
        }

        /* Button Styles */
        .duplicate-button-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .duplicate-button {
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

        .duplicate-button:hover {
            background-color: #b01030;
        }

        .duplicate-button-secondary {
            background-color: var(--border-color);
            color: var(--text-color);
        }

        .duplicate-button-secondary:hover {
            background-color: #e0e0e0;
        }

        /* Result Styles */
        .duplicate-result-container {
            margin-top: 2rem;
        }

        .duplicate-result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .duplicate-result-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-color);
        }

        .duplicate-copy-button {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            background-color: var(--success-color);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .duplicate-copy-button:hover {
            background-color: #218838;
        }

        /* Stats Styles */
        .duplicate-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 1rem;
            padding: 0.75rem;
            background-color: var(--primary-light);
            border-radius: 8px;
            font-size: 0.875rem;
        }

        .duplicate-stat {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .duplicate-stat-value {
            font-weight: 600;
            color: var(--primary-color);
        }

        .duplicate-stat-label {
            color: var(--text-light);
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .duplicate-remover-container {
                padding: 1rem;
            }

            .duplicate-button-group {
                flex-direction: column;
            }

            .duplicate-button {
                width: 100%;
            }

            .duplicate-stats {
                flex-direction: column;
                gap: 0.5rem;
            }
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h2>Make Your Text Clean and Unique with One Click</h2>
        <p>This tool helps you remove duplicate lines, sort text, and trim whitespace. Whether you're cleaning data, code,
            or lists—this tool saves time and improves readability.</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h2>Make Your Text Clean and Unique with One Click</h2>
                <p>This tool helps you remove duplicate lines, sort text, and trim whitespace. Whether you're cleaning data,
                    code, or lists—this tool saves time and improves readability.</p>

                <h5>Key Features:</h5>
                <ul>
                    <li>Remove exact duplicate lines</li>
                    <li>Sort and deduplicate text alphabetically</li>
                    <li>Trim leading/trailing spaces on each line</li>
                    <li>Lightweight, fast, and free—no installation needed</li>
                    <li>Works on any device and browser</li>
                </ul>

                <h5>Example Use Cases:</h5>
                <ul>
                    <li><strong>Developers:</strong> Clean up log files, error messages, or code snippets</li>
                    <li><strong>Writers:</strong> Ensure paragraphs or ideas aren't repeated</li>
                    <li><strong>Students:</strong> Remove redundant entries from data or notes</li>
                    <li><strong>Marketers:</strong> Clean email or contact lists for better segmentation</li>
                </ul>

                <p>This tool ensures better structure, cleaner formatting, and more efficient content processing.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/text-tools/remove-duplicate-lines/banner.jpg') }}" alt="Banner"
                    class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Remove Duplicate Lines Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/paste.png') }}" />
                        </div>
                        <h5>1. Paste Your Text </h5>
                        <p>Enter or paste your text with duplicate lines into the input box.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/click-now.png') }}" />
                        </div>
                        <h5>2. Choose Action </h5>
                        <p><b>Remove Duplicates</b> → Keeps unique lines (order preserved).</p>
                        <p><b>Remove & Sort</b> → Removes duplicates and sorts alphabetically.</p>
                        <p><b>Trim Whitespace</b> → Cleans extra spaces.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/view-3.png') }}" />
                        </div>
                        <h5>3. View Results </h5>
                        <p>Unique lines appear in the output box. Stats show lines removed.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/copy.png') }}" />
                        </div>
                        <h5>4. Copy & Use </h5>
                        <p>Click Copy Text to save the cleaned result.</p>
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
                        <h1 class="tool-title text-danger">Remove Duplicate Lines Tool</h1>
                        <p class="tool-subtitle">Clean text by removing duplicates</p>
                    </div>

                    <div class="duplicate-remover-container">
                        <div class="duplicate-features">
                            <div class="duplicate-feature-card">
                                <div class="duplicate-feature-icon">✓</div>
                                <h3 class="duplicate-feature-title">Instant Removal</h3>
                                <p class="duplicate-feature-desc">Instantly removes duplicate lines from your text</p>
                            </div>
                            <div class="duplicate-feature-card">
                                <div class="duplicate-feature-icon">🔠</div>
                                <h3 class="duplicate-feature-title">Order Preserved</h3>
                                <p class="duplicate-feature-desc">Keeps only unique lines while preserving order</p>
                            </div>
                            <div class="duplicate-feature-card">
                                <div class="duplicate-feature-icon">📝</div>
                                <h3 class="duplicate-feature-title">Universal</h3>
                                <p class="duplicate-feature-desc">Works with plain text, code, or lists</p>
                            </div>
                            <div class="duplicate-feature-card">
                                <div class="duplicate-feature-icon">⚡</div>
                                <h3 class="duplicate-feature-title">Fast Processing</h3>
                                <p class="duplicate-feature-desc">Handles large amounts of text efficiently</p>
                            </div>
                        </div>

                        <div class="duplicate-form-group">
                            <textarea id="duplicateInputText" class="duplicate-textarea"
                                placeholder="Enter or paste your text here... Each line will be checked for duplicates."></textarea>
                        </div>

                        <div class="duplicate-button-group">
                            <button id="duplicateRemoveBtn" class="duplicate-button">Remove Duplicates</button>
                            <button id="duplicateSortBtn" class="duplicate-button">Remove & Sort</button>
                            <button id="duplicateTrimBtn" class="duplicate-button">Trim Whitespace</button>
                            <button id="duplicateClearBtn"
                                class="duplicate-button duplicate-button-secondary">Clear</button>
                        </div>

                        <div class="duplicate-result-container">
                            <div class="duplicate-result-header">
                                <h2 class="duplicate-result-title">Unique Lines</h2>
                                <button id="duplicateCopyBtn" class="duplicate-copy-button">Copy Text</button>
                            </div>
                            <textarea id="duplicateOutputText" class="duplicate-textarea" readonly></textarea>

                            <div class="duplicate-stats">
                                <div class="duplicate-stat">
                                    <span id="originalLinesCount" class="duplicate-stat-value">0</span>
                                    <span class="duplicate-stat-label">Original Lines</span>
                                </div>
                                <div class="duplicate-stat">
                                    <span id="uniqueLinesCount" class="duplicate-stat-value">0</span>
                                    <span class="duplicate-stat-label">Unique Lines</span>
                                </div>
                                <div class="duplicate-stat">
                                    <span id="duplicatesRemovedCount" class="duplicate-stat-value">0</span>
                                    <span class="duplicate-stat-label">Duplicates Removed</span>
                                </div>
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
                <span class="sub-title">Remove Duplicate Lines FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/text-tools/remove-duplicate-lines/faq.png') }}" alt="FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Common Questions About Removing Duplicate Lines</h2>
                    <p>Find answers about how this tool works and how it can help with your text cleanup tasks.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What does the Remove Duplicate Lines Tool do?
                                </a>
                                <p class="accordion-content show">
                                    It automatically deletes repeated lines from your text, leaving only the first
                                    occurrence of each unique line.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I also sort the lines alphabetically?
                                </a>
                                <p class="accordion-content">
                                    Yes, using the "Remove & Sort" option, you can deduplicate and sort lines alphabetically
                                    in one click.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What does the "Trim Whitespace" feature do?
                                </a>
                                <p class="accordion-content">
                                    It removes any extra spaces from the beginning and end of each line without altering the
                                    text itself.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is my input text saved or uploaded?
                                </a>
                                <p class="accordion-content">
                                    No, all processing happens directly in your browser. Your text is never saved or sent to
                                    any server.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the tool free and mobile-friendly?
                                </a>
                                <p class="accordion-content">
                                    Yes, it is 100% free and fully responsive, meaning it works perfectly on desktops,
                                    tablets, and mobile devices.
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
    @include('text-tools::remove-duplicate-lines.schema-js')

    <script>
        // DOM Elements
        const inputText = document.getElementById('duplicateInputText');
        const outputText = document.getElementById('duplicateOutputText');
        const removeBtn = document.getElementById('duplicateRemoveBtn');
        const sortBtn = document.getElementById('duplicateSortBtn');
        const trimBtn = document.getElementById('duplicateTrimBtn');
        const clearBtn = document.getElementById('duplicateClearBtn');
        const copyBtn = document.getElementById('duplicateCopyBtn');
        const originalLinesCount = document.getElementById('originalLinesCount');
        const uniqueLinesCount = document.getElementById('uniqueLinesCount');
        const duplicatesRemovedCount = document.getElementById('duplicatesRemovedCount');

        // Event Listeners
        inputText.addEventListener('input', updateStats);
        removeBtn.addEventListener('click', removeDuplicates);
        sortBtn.addEventListener('click', removeDuplicatesAndSort);
        trimBtn.addEventListener('click', trimWhitespace);
        clearBtn.addEventListener('click', clearText);
        copyBtn.addEventListener('click', copyToClipboard);

        // Update stats in real-time
        function updateStats() {
            const lines = inputText.value.split('\n');
            originalLinesCount.textContent = lines.length;
        }

        // Remove duplicate lines while preserving order
        function removeDuplicates() {
            const lines = inputText.value.split('\n');
            const uniqueLines = [];
            const seenLines = new Set();

            for (const line of lines) {
                const trimmedLine = line.trim();
                if (!seenLines.has(trimmedLine)) {
                    seenLines.add(trimmedLine);
                    uniqueLines.push(line); // Keep original line (with original whitespace)
                }
            }

            outputText.value = uniqueLines.join('\n');
            updateResultStats(lines.length, uniqueLines.length);
        }

        // Remove duplicates and sort alphabetically
        function removeDuplicatesAndSort() {
            const lines = inputText.value.split('\n');
            const uniqueLines = [...new Set(lines.map(line => line.trim()))];
            uniqueLines.sort((a, b) => a.localeCompare(b));

            outputText.value = uniqueLines.join('\n');
            updateResultStats(lines.length, uniqueLines.length);
        }

        // Trim whitespace from all lines
        function trimWhitespace() {
            const lines = inputText.value.split('\n');
            const trimmedLines = lines.map(line => line.trim());

            outputText.value = trimmedLines.join('\n');
            updateResultStats(lines.length, lines.length); // No duplicates removed, just trimmed
        }

        // Update the statistics display
        function updateResultStats(originalCount, uniqueCount) {
            originalLinesCount.textContent = originalCount;
            uniqueLinesCount.textContent = uniqueCount;
            duplicatesRemovedCount.textContent = originalCount - uniqueCount;
        }

        // Clear both text areas
        function clearText() {
            inputText.value = '';
            outputText.value = '';
            originalLinesCount.textContent = '0';
            uniqueLinesCount.textContent = '0';
            duplicatesRemovedCount.textContent = '0';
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
        updateStats();
    </script>
@endpush

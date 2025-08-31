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
        .text-reverser-container {
            --primary-color: #dc133b;
            --primary-light: rgba(220, 19, 59, 0.1);
            --text-color: #333;
            --text-light: #666;
            --border-color: #eee;
            --bg-color: #ffffff;
            --success-color: #28a745;
        }

        /* Base Styles */
        .text-reverser-container {
            max-width: 100%;
            padding: 2rem;
            background-color: var(--bg-color);
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .text-reverser-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .text-reverser-title {
            color: var(--primary-color);
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .text-reverser-subtitle {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-top: 0;
        }

        /* Features Section */
        .reverse-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .reverse-feature-card {
            padding: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            text-align: center;
        }

        .reverse-feature-icon {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .reverse-feature-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 0.25rem;
        }

        .reverse-feature-desc {
            font-size: 0.875rem;
            color: var(--text-light);
        }

        /* Form Styles */
        .reverse-form-group {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .reverse-textarea {
            width: 100%;
            min-height: 150px;
            padding: 1rem;
            font-size: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            resize: vertical;
            transition: all 0.3s ease;
        }

        .reverse-textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-light);
            outline: none;
        }

        /* Button Styles */
        .reverse-button-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .reverse-button {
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

        .reverse-button:hover {
            background-color: #b01030;
        }

        .reverse-button-secondary {
            background-color: var(--border-color);
            color: var(--text-color);
        }

        .reverse-button-secondary:hover {
            background-color: #e0e0e0;
        }

        /* Result Styles */
        .reverse-result-container {
            margin-top: 2rem;
        }

        .reverse-result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .reverse-result-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-color);
        }

        .reverse-copy-button {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            background-color: var(--success-color);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .reverse-copy-button:hover {
            background-color: #218838;
        }

        /* Stats Styles */
        .reverse-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 1rem;
            padding: 0.75rem;
            background-color: var(--primary-light);
            border-radius: 8px;
            font-size: 0.875rem;
        }

        .reverse-stat {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .reverse-stat-value {
            font-weight: 600;
            color: var(--primary-color);
        }

        .reverse-stat-label {
            color: var(--text-light);
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .text-reverser-container {
                padding: 1rem;
            }

            .reverse-button-group {
                flex-direction: column;
            }

            .reverse-button {
                width: 100%;
            }

            .reverse-stats {
                flex-direction: column;
                gap: 0.5rem;
            }
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h2>Reverse Your Text Instantly with One Click</h2>
        <p>This tool lets you flip your text backwards—either by characters or by words. Great for fun, puzzles, creative
            formatting, or secret messages!</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h2>Reverse Your Text Instantly with One Click</h2>
                <p>This tool lets you flip your text backwards—either by characters or by words. Great for fun, puzzles,
                    creative formatting, or secret messages!</p>

                <h5>Key Features:</h5>
                <ul>
                    <li>Reverse text by characters or words</li>
                    <li>Toggle between full sentence or word-based flipping</li>
                    <li>Fast, lightweight, and browser-based</li>
                    <li>No data saved—fully secure and private</li>
                    <li>100% free and mobile-friendly</li>
                </ul>

                <h5>Example Use Cases:</h5>
                <ul>
                    <li><strong>Writers:</strong> Add flair to poems, riddles, or social posts</li>
                    <li><strong>Students:</strong> Use for puzzles or encoding games</li>
                    <li><strong>Designers:</strong> Create mirrored or reversed typography</li>
                    <li><strong>Anyone:</strong> Send fun or secret messages to friends</li>
                </ul>

                <p>This tool is a fun and functional way to reverse your text effortlessly—no installation, login, or
                    learning curve required.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/text-tools/text-reverser/banner.png') }}" alt="Banner"
                    class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Text Reverser Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/paste.png') }}" />
                        </div>
                        <h5>1. Enter Text </h5>
                        <p>Type or paste your text in the input box.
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
                        <p><b>Reverse Text: </b> Flips the entire text.</p>
                        <p><b>Reverse Lines: </b> Reverses each line separately.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/view-3.png') }}" />
                        </div>
                        <h5>3. View Results </h5>
                        <p>Reversed text appears in the output box.
                        </p>
                        <p>Stats show characters, words, and lines.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/copy.png') }}" />
                        </div>
                        <h5>4. Copy/Clear </h5>
                        <p><b>Copy: </b>opies the reversed text</p>
                        <p><b>Clear:</b>Resets everything</p>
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
                        <h1 class="tool-title text-danger">Text Reverser Tool</h1>
                        <p class="tool-subtitle">Reverse any text instantly</p>
                    </div>

                    <div class="text-reverser-container">

                        <div class="reverse-features">
                            <div class="reverse-feature-card">
                                <div class="reverse-feature-icon">↔️</div>
                                <h3 class="reverse-feature-title">Instant Reversal</h3>
                                <p class="reverse-feature-desc">Instantly reverse any text input</p>
                            </div>
                            <div class="reverse-feature-card">
                                <div class="reverse-feature-icon">📄</div>
                                <h3 class="reverse-feature-title">Multi-line Support</h3>
                                <p class="reverse-feature-desc">Supports single-line and multi-line text</p>
                            </div>
                            <div class="reverse-feature-card">
                                <div class="reverse-feature-icon">📋</div>
                                <h3 class="reverse-feature-title">Easy Actions</h3>
                                <p class="reverse-feature-desc">One-click copy and clear options</p>
                            </div>
                            <div class="reverse-feature-card">
                                <div class="reverse-feature-icon">⚡</div>
                                <h3 class="reverse-feature-title">Fast Processing</h3>
                                <p class="reverse-feature-desc">Handles large amounts of text efficiently</p>
                            </div>
                        </div>

                        <div class="reverse-form-group">
                            <textarea id="reverseInputText" class="reverse-textarea" placeholder="Enter or paste your text here..."></textarea>
                        </div>

                        <div class="reverse-button-group">
                            <button id="reverseReverseBtn" class="reverse-button">Reverse Text</button>
                            <button id="reverseReverseLinesBtn" class="reverse-button">Reverse Lines</button>
                            <button id="reverseClearBtn" class="reverse-button reverse-button-secondary">Clear</button>
                        </div>

                        <div class="reverse-result-container">
                            <div class="reverse-result-header">
                                <h2 class="reverse-result-title">Reversed Text</h2>
                                <button id="reverseCopyBtn" class="reverse-copy-button">Copy Text</button>
                            </div>
                            <textarea id="reverseOutputText" class="reverse-textarea" readonly></textarea>

                            <div class="reverse-stats">
                                <div class="reverse-stat">
                                    <span id="originalCharsCount" class="reverse-stat-value">0</span>
                                    <span class="reverse-stat-label">Characters</span>
                                </div>
                                <div class="reverse-stat">
                                    <span id="originalWordsCount" class="reverse-stat-value">0</span>
                                    <span class="reverse-stat-label">Words</span>
                                </div>
                                <div class="reverse-stat">
                                    <span id="originalLinesCount" class="reverse-stat-value">0</span>
                                    <span class="reverse-stat-label">Lines</span>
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
                <span class="sub-title">Text Reverser FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/text-tools/case-converter/faq.png') }}"
                        alt="FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Common Questions About the Text Reverser Tool</h2>
                    <p>Learn how to use the Text Reverser Tool to flip your text backwards for fun, puzzles, or formatting.
                    </p>
                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What does the Text Reverser Tool do?
                                </a>
                                <p class="accordion-content show">
                                    It instantly flips your input text in reverse order, either by characters or by words.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I reverse text word-by-word instead of character-by-character?
                                </a>
                                <p class="accordion-content">
                                    Yes, you can choose between reversing by characters or by words using the toggle option.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the tool secure? Does it save my input?
                                </a>
                                <p class="accordion-content">
                                    No data is stored. All text processing happens directly in your browser.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I use it on mobile or tablets?
                                </a>
                                <p class="accordion-content">
                                    Absolutely. The tool is fully responsive and works on all modern devices and browsers.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What are common use cases for this tool?
                                </a>
                                <p class="accordion-content">
                                    People use it for encoding messages, puzzle games, generating mirrored text, and fun
                                    social media posts.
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
    @include('text-tools::text-reverser.schema-js')

    <script>
        // DOM Elements
        const inputText = document.getElementById('reverseInputText');
        const outputText = document.getElementById('reverseOutputText');
        const reverseBtn = document.getElementById('reverseReverseBtn');
        const reverseLinesBtn = document.getElementById('reverseReverseLinesBtn');
        const clearBtn = document.getElementById('reverseClearBtn');
        const copyBtn = document.getElementById('reverseCopyBtn');
        const originalCharsCount = document.getElementById('originalCharsCount');
        const originalWordsCount = document.getElementById('originalWordsCount');
        const originalLinesCount = document.getElementById('originalLinesCount');

        // Event Listeners
        inputText.addEventListener('input', updateStats);
        reverseBtn.addEventListener('click', reverseText);
        reverseLinesBtn.addEventListener('click', reverseLines);
        clearBtn.addEventListener('click', clearText);
        copyBtn.addEventListener('click', copyToClipboard);

        // Update stats in real-time
        function updateStats() {
            const text = inputText.value;
            originalCharsCount.textContent = text.length;
            originalWordsCount.textContent = text.trim() ? text.trim().split(/\s+/).length : 0;
            originalLinesCount.textContent = text ? text.split('\n').length : 0;
        }

        // Reverse entire text
        function reverseText() {
            const text = inputText.value;
            outputText.value = text.split('').reverse().join('');
        }

        // Reverse each line individually (preserves line order)
        function reverseLines() {
            const lines = inputText.value.split('\n');
            const reversedLines = lines.map(line => line.split('').reverse().join(''));
            outputText.value = reversedLines.join('\n');
        }

        // Clear both text areas
        function clearText() {
            inputText.value = '';
            outputText.value = '';
            originalCharsCount.textContent = '0';
            originalWordsCount.textContent = '0';
            originalLinesCount.textContent = '0';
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

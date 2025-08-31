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

        /* Main Application Container */

        /* Text Area Styling */
        .text-area {
            width: 100%;
            min-height: 180px;
            /* Slightly reduced default height */
            padding: 15px;
            border: 1px solid #d1d5db;
            /* Softer border color */
            border-radius: 8px;
            font-size: 1rem;
            line-height: 1.5;
            margin-bottom: 20px;
            resize: vertical;
            /* Allow vertical resize */
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .text-area:focus {
            border-color: #dc133b;
            /* Primary color on focus */
            box-shadow: 0 0 0 3px rgba(220, 19, 59, 0.15);
            /* Focus ring with primary color */
            outline: none;
        }

        /* Controls Container (for buttons) */
        .controls-container {
            display: flex;
            justify-content: space-between;
            /* Changed to space-between for two buttons */
            margin-bottom: 25px;
            gap: 10px;
            /* Added gap between buttons */
        }

        .control-button {
            padding: 10px 20px;
            font-size: 0.9rem;
            font-weight: 500;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        .control-button.clear-button {
            background-color: #dc133b;
            /* Primary color */
            color: white;
        }

        .control-button.copy-button {
            background-color: #4b5563;
            /* Dark gray for copy button */
            color: white;
        }

        .control-button.clear-button:hover {
            background-color: #b00f2e;
            /* Darker shade of primary for hover */
        }

        .control-button.copy-button:hover {
            background-color: #374151;
            /* Darker shade for hover */
        }

        .control-button:active {
            transform: translateY(1px);
        }

        /* Statistics Section */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            /* Responsive grid */
            gap: 20px;
            /* Gap between stat cards */
            margin-bottom: 25px;
        }

        .stat-card {
            background-color: #f9fafb;
            /* Very light gray for cards */
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #e5e7eb;
            /* Light border for cards */
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
        }

        .stat-card .stat-value {
            font-size: 2.2em;
            /* Prominent stat value */
            color: #dc133b;
            /* Primary color */
            font-weight: 600;
            display: block;
            margin-bottom: 5px;
        }

        .stat-card .stat-label {
            font-size: 0.9em;
            color: #4b5563;
            /* Darker gray for labels */
            font-weight: 500;
        }

        /* Notification for copy action */
        .copy-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #10b981;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1000;
        }

        .copy-notification.show {
            opacity: 1;
        }

        /* Responsive adjustments for smaller screens */
        @media (max-width: 600px) {

            .stats-container {
                grid-template-columns: 1fr;
                /* Stack cards vertically */
            }

            .text-area {
                min-height: 150px;
            }

            .controls-container {
                flex-direction: column;
                /* Stack buttons vertically on small screens */
            }
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Word Counter Tool - Count Words, Characters & Sentences Online for Free!</h1>
        <p>Easily get an accurate count of words, characters, sentences, and paragraphs in your text with our free online
            Word Counter. Perfect for essays, articles, and any written content!</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free Online Word Counter</h1>
                <p>Our powerful tool instantly analyzes your text to provide detailed statistics on word count, character
                    count (with and without spaces), sentence count, and paragraph count. Ideal for meeting strict word
                    limits or simply understanding your writing.</p>

                <h5>Key Benefits:</h5>
                <ul>
                    <li>Counts words, characters, sentences, and paragraphs</li>
                    <li>Provides character count with and without spaces</li>
                    <li>Helps meet strict word limits</li>
                    <li>Analyzes text readability</li>
                    <li>No software installation required</li>
                    <li>100% free to use</li>
                </ul>

                <h5>Example Usage:</h5>
                <ul>
                    <li>If a user pastes text:</li>
                    <ul>
                        <li><strong>Input:</strong>
                            <p>Paste: The quick brown fox jumps over the lazy dog. This is a second sentence.</p>
                        </li>
                        <li><strong>Actions:</strong>
                            <ul>
                                <li>The tool automatically counts words, characters, etc.</li>
                            </ul>
                        </li>
                        <li><strong>Output (displayed in real-time):</strong>
                            <ul>
                                <li><strong>Words:</strong> 12</li>
                                <li><strong>Characters:</strong> 62</li>
                                <li><strong>Paragraphs:</strong> 1</li>
                            </ul>
                        </li>
                    </ul>
                </ul>

                <p>Our Word Counter Tool is an indispensable resource for students, writers, editors, and anyone needing to
                    quickly analyze their written content.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/WritingTools/WordCounter/banner.jpg') }}"
                    alt="Word Counter Tool Banner" class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Word Counter</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/ai-text-summarizer.png') }}" />
                        </div>
                        <h5>1. Enter or Paste Text </h5>
                        <p>Start typing or paste your text into the large input box.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/view.png') }}" />
                        </div>
                        <h5>2. View Live Stats</h5>
                        <p>Instantly see the number of words, characters, and paragraphs update in real time.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/summary.png') }}" />
                        </div>
                        <h5>3. Copy Text</h5>
                        <p>Click 📋 Copy Text to copy all content to your clipboard.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/copy.png') }}" />
                        </div>
                        <h5>4. Clear Text</h5>
                        <p>Click 🗑️ Clear Text to erase everything and start fresh.</p>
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
                        <h1 class="tool-title text-danger">Word Counter</h1>
                        <p class="tool-subtitle">Instantly analyze your text: words, characters, and paragraphs.</p>
                    </div>

                    <main class="counter-main">
                        <textarea id="textInput" class="text-area" placeholder="Start typing or paste your text here..."></textarea>

                        <div id="controls" class="controls-container">
                            <button id="copyButton" class="control-button copy-button">📋 Copy Text</button>
                            <button id="clearButton" class="control-button clear-button">🗑️ Clear Text</button>
                        </div>

                        <div class="stats-container">
                            <div class="stat-card">
                                <span id="wordCount" class="stat-value">0</span>
                                <p class="stat-label">Words</p>
                            </div>
                            <div class="stat-card">
                                <span id="charCount" class="stat-value">0</span>
                                <p class="stat-label">Characters</p>
                            </div>
                            <div class="stat-card">
                                <span id="paraCount" class="stat-value">0</span>
                                <p class="stat-label">Paragraphs</p>
                            </div>
                        </div>
                    </main>

                </div>
            </div>
        </div>
    </div>

    <!-- Copy notification element -->
    <div id="copyNotification" class="copy-notification">
        Text copied to clipboard!
    </div>

    @include('components.ads.default_tools_ads')
    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Word Counter Tool FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/WritingTools/WordCounter/faq.jpg') }}"
                        alt="Word Counter Tool FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Word Counter</h2>
                    <p>Below are some common questions about using our online word counter tool. These answers will help you
                        understand how to use the tool effectively and get the best results for your text analysis.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What does the Word Counter Tool count?
                                </a>
                                <p class="accordion-content show">Our tool counts the total number of words, characters
                                    (with and without spaces), sentences, and paragraphs in your provided text.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How do I use the online Word Counter Tool?
                                </a>
                                <p class="accordion-content">Simply paste your text into the input area. The word counter
                                    will automatically update and display the counts in real-time as you type or paste.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is there a limit to the amount of text I can count?
                                </a>
                                <p class="accordion-content">Our word counter can handle large amounts of text efficiently,
                                    though very extensive documents might take a moment to process. There's no strict
                                    character or word limit.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is my text safe when using this tool?
                                </a>
                                <p class="accordion-content">Absolutely. All text processing happens directly in your
                                    browser. We do not store or access your pasted text, ensuring complete privacy and data
                                    security.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Why is a word counter important for writers and students?
                                </a>
                                <p class="accordion-content">A word counter is crucial for meeting assignment requirements,
                                    optimizing content for SEO, managing article lengths, and generally analyzing the
                                    density and structure of written work.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the Word Counter Tool completely free?
                                </a>
                                <p class="accordion-content">Yes, our online Word Counter Tool is completely free to use
                                    without any hidden costs, subscriptions, or limitations on usage.</p>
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
    @include('writing-tools::word-counter.schema-js')

    <script>
        // Get DOM elements
        const textInput = document.getElementById('textInput');
        const wordCountDisplay = document.getElementById('wordCount');
        const charCountDisplay = document.getElementById('charCount');
        const paraCountDisplay = document.getElementById('paraCount');
        const clearButton = document.getElementById('clearButton');
        const copyButton = document.getElementById('copyButton');
        const copyNotification = document.getElementById('copyNotification');

        // Function to update all counts
        function updateCounts() {
            const text = textInput.value;

            // 1. Character Count
            charCountDisplay.textContent = text.length;

            // 2. Word Count
            // Trim the text to remove leading/trailing whitespace
            const trimmedText = text.trim();
            if (trimmedText === "") {
                wordCountDisplay.textContent = 0;
            } else {
                // Split by one or more whitespace characters
                const words = trimmedText.split(/\s+/);
                wordCountDisplay.textContent = words.length;
            }

            // 3. Paragraph Count
            // Paragraphs are typically separated by one or more newline characters.
            // We filter out empty strings that result from multiple newlines to count actual content blocks.
            if (trimmedText === "") {
                paraCountDisplay.textContent = 0;
            } else {
                const paragraphs = text.split('\n').filter(p => p.trim().length > 0);
                paraCountDisplay.textContent = paragraphs.length;
            }
        }

        // Function to copy text to clipboard
        function copyToClipboard() {
            const text = textInput.value;
            if (text.trim() === "") {
                return; // Don't copy if there's no text
            }

            // Select the text
            textInput.select();
            textInput.setSelectionRange(0, 99999); // For mobile devices

            try {
                // Copy the text
                navigator.clipboard.writeText(text).then(() => {
                    // Show notification
                    copyNotification.classList.add('show');

                    // Hide after 2 seconds
                    setTimeout(() => {
                        copyNotification.classList.remove('show');
                    }, 2000);
                });
            } catch (err) {
                // Fallback for older browsers
                document.execCommand('copy');

                // Show notification
                copyNotification.classList.add('show');

                // Hide after 2 seconds
                setTimeout(() => {
                    copyNotification.classList.remove('show');
                }, 2000);
            }

            // Deselect the text
            window.getSelection().removeAllRanges();
        }

        // Event listener for text input
        textInput.addEventListener('input', updateCounts);

        // Event listener for the clear button
        clearButton.addEventListener('click', () => {
            textInput.value = ''; // Clear the textarea
            updateCounts(); // Update counts to reflect the cleared state (all zeros)
            textInput.focus(); // Optionally, focus back on the textarea
        });

        // Event listener for the copy button
        copyButton.addEventListener('click', copyToClipboard);

        // Initial call to set counts (e.g., if there's pre-filled text, though not in this case)
        // Or to ensure '0' is displayed initially if textarea is empty.
        updateCounts();
    </script>
@endpush

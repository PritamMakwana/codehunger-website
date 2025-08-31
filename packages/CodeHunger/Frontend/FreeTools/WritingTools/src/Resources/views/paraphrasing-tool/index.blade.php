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

        .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .form-control,
        .form-control:focus {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            border: 1px solid #ced4da;
        }

        .form-control:focus {
            border-color: #dc133b;
            box-shadow: 0 0 0 0.2rem rgba(220, 19, 59, 0.25);
        }

        .btn-custom {
            background-color: #dc133b;
            border-color: #dc133b;
            color: #ffffff;
            font-weight: 500;
            padding: 0.6rem 1.5rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease-in-out;
        }

        .btn-custom:hover {
            background-color: #b81031;
            border-color: #b81031;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-custom:focus {
            box-shadow: 0 0 0 0.2rem rgba(220, 19, 59, 0.5);
        }

        textarea {
            min-height: 180px;
            resize: vertical;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .message-box {
            display: none;
            padding: 0.75rem 1.25rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 0.25rem;
        }

        .message-box-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }

        .message-box-error {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        .output-container {
            position: relative;
        }

        .copy-button {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: rgba(255, 255, 255, 0.9);
            border: 1px solid #ddd;
            border-radius: 0.25rem;
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
            cursor: pointer;
            color: #333;
            transition: all 0.2s ease;
        }

        .copy-button:hover {
            background-color: rgba(220, 19, 59, 0.1);
            color: #dc133b;
            border-color: #dc133b;
        }

        .title-text {
            color: #dc133b;
            position: relative;
            display: inline-block;
        }

        .title-text::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: #dc133b;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.3s ease;
        }

        .title-text:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .character-count {
            font-size: 0.8rem;
            color: #6c757d;
            text-align: right;
            margin-top: 0.25rem;
        }

        #inputText {
            height: 300px;
        }

        #outputText {
            height: 300px;
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Paraphrasing Tool - Rewrite Your Text Online for Free - Enhance Clarity & Avoid Plagiarism!</h1>
        <p>Need to rephrase sentences, paragraphs, or entire articles? Our free online Paraphrasing Tool helps you instantly
            rewrite text while preserving the original meaning, improving your writing quality!</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free Online Paraphrasing Tool</h1>
                <p>This powerful tool allows you to paste any text and instantly generate multiple rewritten versions.
                    Perfect for avoiding plagiarism, improving readability, or finding better ways to express your ideas.
                </p>

                <h5>Key Benefits:</h5>
                <ul>
                    <li>Rewrites text while preserving meaning</li>
                    <li>Helps avoid plagiarism</li>
                    <li>Improves sentence structure and flow</li>
                    <li>Enhances vocabulary and word choice</li>
                    <li>Ideal for essays, articles, reports, and more</li>
                    <li>No software installation required</li>
                    <li>100% free to use</li>
                </ul>

                <h5>Example Usage:</h5>
                <ul>
                    <li>If a user pastes text:</li>
                    <ul>
                        <li><strong>Input:</strong>
                            <p>Paste: The rapid development of technology has significantly changed how people communicate
                                with each other.</p>
                        </li>
                        <li><strong>Actions:</strong>
                            <ul>
                                <li>Click "Paraphrase Text"</li>
                            </ul>
                        </li>
                        <li><strong>Output:</strong>
                            <p>Rewritten: Technological advancements have dramatically transformed modern communication
                                methods between individuals.</p>
                        </li>
                    </ul>
                </ul>

                <p>Our Paraphrasing Tool is essential for students, writers, and professionals who need to rephrase content
                    while maintaining its original meaning and improving quality.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/WritingTools/ParaphrasingTool/banner.jpg') }}"
                    alt="Paraphrasing Tool Banner" class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Paraphrasing Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/ai-text-summarizer.png') }}" />
                        </div>
                        <h5>1. Enter Your Text </h5>
                        <p>Type or paste your original text into the "Original Text" box on the left.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/click-now.png') }}" />
                        </div>
                        <h5>2. Click “Paraphrase”</h5>
                        <p>Press the Paraphrase button to generate a unique version of your input.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/summary.png') }}" />
                        </div>
                        <h5>3. View the Result</h5>
                        <p>The paraphrased text will appear instantly in the right-hand box.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/copy.png') }}" />
                        </div>
                        <h5>4. Copy if Needed</h5>
                        <p>Click the Copy button to copy the result to your clipboard for easy use.</p>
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
                        <h1 class="tool-title text-danger">Paraphrasing Tool</h1>
                        <p class="tool-subtitle">Enter your text below and get a unique, paraphrased version instantly.</p>
                    </div>

                    <div class="row justify-content-center">
                        <div id="messageBox" class="message-box" style="visibility: hidden;"></div>

                        <div class="row">

                            <div class="col-lg-6 col-md-6 col-sm-12">

                                <div class="d-flex justify-content-between align-items-end my-4">
                                    <label for="inputText" class="form-label fw-medium text-start">Original Text:</label>
                                    <button id="paraphraseButton" class="btn btn-custom btn-lg px-4">
                                        <i class="fas fa-sync-alt me-2"></i>Paraphrase
                                    </button>
                                </div>
                                <div class="mb-4">
                                    <textarea class="form-control" id="inputText" rows="6" placeholder="Paste or type your text here..."></textarea>
                                    <div id="inputCount" class="character-count">0 characters</div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="mb-3">

                                    <div class="d-flex justify-content-between align-items-end my-4">
                                        <label for="outputText" class="form-label fw-medium text-start">Paraphrased
                                            Text:</label>

                                        <button class="btn btn-custom btn-lg px-4" style="visibility: hidden;">
                                            <i class="fas fa-sync-alt me-2"></i>Paraphrase
                                        </button>
                                    </div>

                                    <div class="output-container">
                                        <textarea class="form-control" id="outputText" rows="6" placeholder="Your paraphrased text will appear here..."
                                            readonly></textarea>
                                        <button id="copyButton" class="copy-button" title="Copy to clipboard">
                                            <i class="far fa-copy me-1"></i>Copy
                                        </button>
                                    </div>
                                    <div id="outputCount" class="character-count">0 characters</div>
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
                <span class="sub-title">Paraphrasing Tool FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/WritingTools/ParaphrasingTool/faq.webp') }}"
                        alt="Paraphrasing Tool FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Paraphrasing</h2>
                    <p>Below are some common questions about using our online paraphrasing tool. These answers will help you
                        understand how to use the tool effectively and get the best results for your writing.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What exactly does the Paraphrasing Tool do?
                                </a>
                                <p class="accordion-content show">Our tool rewrites your text while maintaining the original
                                    meaning. It changes sentence structure, replaces words with synonyms, and improves
                                    overall flow while preserving the core message.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How do I use the online Paraphrasing Tool?
                                </a>
                                <p class="accordion-content">Simply paste your text into the provided text area, and click
                                    the "Paraphrase Text" button. The tool will generate multiple rewritten versions for you
                                    to choose from.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Will the paraphrased content be plagiarism-free?
                                </a>
                                <p class="accordion-content">While our tool significantly changes the text, we recommend
                                    checking the output with a plagiarism checker and making manual adjustments if needed,
                                    especially for academic or professional use.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is my original text safe when using this tool?
                                </a>
                                <p class="accordion-content">Absolutely. Your text is processed securely and is never
                                    stored on our servers. We prioritize your privacy and data security.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I paraphrase technical or academic content?
                                </a>
                                <p class="accordion-content">Yes, our tool works with various types of content. For
                                    specialized texts, you may need to review the output carefully to ensure technical terms
                                    are preserved accurately.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the Paraphrasing Tool completely free?
                                </a>
                                <p class="accordion-content">Yes, our online Paraphrasing Tool is completely free to use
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
    @include('writing-tools::paraphrasing-tool.schema-js')

    <script>
        // DOM Elements
        const inputTextElem = document.getElementById('inputText');
        const outputTextElem = document.getElementById('outputText');
        const paraphraseButton = document.getElementById('paraphraseButton');
        const messageBox = document.getElementById('messageBox');
        const copyButton = document.getElementById('copyButton');
        const inputCount = document.getElementById('inputCount');
        const outputCount = document.getElementById('outputCount');

        // Character count update
        inputTextElem.addEventListener('input', () => {
            const count = inputTextElem.value.length;
            inputCount.textContent = `${count} character${count !== 1 ? 's' : ''}`;
            hideMessage();
        });

        // --- Paraphrasing Logic ---
        paraphraseButton.addEventListener('click', async () => {
            const originalText = inputTextElem.value.trim();

            if (!originalText) {
                showMessage('Please enter some text to paraphrase.', 'error');
                return;
            }

            // Show loading state
            paraphraseButton.disabled = true;
            outputTextElem.value = 'Paraphrasing, please wait...';
            hideMessage();

            let retries = 1000; // Number of times to retry
            let delay = 1000; // Initial delay in milliseconds (1 second)
            for (let i = 0; i < retries; i++) {
                let responseBreak = true; // Flag to track if we got a response
                paraphraseButton.disabled = true;
                try {
                    // Construct the prompt for the Gemini API
                    const prompt =
                        `Paraphrase the following text. Make it sound natural and ensure the meaning remains the same. Original text: "${originalText}"`;

                    let chatHistory = [{
                        role: "user",
                        parts: [{
                            text: prompt
                        }]
                    }];
                    const payload = {
                        contents: chatHistory
                    };
                    const apiKey = `{{ $key }}`; // Left empty as per instructions for gemini-2.0-flash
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
                        console.error('API Error:', errorData);
                        throw new Error(
                            `API request failed with status ${response.status}: ${errorData.error?.message || 'Unknown error'}`
                        );
                    }

                    const result = await response.json();

                    if (result.candidates && result.candidates.length > 0 &&
                        result.candidates[0].content && result.candidates[0].content.parts &&
                        result.candidates[0].content.parts.length > 0) {

                        const paraphrasedText = result.candidates[0].content.parts[0].text;
                        outputTextElem.value = paraphrasedText;
                        outputCount.textContent =
                            `${paraphrasedText.length} character${paraphrasedText.length !== 1 ? 's' : ''}`;
                        showMessage('Text paraphrased successfully!', 'success');
                    } else {
                        console.error('Unexpected API response structure:', result);
                        throw new Error('Could not extract paraphrased text from the API response.');
                    }

                } catch (error) {
                    console.error('Paraphrasing Error:', error);
                    outputTextElem.value = 'Failed to paraphrase. Please try again.';
                    outputCount.textContent = '0 characters';
                    showMessage(`Error: ${error.message}`, 'error');
                } finally {
                    // Hide loading state
                    paraphraseButton.disabled = false;
                }

                if (responseBreak === true) {
                    console.log(
                        `${i+1}. successfully response given status: the API responded successfully with a readability analysis.`
                    );
                    break; // Exit the loop if we got a valid response
                }
            }
        });

        // --- Message Box Logic ---
        function showMessage(message, type = 'info') {
            messageBox.textContent = message;
            messageBox.className = 'message-box'; // Reset classes
            if (type === 'success') {
                messageBox.classList.add('message-box-success');
            } else if (type === 'error') {
                messageBox.classList.add('message-box-error');
            }
            messageBox.style.display = 'block';
        }

        function hideMessage() {
            messageBox.style.display = 'none';
            messageBox.textContent = '';
        }

        // --- Copy to Clipboard Logic ---
        copyButton.addEventListener('click', () => {
            if (!outputTextElem.value) {
                showMessage('Nothing to copy!', 'error');
                return;
            }

            // Use modern clipboard API if available
            if (navigator.clipboard) {
                navigator.clipboard.writeText(outputTextElem.value)
                    .then(() => {
                        showMessage('Copied to clipboard!', 'success');
                        copyButton.innerHTML = '<i class="fas fa-check me-1"></i>Copied!';
                        setTimeout(() => {
                            copyButton.innerHTML = '<i class="far fa-copy me-1"></i>Copy';
                        }, 2000);
                    })
                    .catch(err => {
                        console.error('Copy error:', err);
                        showMessage('Failed to copy. Please try manually.', 'error');
                    });
            } else {
                // Fallback for older browsers
                const tempTextArea = document.createElement('textarea');
                tempTextArea.value = outputTextElem.value;
                document.body.appendChild(tempTextArea);
                tempTextArea.select();
                try {
                    const successful = document.execCommand('copy');
                    if (successful) {
                        showMessage('Copied to clipboard!', 'success');
                        copyButton.innerHTML = '<i class="fas fa-check me-1"></i>Copied!';
                        setTimeout(() => {
                            copyButton.innerHTML = '<i class="far fa-copy me-1"></i>Copy';
                        }, 2000);
                    } else {
                        showMessage('Failed to copy. Please try manually.', 'error');
                    }
                } catch (err) {
                    console.error('Copy error:', err);
                    showMessage('Failed to copy. Your browser might not support this feature.', 'error');
                }
                document.body.removeChild(tempTextArea);
            }
        });

        // Initialize character counts
        inputCount.textContent = '0 characters';
        outputCount.textContent = '0 characters';
    </script>
@endpush

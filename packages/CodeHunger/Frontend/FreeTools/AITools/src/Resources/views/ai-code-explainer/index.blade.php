@extends('layouts.app')
@inject('adService', 'App\Services\AdService')
@push('styles')
    <style>
        .tool-container {
            margin: 0 auto;
            padding: 5%;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .in {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .result {
            display: none;
            margin-top: 20px;
            padding: 15px;
            background-color: #e8f4fc;
            border-radius: 4px;
            border-left: 4px solid #dc133b;
            text-align: justify;
        }


        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            background: #f8f9fa;
            border-bottom: 1px solid #e0e0e0;
        }

        .results-header h3 {
            margin: 0;
            color: #2c3e50;
            font-size: 1.2rem;
        }

        .results-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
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

        /* steps */
        .single-featured-box {
            height: 85%;
        }

        /* end steps */
        .ai-textarea {
            width: 100%;
            min-height: 200px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            margin-bottom: 15px;
            resize: vertical;
        }

        .controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .loading {
            display: none;
            text-align: center;
            margin: 20px 0;
            color: #7f8c8d;
        }

        .spinner {
            border: 4px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            border-top: 4px solid #dc133b;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 0 auto 10px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }


        .stats {
            font-size: 14px;
            color: #7f8c8d;
            margin-top: 10px;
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

        .text-input {
            width: 100%;
            min-height: 120px;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            margin-bottom: 1.5rem;
            resize: vertical;
            transition: border 0.3s;
        }

        .text-input:focus {
            outline: none;
            border-color: #dc133b;
        }

        .control-group label {
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
        }

        .generate-button {
            grid-column: 1 / -1;
            padding: 1rem;
            background: #dc133b;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .generate-button:hover {
            background: #dc133b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .generate-button:disabled {
            background: #bdc3c7;
            transform: none;
            cursor: not-allowed;
        }

        .btn-icon {
            font-size: 1.2rem;
        }

        .loading-indicator {
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .spinner {
            border: 5px solid #f3f3f3;
            border-top: 5px solid #dc133b;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
            margin-bottom: 1rem;
        }

        .loading-indicator p {
            margin: 0.5rem 0 0;
            font-weight: 600;
            color: #2c3e50;
        }

        .loading-sub {
            font-size: 0.9rem;
            color: #7f8c8d !important;
            font-weight: normal !important;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        #resultsCount {
            font-size: 0.9rem;
            color: #7f8c8d;
        }

        .copy-button {
            padding: 0.5rem 1rem;
            background: #f8f9fa;
            color: #dc133b;
            border: 1px solid #dc133b;
            border-radius: 4px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .copy-button:hover {
            background: #dc133b;
            color: white;
        }

        .titles-output {
            padding: 1.5rem;
        }

        .titles-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.8rem;
        }

        .title-item {
            display: flex;
            align-items: center;
            padding: 0.8rem;
            background: #f8f9fa;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .title-item:hover {
            background: #e8f4fc;
            transform: translateX(3px);
        }

        .item-number {
            font-weight: 600;
            color: #7f8c8d;
            margin-right: 0.8rem;
            min-width: 25px;
        }

        .item-text {
            flex-grow: 1;
            color: #2c3e50;
            font-size: 0.95rem;
        }

        .copy-icon {
            margin-left: 0.8rem;
            cursor: pointer;
            opacity: 0.6;
            transition: opacity 0.2s;
            user-select: none;
        }

        .copy-icon:hover {
            opacity: 1;
        }

        @media (max-width: 768px) {

            .tool-container {
                padding: 1.5rem;
            }

            .tool-title {
                font-size: 1.8rem;
            }
        }

        .input-section,
        .output-section {
            flex: 1;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-top: 1%;
        }

        .language-selector {
            margin-bottom: 1.5rem;
        }

        .code-textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 1rem;
            margin-bottom: 1.5rem;
        }

        .code-textarea {
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            min-height: 200px;
            resize: vertical;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary {
            background-color: #dc133b;
            color: white;
        }

        .btn-primary:hover {
            background-color: #dc133b;
        }

        .btn-outline-secondary {
            border: 1px solid #6c757d;
            color: #6c757d;
            background: transparent;
            padding: 0.25rem 0.5rem;
        }

        .btn-outline-secondary:hover {
            background-color: #6c757d;
            color: white;
        }

        .error-message {
            margin-top: 1rem;
            padding: 0.75rem;
            display: none;
        }

        .output-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .explanation-content {
            background: white;
            padding: 1.5rem;
            border-radius: 4px;
            min-height: 200px;
            border: 1px solid #dee2e6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            white-space: pre-wrap;
            line-height: 1.6;
        }

        .placeholder-text {
            color: #6c757d;
            font-style: italic;
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Explain Any Code Instantly with AI Code Explainer! | Python explainer</h1>
        <p>Confused by complex code? Our AI-powered code explainer helps you understand code snippets in plain English.
            Perfect for students, developers, and anyone learning to code—just paste your code and get a clear explanation
            in seconds.</p>
    </div>
    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free AI Code Explainer Tool | Python Explainer</h1>
                <p>This specialized tool uses advanced AI to analyze your Python code and generate clear explanations of
                    functions, loops, classes, and more. Ideal for learning, debugging, or documenting Python projects.</p>

                <h5>Python-Specific Examples:</h5>
                <ul>
                    <li><strong>List Comprehension:</strong>
                        <pre>[x**2 for x in range(10) if x % 2 == 0]</pre>
                        <p><strong>AI Explanation:</strong> This creates a list of squared even numbers from 0 to 9. It
                            squares each even number (x) where x ranges from 0 to 9.</p>
                    </li>
                    <li><strong>Lambda Function:</strong>
                        <pre>lambda x: x * 2</pre>
                        <p><strong>AI Explanation:</strong> This is an anonymous function that takes one argument (x) and
                            returns its double. Equivalent to: def double(x): return x*2</p>
                    </li>
                </ul>
                <p>Our AI Code Explainer is an essential tool for anyone who wants to quickly understand unfamiliar code or
                    learn programming concepts more easily.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/AICodeExplainer/banner.png') }}" alt="AI Code Explainer Banner">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')


    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the AI Code Explainer</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/choose.png') }}" />
                        </div>
                        <h5>1. Select Language & Paste Code</h5>
                        <p>Choose your programming language from the dropdown.Paste your code into the text area</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/s-3-information.png') }}" />
                        </div>
                        <h5>2. Get Explanation</h5>
                        <p>Click "Explain Code" button.Wait while the AI analyzes your code (spinner will appear)</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/view-3.png') }}" />
                        </div>
                        <h5>3. Review Explanation</h5>
                        <p>Read the detailed breakdown in the output section.The explanation covers functionality and key
                            parts</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/copy.png') }}" />
                        </div>
                        <h5>4. Copy if Needed</h5>
                        <p>Use the copy button to save the explanation</p>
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
                        <h1 class="tool-title">AI Code Explainer</h1>
                        <p class="tool-subtitle">Understand any code instantly with AI-powered explanations</p>
                    </div>
                    <div>
                        <div class="input-section">
                            <div class="language-selector">
                                <label for="language">Programming Language:</label>
                                <select id="language">
                                    <option value="javascript">JavaScript</option>
                                    <option value="python">Python</option>
                                    <option value="java">Java</option>
                                    <option value="csharp">C#</option>
                                    <option value="cpp">C++</option>
                                    <option value="php" selected>PHP</option>
                                    <option value="ruby">Ruby</option>
                                    <option value="go">Go</option>
                                    <option value="swift">Swift</option>
                                    <option value="typescript">TypeScript</option>
                                    <option value="kotlin">Kotlin</option>
                                    <option value="rust">Rust</option>
                                </select>
                            </div>

                            <label for="code-input">Enter your code:</label>
                            <textarea id="code-input" class="code-textarea" placeholder="Paste your code here..." rows="8"></textarea>

                            <button id="explain-btn" class="btn btn-primary">
                                <span class="btn-text">Explain Code</span>
                                <span class="btn-spinner" style="display: none;">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    <span class="sr-only">Loading...</span>
                                </span>
                            </button>

                            <div class="error-message alert alert-danger" id="error" style="display: none;"></div>
                        </div>


                    </div>

                    <div class="output-section">
                        <div class="output-header">
                            <label for="explanation-output">Explanation:</label>
                            <button id="copy-btn" class="btn btn-sm btn-outline-secondary" title="Copy to clipboard">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                        <div id="explanation-output" class="explanation-content">
                            <div class="placeholder-text">Explanation will appear here...</div>
                        </div>
                    </div>
                </div>
            </div>

            @include('components.ads.default_tools_ads')

            <section class="why-choose-area my-5">
                <div class="container">
                    <div class="section-title">
                        <span class="sub-title">AI Code Explainer FAQ</span>
                        <h2>Frequently Asked Questions</h2>
                    </div>
                    <div class="services-details-overview mt-2">
                        <div class="services-details-image wow animate__ animate__fadeInUp animated"
                            style="visibility: visible; animation-name: fadeInUp;">
                            <img src="{{ asset('assets/image/freetool/AICodeExplainer/faq.avif') }}"
                                alt="AI Code Explainer FAQ">
                        </div>

                        <div class="services-details-desc">
                            <h2>Frequently Asked Questions About AI Code Explainer</h2>
                            <p>Below are some common questions users have about our AI Code Explainer tool. These answers
                                will help
                                you better understand how to use the tool effectively.</p>

                            <div class="services-details-accordion">
                                <ul class="accordion">
                                    <li class="accordion-item">
                                        <a class="accordion-title active" href="javascript:void(0)">
                                            <i class="fas fa-plus"></i>
                                            What is an AI Python Explainer?
                                        </a>
                                        <p class="accordion-content show">An AI Python Explainer is a tool that uses
                                            artificial
                                            intelligence to analyze Python code snippets and provide clear, plain-English
                                            explanations of
                                            what the code does.</p>
                                    </li>

                                    <li class="accordion-item">
                                        <a class="accordion-title" href="javascript:void(0)">
                                            <i class="fas fa-plus"></i>
                                            How does the AI Python Explainer work?
                                        </a>
                                        <p class="accordion-content">The AI Python Explainer uses advanced natural language
                                            processing and code analysis algorithms to break down your Python code and
                                            generate
                                            easy-to-understand explanations.</p>
                                    </li>

                                    <li class="accordion-item">
                                        <a class="accordion-title" href="javascript:void(0)">
                                            <i class="fas fa-plus"></i>
                                            Is the AI Python Explainer free to use?
                                        </a>
                                        <p class="accordion-content">Yes, our AI Python Explainer is completely free to
                                            use.
                                            You can
                                            analyze and explain as many Python code snippets as you need without any cost.
                                        </p>
                                    </li>

                                    <li class="accordion-item">
                                        <a class="accordion-title" href="javascript:void(0)">
                                            <i class="fas fa-plus"></i>
                                            Which programming languages are supported?
                                        </a>
                                        <p class="accordion-content">Currently, the AI Code Explainer primarily focuses on
                                            Python,
                                            but it can provide some understanding of other popular languages. We are
                                            continually
                                            working to enhance its multi-language capabilities.</p>
                                    </li>

                                    <li class="accordion-item">
                                        <a class="accordion-title" href="javascript:void(0)">
                                            <i class="fas fa-plus"></i>
                                            Can I use the explanations for learning or teaching Python?
                                        </a>
                                        <p class="accordion-content">Absolutely! The AI Python Explainer is designed to
                                            help
                                            students, educators, and Python developers learn and teach Python programming
                                            concepts more
                                            effectively.</p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    @include('pages.freetools.carousel')
@endsection

@push('scripts')
    @include('ai-tools::ai-code-explainer.schema-js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const codeInput = document.getElementById('code-input');
            const explainBtn = document.getElementById('explain-btn');
            const explanationOutput = document.getElementById('explanation-output');
            const errorElement = document.getElementById('error');
            const languageSelector = document.getElementById('language');
            const copyBtn = document.getElementById('copy-btn');
            const btnText = document.querySelector('.btn-text');
            const btnSpinner = document.querySelector('.btn-spinner');

            // Copy to clipboard functionality
            copyBtn.addEventListener('click', function() {
                const textToCopy = explanationOutput.innerText;
                if (textToCopy && !explanationOutput.querySelector('.placeholder-text')) {
                    navigator.clipboard.writeText(textToCopy).then(() => {
                        const originalTitle = copyBtn.getAttribute('title');
                        copyBtn.setAttribute('title', 'Copied!');
                        setTimeout(() => {
                            copyBtn.setAttribute('title', originalTitle);
                        }, 2000);
                    });
                }
            });

            explainBtn.addEventListener('click', async function() {
                const code = codeInput.value.trim();
                const language = languageSelector.value;

                if (!code) {
                    showError('Please enter some code to explain.');
                    return;
                }

                clearError();
                explainBtn.disabled = true;
                btnText.style.display = 'none';
                btnSpinner.style.display = 'inline-flex';

                try {
                    const explanation = await getCodeExplanation(code, language);
                    displayExplanation(explanation);
                } catch (error) {
                    showError('Error: ' + error.message);
                    console.error('Explanation error:', error);
                } finally {
                    explainBtn.disabled = false;
                    btnText.style.display = 'inline';
                    btnSpinner.style.display = 'none';
                }
            });

            function displayExplanation(explanation) {
                explanationOutput.innerHTML = '';
                const formattedExplanation = explanation.replace(/\n/g, '<br>');
                explanationOutput.innerHTML = formattedExplanation;
            }

            function showError(message) {
                errorElement.textContent = message;
                errorElement.style.display = 'block';
            }

            function clearError() {
                errorElement.textContent = '';
                errorElement.style.display = 'none';
            }

            async function getCodeExplanation(code, language) {
                const apiKey = `{{ $key }}`;
                const apiUrl =
                    'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' +
                    apiKey;

                const prompt =
                    `Explain the following ${language} code in detail, breaking down each significant part:\n\n${code}\n\nProvide the explanation in clear, easy-to-understand language. Start with a brief overview of what the code does, then explain each section or important line. Format the explanation with proper spacing for readability.`;

                const requestBody = {
                    contents: [{
                        parts: [{
                            text: prompt
                        }]
                    }]
                };

                let retries = 1000; // Number of times to retry
                let delay = 1000; // Initial delay in milliseconds (1 second)
                let responseBreak = true; // Flag to track if we got a response
                for (let i = 0; i < retries; i++) {
                    responseBreak = true; // Flag to track if we got a response

                    const response = await fetch(apiUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(requestBody)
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
                        throw new Error(errorData.error?.message ||
                            `API request failed with status ${response.status}`);
                    }

                    const data = await response.json();

                    if (data.candidates?.[0]?.content?.parts?.[0]?.text) {

                        if (responseBreak === true) {
                            console.log(
                                `${i+1}. successfully response given status: the API responded successfully with a readability analysis.`
                            );
                            // break; // Exit the retry loop after a successful analysis
                            return data.candidates[0].content.parts[0].text;
                        }


                    } else {
                        throw new Error('Unexpected response format from API');
                    }


                }
            }
        });
    </script>
@endpush

</body>

</html>

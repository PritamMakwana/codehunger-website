@extends('layouts.app')
@inject('adService', 'App\Services\AdService')
@push('styles')
    <style>
        .tool-container {
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;
            text-align: center;
        }

        .in {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .result {
            margin-top: 10px;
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

        #summaryLength {
            padding: 8px 12px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        #summarizeBtn {
            background-color: #dc133b;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        #summarizeBtn:hover {
            background-color: #dc133b51;
        }

        #summarizeBtn:disabled {
            background-color: #95a5a6;
            cursor: not-allowed;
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

        .result {
            display: none;
            margin-top: 20px;
            padding: 15px;
            background-color: #e8f4fc;
            border-radius: 4px;
            border-left: 4px solid #dc133b;
            text-align: justify;
        }

        .stats {
            font-size: 14px;
            color: #7f8c8d;
            margin-top: 10px;
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Best tool AI Text Summarizer: Convert Long Text to Short Text in Seconds!</h1>
        <p>Need to condense lengthy articles or documents? Our <strong>best AI tool</strong> summarizes long text into
            short, meaningful summaries instantly. Ideal for students, researchers, and busy professionals!</p>
    </div>
    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h2>Free AI Text Summarizer: The Best Tool for Long to Short Text</h2>
                <p>This <strong>best-in-class tool</strong> uses advanced AI to analyze long text and generate concise short
                    summaries while preserving key points. Save hours of reading!</p>
                <h5>Example:</h5>
                <ul>
                    <li><strong>Long Text Input (500 words):</strong> "A detailed article about climate change impacts..."
                    </li>
                    <li><strong>Short Text Output:</strong> "Climate change threatens ecosystems and economies, requiring
                        urgent action."</li>
                </ul>
                <p>Whether you need to summarize essays, reports, or articles, this is the <strong>best tool</strong> for
                    quick, accurate results.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/AI-Text-Summarizer/banner.png') }}"
                    alt="Best Tool to Summarize Long Text to Short">
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')


    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the AI Text Summarizer Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/input.png') }}" />
                        </div>
                        <h5>1. Input Text</h5>
                        <p>Paste or type the text you want to summarize into the input field.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/ai-text-summarizer.png') }}" />
                        </div>
                        <h5>2. Analyze Text</h5>
                        <p>Click the "Summarize" button to let the AI process and analyze the input text.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/summary.png') }}" />
                        </div>
                        <h5>3. Get Summary</h5>
                        <p>View the concise summary generated by the AI, highlighting the key points of the text.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Steps Area -->

    @include('components.ads.default_tools_ads')
    <div class="container my-2">
        <div class="row">
            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="tool-container">
                    <h1 class="d-flex justify-content-center m-2">AI Text Summarizer</h1>
                    <div class="container">
                        <textarea id="inputText" class="ai-textarea" placeholder="Paste your text here..."></textarea>
                        <div class="controls">
                            <select id="summaryLength">
                                <option value="short">Short Summary</option>
                                <option value="medium" selected>Medium Summary</option>
                                <option value="long">Long Summary</option>
                            </select>

                            <button id="summarizeBtn" onclick="summarizeText()">Summarize</button>
                        </div>
                        <div class="loading" id="loadingIndicator">
                            <div class="spinner"></div>
                            <p>Generating summary...</p>
                        </div>
                        <div class="result" id="resultContainer">
                            <h3>Summary:</h3>
                            <div id="summaryResult"></div>
                            <div class="stats" id="summaryStats"></div>
                            <button id="copyBtn" onclick="copySummary()" style="display: none; margin-top: 10px;"
                                class="btn btn-danger">
                                Copy Summary
                            </button>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="card">
                    <div class="card-header d-flex justify-content-center mb-1">
                        <h3 class="my-1 ">Why Use the Best AI Text Summarizer?</h3>
                    </div>
                    <div class="m-3">

                        <h6><strong>From Long to Short in Seconds:</strong></h6>
                        <p><strong>Best for efficiency:</strong> Convert long documents into short summaries without losing
                            key insights.</p>
                        <p><strong>Accuracy:</strong> AI ensures the short output retains the essence of the original long
                            text.</p>

                        <h6><strong>Time-Saving: </strong></h6>
                        <p><strong> Quick Summaries:</strong> The AI Text Summarizer processes lengthy text in seconds,
                            saving users valuable time.</p>
                        <p><strong> Efficient Workflow:</strong> By providing concise summaries, it allows users to focus on
                            key points without reading the entire text.</p>

                        <h6><strong>Improved Productivity: </strong></h6>
                        <p><strong> Enhanced Understanding:</strong> Summaries highlight the most important information,
                            making it easier to grasp the essence of the content.</p>
                        <p><strong> Better Decision-Making:</strong> With clear and concise information, users can make
                            informed decisions faster.</p>

                        <h6><strong>Accessible and Easy to Use: </strong></h6>
                        <p><strong> User-Friendly Interface:</strong> The tool is designed to be intuitive, making it
                            accessible to users of all skill levels.</p>
                        <p><strong> Versatile Applications:</strong> Ideal for students, professionals, and anyone dealing
                            with large amounts of text.</p>

                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">AI Text Summarizer FAQ</span>
                <h2>Frequently Asked Questions About the Best AI Text Summarizer</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/AI-Text-Summarizer/qna.jpg') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>How Our AI Text Summarizer Works: Long Text to Short in Seconds</h2>
                    <p>Discover why our tool is the <strong>best AI text summarizer</strong> for converting <strong>long
                            text</strong> into <strong>short</strong>, meaningful summaries. Get answers to common questions
                        below.</p>
                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What is an AI Text Summarizer?
                                </a>

                                <p class="accordion-content show">An AI Text Summarizer is a tool that uses artificial
                                    intelligence to condense lengthy text into concise summaries while retaining the core
                                    meaning and key points.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is this the best tool for summarizing long articles?
                                </a>
                                <p class="accordion-content">Yes! Our AI Text Summarizer is the <strong>best
                                        tool</strong> to condense <strong>long text</strong> (articles, reports, essays)
                                    into <strong>short</strong>, accurate summaries while preserving key points.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How does it convert long text to short summaries?
                                </a>
                                <p class="accordion-content">The tool uses NLP to analyze <strong>long text</strong>,
                                    extract core ideas, and generate a <strong>short</strong> version without losing
                                    context. Perfect for research or quick reviews.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I adjust the length of the short summary?
                                </a>
                                <p class="accordion-content">Absolutely! Customize the summary length to get a
                                    <strong>short</strong> overview or a slightly detailed version of your <strong>long
                                        text</strong>.
                                </p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How does the AI Text Summarizer work?
                                </a>

                                <p class="accordion-content">The AI Text Summarizer analyzes the input text using advanced
                                    natural language processing algorithms to identify the most important sentences and key
                                    points, then generates a concise summary.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the AI Text Summarizer free to use?
                                </a>

                                <p class="accordion-content">Yes, our AI Text Summarizer is completely free to use. You can
                                    summarize as much text as you need without any cost.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I summarize text in different languages?
                                </a>

                                <p class="accordion-content">Currently, the AI Text Summarizer supports text in English. We
                                    are working on adding support for additional languages in the future.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the summarized text accurate?
                                </a>

                                <p class="accordion-content">The AI Text Summarizer is designed to provide accurate and
                                    meaningful summaries. However, the quality of the summary may vary depending on the
                                    complexity and structure of the input text.</p>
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
    @include('ai-tools::ai-text-summarizer.schema-js')
    <!-- Load TensorFlow.js and Universal Sentence Encoder -->
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/universal-sentence-encoder@latest"></script>
    <script>
        // Global variables
        let model;
        let isModelLoading = false;

        // Initialize the model when the page loads
        async function loadModel() {
            if (!model && !isModelLoading) {
                isModelLoading = true;
                document.getElementById('summarizeBtn').disabled = true;
                document.getElementById('summarizeBtn').textContent = 'Loading AI Model...';

                try {
                    // Load the Universal Sentence Encoder model
                    model = await use.load();
                    console.log('Model loaded successfully');
                    document.getElementById('summarizeBtn').disabled = false;
                    document.getElementById('summarizeBtn').textContent = 'Summarize';
                } catch (error) {
                    console.error('Error loading model:', error);
                    alert('Failed to load AI model. Please refresh the page and try again.');
                } finally {
                    isModelLoading = false;
                }
            }
        }

        // Call loadModel when the page loads
        window.onload = loadModel;

        // Main summarization function
        async function summarizeText() {
            const inputText = document.getElementById('inputText').value.trim();
            const summaryLength = document.getElementById('summaryLength').value;

            if (!inputText) {
                alert('Please enter some text to summarize');
                return;
            }

            if (!model) {
                alert('AI model is still loading. Please wait...');
                return;
            }

            // UI updates
            document.getElementById('summarizeBtn').disabled = true;
            document.getElementById('loadingIndicator').style.display = 'block';
            document.getElementById('resultContainer').style.display = 'none';
            document.getElementById('copyBtn').style.display = 'none';

            try {
                // Split text into sentences
                const sentences = splitIntoSentences(inputText);

                // Get sentence embeddings
                const embeddings = await model.embed(sentences);

                // Calculate sentence importance scores
                const scores = calculateSentenceScores(embeddings);

                // Generate summary based on scores and desired length
                const summary = generateSummary(sentences, scores, summaryLength);

                // Display results
                document.getElementById('summaryResult').textContent = summary;
                document.getElementById('summaryStats').textContent =
                    `Original: ${countWords(inputText)} words | Summary: ${countWords(summary)} words`;
                document.getElementById('resultContainer').style.display = 'block';
                document.getElementById('copyBtn').style.display = 'inline-block';
            } catch (error) {
                console.error('Summarization error:', error);
                alert('Error generating summary. Please try again.');
            } finally {
                document.getElementById('loadingIndicator').style.display = 'none';
                document.getElementById('summarizeBtn').disabled = false;
            }
        }

        // Function to copy summary to clipboard
        function copySummary() {
            const summaryText = document.getElementById('summaryResult').textContent;
            navigator.clipboard.writeText(summaryText).then(() => {
                // Change button text temporarily to show success
                const copyBtn = document.getElementById('copyBtn');
                copyBtn.textContent = 'Copied!';
                setTimeout(() => {
                    copyBtn.textContent = 'Copy Summary';
                }, 2000);
            }).catch(err => {
                console.error('Failed to copy text: ', err);
                alert('Failed to copy summary to clipboard');
            });
        }

        // Helper function to split text into sentences
        function splitIntoSentences(text) {
            // Basic sentence splitting - can be improved with more sophisticated regex
            return text.split(/(?<=[.!?])\s+/).filter(s => s.trim().length > 0);
        }

        // Calculate sentence importance scores using embeddings
        function calculateSentenceScores(embeddings) {
            const scores = [];
            const embeddingsArray = embeddings.arraySync();

            // Simple scoring based on similarity to other sentences
            for (let i = 0; i < embeddingsArray.length; i++) {
                let score = 0;
                for (let j = 0; j < embeddingsArray.length; j++) {
                    if (i !== j) {
                        score += cosineSimilarity(embeddingsArray[i], embeddingsArray[j]);
                    }
                }
                scores.push(score);
            }

            return scores;
        }

        // Generate summary based on scores
        function generateSummary(sentences, scores, length) {
            // Pair sentences with their scores
            const scoredSentences = sentences.map((sentence, index) => ({
                sentence,
                score: scores[index],
                index
            }));

            // Determine how many sentences to include
            let sentenceCount;
            switch (length) {
                case 'short':
                    sentenceCount = Math.max(1, Math.floor(sentences.length * 0.2));
                    break;
                case 'long':
                    sentenceCount = Math.max(1, Math.floor(sentences.length * 0.4));
                    break;
                default: // medium
                    sentenceCount = Math.max(1, Math.floor(sentences.length * 0.3));
            }

            // Sort by score (descending) and take top sentences
            scoredSentences.sort((a, b) => b.score - a.score);
            const topSentences = scoredSentences.slice(0, sentenceCount);

            // Sort back to original order and join
            topSentences.sort((a, b) => a.index - b.index);
            return topSentences.map(s => s.sentence).join(' ');
        }

        // Calculate cosine similarity between two vectors
        function cosineSimilarity(vecA, vecB) {
            let dotProduct = 0;
            let normA = 0;
            let normB = 0;

            for (let i = 0; i < vecA.length; i++) {
                dotProduct += vecA[i] * vecB[i];
                normA += vecA[i] * vecA[i];
                normB += vecB[i] * vecB[i];
            }

            normA = Math.sqrt(normA);
            normB = Math.sqrt(normB);

            return dotProduct / (normA * normB);
        }

        // Count words in a string
        function countWords(text) {
            return text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
        }
    </script>
@endpush

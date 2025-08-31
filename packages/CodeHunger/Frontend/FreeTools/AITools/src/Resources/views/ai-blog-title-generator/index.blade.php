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
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Free AI Meta Title & Blog Title Generator Tool</h1>
        <p>This tool uses AI to generate not just blog headlines, but also SEO-friendly meta titles and concise short titles
            ideal for social media or search snippets.</p>

    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h2>Free AI-Powered Blog Title Generator</h2>
                <h6><strong>SEO Optimization: </strong></h6>
                <p><strong> Meta Titles:</strong> Generate optimized meta titles that improve your click-through rates in
                    search engine results.</p>
                <p><strong> Short Titles:</strong> Create concise, punchy titles perfect for social media sharing or mobile
                    screens.</p>
                <p>This advanced tool uses artificial intelligence to generate dozens of creative, SEO-optimized blog title
                    ideas in seconds. Just enter your topic, choose your style, and get instant title suggestions.</p>

                <h5>Example AI-Generated Titles:</h5>
                <ul>
                    <li>For "digital marketing trends":</li>
                    <ul>
                        <li><strong>Generated Titles:</strong>
                            <p>1. "10 Digital Marketing Trends Dominating 2023"</p>
                            <p>2. "The Future of Digital Marketing: What You Need to Know"</p>
                            <p>3. "AI in Marketing: The Game-Changing Trends for 2025"</p>
                        </li>
                    </ul>
                </ul>
                <p>Our AI Blog Title Generator helps content creators overcome writer's block and create headlines that
                    drive clicks and engagement.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/AI-Blog-Title-Generator/banner.webp') }}"
                    alt="AI Blog Title Generator Tool Interface">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')

    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the AI Blog Title Generator</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/php-types-1.png') }}" />
                        </div>
                        <h5>1. Enter Topic</h5>
                        <p>Type your main subject or keywords in the input box (e.g., "vegan recipes" or "social media
                            marketing").</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/s-2-tap.png') }}" />
                        </div>
                        <h5>2. Customize Options</h5>
                        <p>Select your preferred:Tone,Format</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/click-now.png') }}" />
                        </div>
                        <h5>3. Generate Titles</h5>
                        <p>Click the "Generate Titles" button to create optimized blog title suggestions.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/ai-text-summarizer.png') }}" />
                        </div>
                        <h5>4. Copy & Use</h5>
                        <p>Copy individual titles or all results with one click to use in your content planning.</p>
                        <p><i>Tip: Try different tone/format combinations for more variety!</i></p>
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
                    <div class="tool-header">
                        <h1 class="tool-title">AI Blog Title Generator</h1>
                        <p class="tool-subtitle">Generate blog titles using advanced NLP</p>
                    </div>

                    <div class="input-group">
                        <textarea id="topicInput" class="text-input"
                            placeholder="Enter your topic (e.g., 'healthy eating', 'digital marketing')"></textarea>
                        <div class="row">
                            <div class="control-group col-lg-6 col-md-12 col-sm-12">
                                <label for="toneSelect">Tone:</label>
                                <select id="toneSelect" class="style-select">
                                    <option value="neutral">Neutral</option>
                                    <option value="provocative">Provocative</option>
                                    <option value="fun">Fun/Playful</option>
                                    <option value="authoritative">Authoritative</option>
                                    <option value="emotional">Emotional</option>
                                </select>
                            </div>

                            <div class="control-group col-lg-6 col-md-12 col-sm-12">
                                <label for="formatSelect">Format:</label>
                                <select id="formatSelect" class="style-select">
                                    <option value="list">Listicle</option>
                                    <option value="howto">How-To</option>
                                    <option value="question">Question</option>
                                    <option value="ultimate">Ultimate Guide</option>
                                    <option value="trends">Trends</option>
                                </select>
                            </div>

                            <div class="control-group col-lg-6 col-md-12 col-sm-12 mt-3">
                                <button id="generateBtn" class="generate-button">
                                    <span class="btn-icon">✨</span> Generate Titles
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="loadingIndicator" class="loading-indicator">
                        <div class="spinner"></div>
                        <p>Analyzing topic...</p>
                        <p class="loading-sub">Generating optimized titles</p>
                    </div>

                    <div id="resultsContainer" class="results-container">
                        <div class="results-header">
                            <h3>Your Generated Titles</h3>
                            <div class="results-meta">
                                <span id="resultsCount">titles generated</span>
                                <button id="copyBtn" class="copy-button">
                                    <span class="btn-icon">📋</span> Copy All
                                </button>
                            </div>
                        </div>
                        <div id="titlesOutput" class="titles-output"></div>
                    </div>
                </div>


            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="card">
                    <div class="card-header d-flex justify-content-center mb-1">
                        <h3 class="my-1 ">Why Use Our AI Blog Title Generator?</h3>
                    </div>
                    <div class="m-3">

                        <h4><strong>Boost Your Content's Click-Through Rate</strong></h4>
                        <p><strong>SEO-Optimized Titles:</strong> Our generator creates titles with proven structures that
                            perform well in search engines.</p>
                        <p><strong>Engagement-Focused:</strong> Every generated title is designed to capture attention and
                            encourage clicks.</p>

                        <h4><strong>Enhance Your Content Strategy</strong></h4>
                        <p><strong>Overcome Writer's Block:</strong> Get instant inspiration when you're stuck for ideas.
                        </p>
                        <p><strong>Content Planning:</strong> Generate multiple title variations for your content calendar.
                        </p>

                        <h4><strong>Save Time & Increase Productivity</strong></h4>
                        <p><strong>Instant Results:</strong> Create dozens of title ideas in seconds, not hours.</p>
                        <p><strong>No Creative Fatigue:</strong> Let AI handle the brainstorming so you can focus on
                            writing.</p>

                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">AI Blog Title Generator FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/AI-Blog-Title-Generator/faq.webp') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About AI Blog Title Generator</h2>
                    <p>Below are some common questions users have about our AI Blog Title Generator tool. These answers will
                        help
                        you better understand how to use the tool effectively.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What is an AI Blog Title Generator?
                                </a>

                                <p class="accordion-content show">An AI Blog Title Generator is a tool that uses artificial
                                    intelligence to create engaging and optimized blog titles based on your input topic,
                                    tone, and format.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How does the AI Blog Title Generator work?
                                </a>

                                <p class="accordion-content">The AI Blog Title Generator analyzes your input using advanced
                                    natural language processing algorithms and generates creative and relevant blog titles
                                    tailored to your preferences.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the AI Blog Title Generator free to use?
                                </a>

                                <p class="accordion-content">Yes, our AI Blog Title Generator is completely free to use.
                                    You can
                                    generate as many blog titles as you need without any cost.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I generate titles in different languages?
                                </a>

                                <p class="accordion-content">Currently, the AI Blog Title Generator supports title
                                    generation in English. We
                                    are working on adding support for additional languages in the future.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Are the generated titles SEO-friendly?
                                </a>

                                <p class="accordion-content">Yes, the AI Blog Title Generator is designed to create
                                    SEO-friendly titles that can help improve your blog's visibility and engagement.</p>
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
    @include('ai-tools::ai-blog-title-generator.schema-js')


    <!-- Free NLP Libraries via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/compromise@latest/builds/compromise.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/rita@2.8.1/dist/rita.min.js"></script>

    <script>
        // DOM Elements
        const topicInput = document.getElementById('topicInput');
        const generateBtn = document.getElementById('generateBtn');
        const loadingIndicator = document.getElementById('loadingIndicator');
        const resultsContainer = document.getElementById('resultsContainer');
        const titlesOutput = document.getElementById('titlesOutput');
        const copyBtn = document.getElementById('copyBtn');
        const resultsCount = document.getElementById('resultsCount');

        // Hide elements initially
        loadingIndicator.style.display = 'none';
        resultsContainer.style.display = 'none';

        // Generate titles when button clicked
        generateBtn.addEventListener('click', generateTitles);
        copyBtn.addEventListener('click', copyTitles);

        async function generateTitles() {
            const topic = topicInput.value.trim();
            const tone = document.getElementById('toneSelect').value;
            const format = document.getElementById('formatSelect').value;
            const length = 'long';

            if (!topic) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Please enter a topic first!',
                });
                return;
            }

            // Show loading state
            generateBtn.disabled = true;
            loadingIndicator.style.display = 'flex';
            resultsContainer.style.display = 'none';
            titlesOutput.innerHTML = '';

            // Simulate processing delay (in real use, this would be NLP processing)
            setTimeout(() => {
                const titles = processWithNLP(topic, tone, format, length);
                displayTitles(titles);
                loadingIndicator.style.display = 'none';
                resultsContainer.style.display = 'block';
                generateBtn.disabled = false;
            }, 1800);
        }

        function processWithNLP(topic, tone, format, length) {
            // Use Compromise.js for NLP processing
            const doc = window.nlp(topic);
            const nouns = doc.nouns().out('array');
            const adjectives = doc.adjectives().out('array');
            const verbs = doc.verbs().toInfinitive().out('array');

            // Use RiTa.js for creative variations
            const keywords = nouns.length ? nouns : [topic];
            const baseKeyword = keywords[0];
            const similarWords = RiTa.rhymes(baseKeyword).slice(0, 3);
            const currentYear = new Date().getFullYear();

            // Generate title templates based on format
            let templates = [];

            // Listicle templates
            const listTemplates = [
                `10 ${baseKeyword} ${tone === 'fun' ? 'Hacks' : 'Strategies'} You Need to Know`,
                `7 ${adjectives[0] || 'Essential'} ${baseKeyword} Tips`,
                `5 ${baseKeyword} Mistakes Everyone Makes`,
                `15 ${baseKeyword} Ideas That Actually Work`,
                `The ${adjectives[0] || 'Ultimate'} List of ${baseKeyword} Resources`,
                `${similarWords[0] ? `7 ${similarWords[0]}` : '9 Powerful'} Ways to ${verbs[0] || 'Master'} ${baseKeyword}`,
                `21 ${baseKeyword} ${tone === 'authoritative' ? 'Facts' : 'Secrets'} Revealed`,
                `The Top ${length === 'long' ? '17' : '9'} ${baseKeyword} ${tone === 'provocative' ? 'Secrets' : 'Tips'}`,
                `${length === 'long' ? '17' : '7'} ${baseKeyword} ${tone === 'fun' ? 'Hacks' : 'Methods'} That Work`,
                `13 ${baseKeyword} ${tone === 'authoritative' ? 'Principles' : 'Ideas'} for ${currentYear}`
            ];

            // How-To templates
            const howtoTemplates = [
                `How to ${verbs[0] || 'Master'} ${baseKeyword}: A Step-by-Step Guide`,
                `How to ${baseKeyword} Like a ${tone === 'authoritative' ? 'Pro' : 'Genius'}`,
                `How to ${verbs[0] || 'Solve'} Your ${baseKeyword} Problems`,
                `The Beginner's Guide to ${baseKeyword}`,
                `How to ${verbs[0] || 'Use'} ${baseKeyword} for ${tone === 'fun' ? 'Awesome' : 'Maximum'} Results`,
                `How I ${verbs[0] || 'Learned'} to ${baseKeyword} in ${length === 'long' ? 'One Month' : '7 Days'}`,
                `The ${tone === 'authoritative' ? 'Scientific' : 'Smart'} Way to ${baseKeyword}`,
                `How to ${baseKeyword} ${tone === 'fun' ? 'Without Breaking a Sweat' : 'With Ease'}`,
                `How to ${verbs[0] || 'Achieve'} ${baseKeyword} ${tone === 'provocative' ? 'Faster Than Anyone Else' : 'Quickly'}`,
                `The ${tone === 'authoritative' ? 'Definitive' : 'Complete'} Guide to ${baseKeyword}`
            ];

            // Question templates
            const questionTemplates = [
                `Why ${baseKeyword} Matters More Than You Think`,
                `Is ${baseKeyword} Really Worth It?`,
                `What Nobody Tells You About ${baseKeyword}`,
                `Can You Really ${verbs[0] || 'Master'} ${baseKeyword}?`,
                `Are You Making These ${baseKeyword} Mistakes?`,
                `What's the ${tone === 'fun' ? 'Deal' : 'Truth'} With ${baseKeyword}?`,
                `Why Does ${baseKeyword} ${tone === 'provocative' ? 'Suck' : 'Work'}?`,
                `How ${baseKeyword} Can ${tone === 'emotional' ? 'Change Your Life' : 'Help You'}`,
                `What's the ${tone === 'authoritative' ? 'Science' : 'Secret'} Behind ${baseKeyword}?`,
                `Is ${baseKeyword} ${tone === 'provocative' ? 'a Scam' : 'Right for You'}?`
            ];

            // Ultimate Guide templates
            const ultimateTemplates = [
                `The Ultimate Guide to ${baseKeyword}`,
                `${baseKeyword} Explained: Everything You Need to Know`,
                `The Complete ${baseKeyword} Handbook`,
                `${baseKeyword}: From Beginner to Expert`,
                `The ${tone === 'authoritative' ? 'Definitive' : 'Only'} ${baseKeyword} Guide You'll Ever Need`,
                `Mastering ${baseKeyword}: The ${tone === 'fun' ? 'Fun' : 'Complete'} Way`,
                `${baseKeyword} ${currentYear}: The ${length === 'long' ? 'Comprehensive' : 'Essential'} Guide`,
                `All About ${baseKeyword}: ${tone === 'provocative' ? 'The Truth' : 'The Facts'}`,
                `The ${length === 'long' ? 'Exhaustive' : 'Complete'} Guide to ${baseKeyword}`,
                `${baseKeyword} Uncovered: ${tone === 'authoritative' ? 'Facts' : 'Secrets'} You Should Know`
            ];

            // Trends templates
            const trendsTemplates = [
                `${baseKeyword} Trends That Will Dominate ${currentYear}`,
                `The Future of ${baseKeyword}: ${currentYear} Predictions`,
                `${baseKeyword} in ${currentYear}: What's Changing?`,
                `The ${currentYear} ${baseKeyword} ${tone === 'authoritative' ? 'Report' : 'Guide'}`,
                `Where Is ${baseKeyword} Heading in ${currentYear}?`,
                `The ${tone === 'provocative' ? 'Shocking' : 'Latest'} ${baseKeyword} Trends for ${currentYear}`,
                `${currentYear}'s Biggest ${baseKeyword} ${tone === 'fun' ? 'Wins' : 'Developments'}`,
                `How ${baseKeyword} Is Evolving in ${currentYear}`,
                `The ${baseKeyword} Trends You Can't Ignore in ${currentYear}`,
                `What's New in ${baseKeyword} for ${currentYear}?`
            ];

            switch (format) {
                case 'list':
                    templates = listTemplates;
                    break;
                case 'howto':
                    templates = howtoTemplates;
                    break;
                case 'question':
                    templates = questionTemplates;
                    break;
                case 'ultimate':
                    templates = ultimateTemplates;
                    break;
                case 'trends':
                    templates = trendsTemplates;
                    break;
                default:
                    templates = listTemplates;
            }

            // Apply tone modifications
            return templates.map(title => {
                // Apply length modifications
                if (length === 'short') {
                    title = title.replace(/:\s.*/, '') // Remove subtitles after colon
                        .replace(/\s\S+$/, match => match.length > 5 ? '' : match); // Remove last word if long
                } else if (length === 'long') {
                    if (!title.includes(':') && !title.includes('?')) {
                        title +=
                            `: ${tone === 'authoritative' ? 'A Comprehensive' : 'The Best'} ${tone === 'fun' ? 'Fun' : ''} Way`;
                    }
                }

                // Apply tone modifications
                switch (tone) {
                    case 'provocative':
                        return title.replace('.', '!')
                            .replace('You Need to Know', 'They Don\'t Want You to Know')
                            .replace('Tips', 'Secrets')
                            .replace('Guide', 'Exposé')
                            .replace('How to', 'Why You Should');
                    case 'fun':
                        return title.replace('Strategies', 'Hacks')
                            .replace('Guide', 'Fun Guide')
                            .replace('How to', 'The Lazy Person\'s Guide to')
                            .replace('Mistakes', 'Oops Moments')
                            .replace('Principles', 'Fun Facts');
                    case 'authoritative':
                        return title.replace('Tips', 'Proven Techniques')
                            .replace('Guide', 'Definitive Guide')
                            .replace('How to', 'The Science Behind')
                            .replace('Ideas', 'Evidence-Based Methods')
                            .replace('Ways', 'Strategies');
                    case 'emotional':
                        return title.replace('Guide', 'Heartfelt Guide')
                            .replace('How to', 'Why You Should')
                            .replace('Tips', 'Life-Changing Lessons')
                            .replace('Strategies', 'Powerful Insights')
                            .replace('Ways', 'Transformative Approaches');
                    default:
                        return title;
                }
            });
        }

        function displayTitles(titles) {
            titlesOutput.innerHTML = '';
            const list = document.createElement('ol');
            list.className = 'titles-list';

            titles.forEach((title, index) => {
                const item = document.createElement('li');
                item.className = 'title-item';

                const itemNumber = document.createElement('span');
                itemNumber.className = 'item-number';
                itemNumber.textContent = `${index + 1}.`;

                const itemText = document.createElement('span');
                itemText.className = 'item-text';
                itemText.textContent = title;

                const copyIcon = document.createElement('span');
                copyIcon.className = 'copy-icon';
                copyIcon.textContent = '📋';
                copyIcon.title = 'Copy this title';
                copyIcon.onclick = () => {
                    navigator.clipboard.writeText(title);
                    copyIcon.textContent = '✓';
                    setTimeout(() => copyIcon.textContent = '📋', 2000);
                };

                item.appendChild(itemNumber);
                item.appendChild(itemText);
                item.appendChild(copyIcon);
                list.appendChild(item);
            });

            titlesOutput.appendChild(list);
            resultsCount.textContent = `${titles.length} titles generated`;
        }

        function copyTitles() {
            const titles = Array.from(document.querySelectorAll('.item-text'))
                .map(el => el.textContent)
                .join('\n');

            navigator.clipboard.writeText(titles).then(() => {
                copyBtn.innerHTML = '<span class="btn-icon">✓</span> Copied!';
                setTimeout(() => {
                    copyBtn.innerHTML = '<span class="btn-icon">📋</span> Copy All';
                }, 2000);
            });
        }
    </script>
@endpush

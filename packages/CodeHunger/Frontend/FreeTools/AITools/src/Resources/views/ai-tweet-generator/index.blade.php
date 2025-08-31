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

        /* end basic page ui*/

        .input-section,
        .output-section {
            background-color: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
        }

        .section-title i {
            color: #1DA1F2;
        }

        .label-align {
            display: flex;
            justify-content: flex-start;
            margin-top: 3%;
        }

        #tweet-topic,
        #tone,
        #hashtags,
        #key-points {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #dc133b;
            border-radius: 4px;
            font-family: inherit;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        #key-points {
            width: 100%;
            border: 1px solid #eeeeee;
            padding: 1%;
        }

        #tweet-topic:focus,
        #tone:focus,
        #hashtags:focus,
        #key-points:focus {
            outline: none;
            border-color: #dc133b;
        }

        #key-points:focus {
            min-height: 120px;
            resize: vertical;
        }

        #generate-btn {
            background-color: #dc133b;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        #generate-btn:hover {
            background-color: #dc133b;
        }

        #generate-btn:disabled {
            background-color: #E0E0E0;
            cursor: not-allowed;
        }

        .output-container {
            min-height: 150px;
            border: 1px solid #DADCE0;
            border-radius: 4px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            white-space: pre-wrap;
            background-color: #F8F9FA;
            font-size: 1.1rem;
            line-height: 1.5;
        }

        .output-actions {
            display: flex;
            gap: 1rem;
        }

        .copy-btn {
            background-color: #34A853;
        }

        .copy-btn:hover {
            background-color: #2E8B47;
        }

        .btn-primary {
            background-color: #1DA1F2;
        }

        .btn-primary:hover {
            background-color: #1991DA;
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .success-message {
            color: #34A853;
            font-weight: 500;
            margin-top: 0.5rem;
            display: none;
        }

        .fa-twitter {
            color: white;
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Effortlessly Create Tweets with Our AI Tweet Generator! | Post Generation</h1>
        <p>Need engaging tweets in seconds? Our AI-powered tweet generator crafts creative, relevant, and impactful tweets
            for individuals, brands, and professionals, making **post generation** a breeze. Just enter your topic or idea
            and let AI do the rest!</p>
    </div>
    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free AI Tweet Generator Tool for Easy Post Generation</h1>
                <p>This tool uses advanced AI algorithms to generate tailored tweets. Simply provide your topic, keywords,
                    or message to receive concise, catchy tweets ready to share with your audience, significantly speeding
                    up your **post generation** efforts.</p>

                <h5>Example Usage:</h5>
                <ul>
                    <li>If a user enters their tweet idea:</li>
                    <ul>
                        <li><strong>Input:</strong>
                            <p>Topic: Remote work benefits. Keywords: productivity, flexibility, work-life balance.</p>
                        </li>
                        <li><strong>Generated Tweet:</strong>
                            <p>Remote work boosts productivity and offers the flexibility we all need for better work-life
                                balance! 💻🏡 #RemoteWork #Productivity</p>
                        </li>
                    </ul>
                </ul>

                <p>Our **AI Tweet Generator** is the perfect solution for anyone looking to boost their social media
                    presence
                    and streamline their content creation process, especially for efficient **post generation**.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/AITweetGenerator/banner.webp') }}" alt="Image">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')

    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the AI Tweet Generator Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/input.png') }}" />
                        </div>
                        <h5>1. Input </h5>
                        <p>Describe your tweet topic and key points</p>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/ai.png') }}" />
                        </div>
                        <h5>2. Generate </h5>
                        <p>Click button to create AI-powered tweet</p>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/share.png') }}" />
                        </div>
                        <h5>3. Share </h5>
                        <p>Copy or post directly to Twitter</p>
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
                        <h1 class="tool-title">AI Tweet Generator</h1>
                        <p class="tool-subtitle">Create engaging, viral tweets instantly with AI, simplifying your **post
                            generation**</p>
                    </div>

                    <div class="row">
                        <div class="input-section">
                            <h2 class="section-title"><i class="fab fa-twitter me-2"></i>Tweet Details</h2>

                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="label-align" for="tweet-topic">What's your tweet about? <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" id="tweet-topic"
                                            placeholder="e.g. Productivity tips, AI news, personal thoughts" required>
                                    </div>
                                </div>

                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="label-align" for="key-points">Key points to include</label>
                                        <textarea rows="3" id="key-points" placeholder="List the main points you want to cover (optional)"></textarea>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label class="label-align" for="tone">Tone</label>
                                        <select id="tone" class="form-control">
                                            <option value="professional">Professional</option>
                                            <option value="casual">Casual</option>
                                            <option value="funny">Funny</option>
                                            <option value="inspirational">Inspirational</option>
                                            <option value="controversial">Controversial</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label class="label-align" for="hashtags">Include hashtags?</label>
                                        <select id="hashtags" class="form-control">
                                            <option value="yes">Yes</option>
                                            <option value="no">No</option>
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="d-flex justify-content-start mt-2">
                                <button id="generate-btn">
                                    <span id="btn-text"><i class="fab fa-twitter me-2"></i>Generate Tweet</span>
                                    <span id="btn-loader" class="loading" style="display: none;"></span>
                                </button>
                            </div>
                        </div>

                        <div class="output-section">
                            <h2 class="section-title"><i class="fab fa-twitter me-2"></i> Generated Tweet</h2>

                            <div class="output-container" id="output-text"></div>

                            <div class="output-actions">
                                <button id="copy-btn" class="copy-btn btn " disabled>
                                    <i class="fas fa-copy"></i> Copy to Clipboard
                                </button>
                                <button id="tweet-btn" class="btn btn-primary" disabled>
                                    <i class="fab fa-twitter"></i> Post to Twitter
                                </button>
                            </div>

                            <div class="success-message" id="success-message">
                                <i class="fas fa-check-circle"></i> Copied to clipboard!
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
                <span class="sub-title">AI Tweet Generator FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/AITweetGenerator/faq.webp') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About AI Tweet Generator for Post Generation</h2>
                    <p>Below are some common questions users have about our **AI Tweet Generator** tool, focusing on how it
                        aids in **post generation**. These answers
                        will help you better understand how to use the tool effectively.</p>
                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What is an AI Tweet Generator for Post Generation?
                                </a>
                                <p class="accordion-content show">An **AI Tweet Generator** is a tool that uses
                                    artificial intelligence to create engaging and relevant tweets based on your topic,
                                    keywords, or ideas, significantly simplifying your **post generation** process.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How does the AI Tweet Generator aid in post generation?
                                </a>
                                <p class="accordion-content">The **AI Tweet Generator** analyzes the information you
                                    provide—such as your topic or keywords—and generates creative tweets using advanced
                                    language models, streamlining your **post generation** tasks.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the AI Tweet Generator free to use for post generation?
                                </a>
                                <p class="accordion-content">Yes, our **AI Tweet Generator** is completely free to use.
                                    You can generate as many tweets as you need for your **post generation** without any
                                    cost.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I customize the generated tweet for my posts?
                                </a>
                                <p class="accordion-content">Absolutely! You can edit and refine the generated tweet
                                    to better match your personal style or your audience, giving you full control over your
                                    **post generation**.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the generated tweet suitable for all post generation topics?
                                </a>
                                <p class="accordion-content">The **AI Tweet Generator** is designed to create tweets for a
                                    wide
                                    range of topics and industries for efficient **post generation**. However, you should
                                    review and adjust the content to
                                    ensure it fits your specific needs.</p>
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
    @include('ai-tools::ai-tweet-generator.schema-js')

    <script>
        document.getElementById('output-text').textContent = "Your AI-generated tweet will appear here...";

        Array.from(document.getElementsByClassName('output-section')).forEach(el => el.style.display = 'none');

        // Replace with your actual API key (in production, use environment variables or backend)
        const API_KEY = `{{ $key }}`;
        const API_URL =
            `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=${API_KEY}`;

        // DOM Elements
        const generateBtn = document.getElementById('generate-btn');
        const copyBtn = document.getElementById('copy-btn');
        const tweetBtn = document.getElementById('tweet-btn');
        const outputText = document.getElementById('output-text');
        const successMessage = document.getElementById('success-message');

        // Form inputs
        const tweetTopic = document.getElementById('tweet-topic');
        const keyPoints = document.getElementById('key-points');
        const tone = document.getElementById('tone');
        const hashtags = document.getElementById('hashtags');

        // Generate tweet
        generateBtn.addEventListener('click', async () => {
            // Validate inputs
            if (!tweetTopic.value) {

                Swal.fire({
                    title: 'Error',
                    text: 'Please tell us what your tweet is about',
                    icon: 'error',
                    confirmButtonText: 'Okay'
                });

                return;
            }

            Array.from(document.getElementsByClassName('output-section')).forEach(el => el.style.display =
                'block');

            // Show loading state
            generateBtn.disabled = true;
            document.getElementById('btn-text').style.display = 'none';
            document.getElementById('btn-loader').style.display = 'block';
            outputText.textContent = 'Crafting your perfect tweet...';

            try {
                const prompt = createPrompt();
                const tweet = await generateTweet(prompt);

                outputText.textContent = tweet;
                copyBtn.disabled = false;
                tweetBtn.disabled = false;
            } catch (error) {
                console.error('Error generating tweet:', error);
                outputText.textContent = 'Error generating tweet. Please try again.';
            } finally {
                // Reset loading state
                generateBtn.disabled = false;
                document.getElementById('btn-text').style.display = 'inline';
                document.getElementById('btn-loader').style.display = 'none';
            }
        });

        // Copy to clipboard
        copyBtn.addEventListener('click', () => {
            navigator.clipboard.writeText(outputText.textContent)
                .then(() => {
                    successMessage.style.display = 'block';
                    setTimeout(() => {
                        successMessage.style.display = 'none';
                    }, 3000);
                })
                .catch(err => {
                    console.error('Failed to copy text: ', err);
                });
        });

        // Post to Twitter (would need Twitter API integration for full functionality)
        tweetBtn.addEventListener('click', () => {
            const tweetText = encodeURIComponent(outputText.textContent);
            window.open(`https://twitter.com/intent/tweet?text=${tweetText}`, '_blank');
        });

        // Create the prompt for Gemini AI
        function createPrompt() {
            return `
Create an engaging Twitter tweet about: ${tweetTopic.value}
The tone should be ${tone.value}.
${keyPoints.value ? `Include these key points: ${keyPoints.value}` : ''}
${hashtags.value === 'yes' ? 'Include relevant hashtags' : 'Do not include any hashtags'}

Guidelines:
- Keep it concise (under 280 characters)
- Make it attention-grabbing and engaging
- Use appropriate emojis if they fit the tone
- ${hashtags.value === 'yes' ? 'Include 1-3 relevant hashtags at the end' : 'No hashtags'}
- Write in a ${tone.value} style
- Make it feel authentic and human-like
- Avoid clichés unless they're used creatively
`;
        }

        // Call Gemini AI API
        async function generateTweet(prompt) {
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
                responseBreak = true;

                const response = await fetch(API_URL, {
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
                    throw new Error(`API request failed with status ${response.status}`);
                }

                const data = await response.json();

                if (!data.candidates || !data.candidates[0].content.parts[0].text) {
                    throw new Error('Invalid response format from API');
                }


                if (responseBreak === true) {
                    console.log(
                        `${i+1}. successfully response given status: the API responded successfully with a readability analysis.`
                    );
                    // break; // Exit the retry loop after a successful analysis
                    return data.candidates[0].content.parts[0].text;
                }

            }
        }
    </script>
@endpush

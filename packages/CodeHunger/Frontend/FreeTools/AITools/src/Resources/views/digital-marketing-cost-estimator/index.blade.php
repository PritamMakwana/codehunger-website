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

        :root {
            --primary: #dc133b;
            --primary-light: #fde8ec;
            --secondary: #a50e2b;
            --dark: #1e293b;
            --light: #ffffff;
            --gray: #94a3b8;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        .tagline {
            text-align: center;
            color: var(--gray);
            font-size: 1.1rem;
            margin-bottom: 30px;
            font-weight: 400;
        }

        .section-card {
            background-color: var(--light);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .section-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        }

        .title-main {
            color: var(--primary);
        }

        .textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .textarea {
            min-height: 150px;
            resize: vertical;
        }

        .textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .tool-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(67, 97, 238, 0.1);
        }

        .tool-btn:hover {
            background-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(67, 97, 238, 0.15);
        }

        .tool-btn:active {
            transform: translateY(0);
        }

        .tool-btn i {
            margin-right: 8px;
        }

        .tool-btn-secondary {
            background-color: var(--gray);
        }

        .tool-btn-secondary:hover {
            background-color: #64748b;
        }

        #output {
            margin-top: 40px;
        }

        .loading {
            text-align: center;
            padding: 30px;
            display: none;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid var(--primary-light);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .loading-text {
            font-size: 1.1rem;
            color: var(--primary);
            font-weight: 500;
        }

        .email-form {
            background-color: var(--primary-light);
            padding: 25px;
            border-radius: 12px;
            margin-top: 30px;
            display: none;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .tooltip {
            position: relative;
            display: inline-block;
            margin-left: 8px;
            color: var(--gray);
            cursor: pointer;
        }

        .tooltip .tooltiptext {
            visibility: hidden;
            width: 200px;
            background-color: var(--dark);
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 8px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 0.9rem;
            font-weight: normal;
        }

        .tooltip:hover .tooltiptext {
            visibility: visible;
            opacity: 1;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        @media (max-width: 768px) {

            .form-row,
            .action-buttons {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Plan Your Marketing Budget with Precision — in Just a Few Clicks</h1>
        <p>Not sure how much to allocate for your next digital campaign? Whether you're building a brand, launching a
            product, or scaling your startup, our Digital Marketing Cost Estimator helps you calculate the exact budget
            you’ll need based on your goals, channels, and timeline.</p>
        <p>No more vague quotes or marketing guesswork — just actionable clarity from the start.</p>
    </div>
    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free AI Digital Marketing Cost Estimator</h1>
                <h2>Why Use a Digital Marketing Cost Estimator?</h2>
                <p>Marketing isn’t one-size-fits-all. From SEO to PPC, email to influencer outreach — every strategy comes
                    with its own cost structure. This tool allows you to:</p>
                <ul>
                    <li><strong>Forecast Realistic Budgets:</strong> Instantly know what your strategy will cost.</li>
                    <li><strong>Prioritize Spend:</strong> Choose channels that give you the best ROI.</li>
                    <li><strong>Plan Smarter:</strong> Match marketing costs with business objectives and growth stages.
                    </li>
                    <li><strong>Align Stakeholders:</strong> Share downloadable reports with teams, founders, or clients.
                    </li>
                </ul>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/AiTools/digitalMarketingAi/banner.webp') }}" alt="Image">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')

    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Digital Marketing Cost Estimator</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/entrance.png') }}" />
                        </div>
                        <h5>1. Describe Your Idea </h5>
                        <p>Briefly explain your concept in the text box.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/check-process.png') }}" />
                        </div>
                        <h5>2. Get AI Analysis </h5>
                        <p>Click "Analyze Idea" to generate a detailed..</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/summary.png') }}" />
                        </div>
                        <h5>3. Receive Report </h5>
                        <p>Enter your email to get the full analysis PDF. Check your inbox for a 6-digit verification code
                            to confirm delivery.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/view.png') }}" />
                        </div>
                        <h5>4. Review </h5>
                        <p>Use the comprehensive report covering costs, timelines, profitability, and tech stack advice to
                            plan your development.</p>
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
                        <h1 class="tool-title text-danger"><i class="fas fa-lightbulb"></i> Digital Marketing Cost Estimator
                        </h1>
                        <p class="tool-subtitle">Transform your ideas into actionable business plans with AI-powered
                            analysis</p>
                    </div>
                    <div class="section-card">
                        <div class="form-section">
                            <div class="form-group">
                                <label for="ideaInput">
                                    <h3 class="text-danger"><i class="fas fa-pencil-alt"></i> Describe Your Business Idea
                                    </h3>
                                </label>
                                <textarea id="ideaInput" class="textarea" rows="4"
                                    placeholder="Example: 'A digital marketing campaign for a new product launch targeting social media platforms, including influencer collaborations, PPC ads, and email marketing.'"></textarea>
                            </div>
                            <div class="action-buttons">
                                <button id="analyzeButton" class="btn btn-danger"><i class="fas fa-search"></i> Analyze
                                    Idea</button>
                                <button id="clearButton" class="btn btn-secondary"><i class="fas fa-broom"></i> Clear
                                    Form</button>
                            </div>
                        </div>
                    </div>

                    <div class="loading" id="loadingMessage">
                        <div class="spinner"></div>
                        <p class="loading-text">Generating comprehensive analysis...</p>
                    </div>

                    <div class="email-form" id="emailForm">
                        <h3 class="title-main"><i class="fas fa-envelope"></i> Get Your Full Analysis Report</h3>
                        <p>Enter your email to receive the complete analysis and save it for future reference.</p>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="userEmail" class="text-danger">Email Address</label>
                                <input type="email" class="form-control" id="userEmail" placeholder="your@email.com"
                                    style="background-color: white; ">
                            </div>
                        </div>

                        <div id="otpSection" style="display: none;">
                            <div class="form-group">
                                <label for="otpInput" class="text-danger">Verification Code <span class="tooltip"><i
                                            class="fas fa-info-circle"></i><span class="tooltiptext">Check your email for
                                            the
                                            6-digit verification code</span></span></label>
                                <input class="form-control" type="text" id="otpInput" placeholder="Enter 6-digit OTP"
                                    maxlength="6" style="background-color: white;">
                            </div>
                        </div>

                        <div class="action-buttons">
                            <button id="submitEmailButton" class="btn btn-danger"><i class="fas fa-paper-plane"></i> Send
                                Analysis</button>
                            <button id="verifyOtpButton" class="btn btn-danger" style="display: none;"><i
                                    class="fas fa-check-circle"></i>
                                Verify Code</button>
                            <button id="cancelButton" class="btn btn-secondary"><i class="fas fa-times"></i>
                                Cancel</button>
                        </div>
                    </div>

                    <div id="output" style="display: none;"></div>

                </div>

            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')

    <section class="estimate-info my-5">
        <div class="container">
            <div class="section-title">
                <h2>What It Helps You Estimate</h2>
                <p>Our estimator breaks down the cost based on the services, platforms, and intensities you select:</p>
            </div>
            <div class="estimate-details">
                <h3>Campaign Goals</h3>
                <ul>
                    <li>Brand Awareness</li>
                    <li>Lead Generation</li>
                    <li>Sales / Conversions</li>
                    <li>App Installs</li>
                    <li>Website Traffic</li>
                    <li>Retargeting</li>
                </ul>

                <h3>Marketing Channels</h3>
                <ul>
                    <li>Google Ads (Search, Display, YouTube)</li>
                    <li>Social Media Ads (Meta, LinkedIn, TikTok, X)</li>
                    <li>SEO (Technical, On-page, Link-building)</li>
                    <li>Email Marketing Campaigns</li>
                    <li>Content Marketing / Blogging</li>
                    <li>Influencer Marketing</li>
                    <li>Local SEO / GMB Optimization</li>
                    <li>WhatsApp / SMS / Chatbot Automation</li>
                </ul>

                <h3>Key Factors Considered</h3>
                <ul>
                    <li>Campaign Duration (1 month to 12+ months)</li>
                    <li>Target Geography (Local, National, International)</li>
                    <li>Daily/Monthly Ad Spend</li>
                    <li>Creative Design Needs (Ads, Videos, Landing Pages)</li>
                    <li>Tools & Subscriptions (SEMrush, HubSpot, etc.)</li>
                    <li>Frequency of Reporting & Analytics</li>
                </ul>
            </div>
            @include('components.ads.default_tools_ads')
            <div class="section-title mt-5">
                <h2>Who Should Use It?</h2>
            </div>
            <ul class="usage-list">
                <li><strong>Business Owners</strong> – planning a campaign for product/service growth</li>
                <li><strong>Startup Founders</strong> – budgeting for go-to-market strategies</li>
                <li><strong>Marketing Managers</strong> – setting expectations with leadership</li>
                <li><strong>Agencies & Freelancers</strong> – generating fast client proposals</li>
                <li><strong>ECommerce Teams</strong> – projecting ad spend vs revenue targets</li>
            </ul>
            <div class="how-it-works">
                <h3>How It Works</h3>
                <ul>
                    <li><strong>Choose Your Marketing Goals:</strong> Define what you're trying to achieve.</li>
                    <li><strong>Select Your Channels and Geography:</strong> Tailor inputs to match your campaign.</li>
                    <li><strong>Input Your Desired Intensity:</strong> Basic, Growth, or Aggressive.</li>
                    <li><strong>Get a Tailored Estimate:</strong> Showing spend, execution cost, and duration.</li>
                    <li><strong>Export and Share the Plan:</strong> Or book a strategy call for expert advice.</li>
                </ul>
                <p><strong>Backed by Real Campaign Data</strong></p>
                <p>This tool draws from over 1,000 digital campaigns across 12+ industries — blending current market rates
                    with performance data. Whether you’re spending $500 or $50,000, the estimator scales with your ambition
                    and gives you data-backed insights.</p>
                <p><strong>Did You Know?</strong> The average ROI for email marketing is $42 for every $1 spent — but only
                    when executed with the right strategy. Tools like this help ensure smarter decisions upfront.</p>
            </div>
        </div>
    </section>

    @include('components.ads.default_tools_ads')
    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Digital Marketing Cost Estimator FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/AiTools/faq.jpg') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Digital Marketing Cost Estimator</h2>
                    <p>Below are some common questions users have about our **Digital Marketing Cost Estimator** tool,
                        focusing on how it aids in **budget planning**. These answers will help you better understand how
                        to use the tool effectively.</p>
                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Does this estimate include both strategy and execution?
                                </a>
                                <p class="accordion-content show">Yes. It factors in planning, content creation, media
                                    buying (ad spend), reporting, and campaign execution across the selected channels.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I get different estimates for short-term vs long-term campaigns?
                                </a>
                                <p class="accordion-content">Absolutely. You can select campaign duration (from 1 to 12+
                                    months) to see how costs scale over time.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How accurate is the estimate compared to working with an agency?
                                </a>
                                <p class="accordion-content">The tool uses real-world pricing data from 1,000+ campaigns
                                    and is closely aligned with industry averages. However, actual costs may vary by vendor,
                                    market, or creative scope.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I compare performance-focused vs branding-focused campaigns?
                                </a>
                                <p class="accordion-content">Yes. The estimator lets you set campaign goals (e.g.,
                                    conversions vs awareness), which alters budget allocations across channels.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Does it consider tools or subscriptions (like SEMrush or email platforms)?
                                </a>
                                <p class="accordion-content">Yes. You can include marketing tech (MarTech) tools, analytics
                                    platforms, and automation software in the estimate, either bundled or separately.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is there a downloadable version of the marketing plan?
                                </a>
                                <p class="accordion-content">Yes. You’ll get a downloadable cost summary that includes your
                                    selected channels, goals, budget allocation, and projected ROI drivers — ideal for
                                    client meetings or internal alignment.</p>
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
    @include('ai-tools::digital-marketing-cost-estimator.schema-js')

    <script>
        //ai using gemini report create

        const API_KEY = `{{ $key }}`;
        console.log(API_KEY);
        const API_URL =
            `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=${API_KEY}`;

        document.getElementById('analyzeButton').addEventListener('click', analyzeIdea);
        document.getElementById('submitEmailButton').addEventListener('click', submitEmail);
        document.getElementById('verifyOtpButton').addEventListener('click', verifyOtp);
        document.getElementById('clearButton').addEventListener('click', clearForm);
        document.getElementById('cancelButton').addEventListener('click', () => {
            document.getElementById('emailForm').style.display = 'none';
        });

        function clearForm() {
            document.getElementById('ideaInput').value = '';
            document.getElementById('output').innerHTML = '';
            document.getElementById('emailForm').style.display = 'none';
            document.getElementById('userEmail').value = '';
            document.getElementById('otpInput').value = '';
            document.getElementById('otpSection').style.display = 'none';
            document.getElementById('verifyOtpButton').style.display = 'none';
            document.getElementById('submitEmailButton').style.display = 'block';
        }

        async function analyzeIdea() {
            const idea = document.getElementById('ideaInput').value.trim();
            const outputDiv = document.getElementById('output');
            const loadingMessage = document.getElementById('loadingMessage');

            if (!idea) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Please enter an idea to analyze!',
                    confirmButtonColor: '#4361ee'
                });
                return;
            }

            outputDiv.innerHTML = '';
            loadingMessage.style.display = 'block';

            const prompt = `
                Analyze the following Digital Marketing idea comprehensively, providing detailed estimates and insights.
                Focus on practical aspects and structure the response clearly under the specified headings.
                The response should be in markdown format that can be directly rendered into HTML for display,
                including appropriate use of headings (h2, h3), lists (ul, ol), paragraphs (p), and tables.

                User Idea: "${idea}"

                ---

                **Expected Output Structure:**
                ## 1.Campaign Goals
                * Brand Awareness
                * Lead Generation
                * Sales / Conversions
                * App Installs
                * Website Traffic
                * Retargeting

                ## 2.Marketing Channels
                * Google Ads (Search, Display, YouTube)
                * Social Media Ads (Meta, LinkedIn, TikTok, X)
                * SEO (Technical, On-page, Link-building)
                * Email Marketing Campaigns
                * Content Marketing / Blogging
                * Influencer Marketing
                * Local SEO / GMB Optimization
                * WhatsApp / SMS / Chatbot Automation

                ## 3.Key Factors Considered
                * Campaign Duration (1 month to 12+ months)
                * Target Geography (Local, National, International)
                * Daily/Monthly Ad Spend
                * Creative Design Needs (Ads, Videos, Landing Pages)
                * Tools & Subscriptions (SEMrush, HubSpot, etc.)
                * Frequency of Reporting & Analytics

            all ans give best ui on html css and js only best  simplate ui in data show unnecessary data not show in ui,
            Key improvements and explanations not show in ui,
            more focus on practical aspects and structure the response clearly under the specified headings,
            more detailed in explanation and analysis,
            `;

            let retries = 1000; // Number of times to retry
            let delay = 1000; // Initial delay in milliseconds (1 second)

            for (let i = 0; i < retries; i++) {

                loadingMessage.style.display = 'block';

                try {
                    const response = await fetch(API_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            contents: [{
                                parts: [{
                                    text: prompt
                                }]
                            }]
                        }),
                    });



                    const data = await response.json();
                    console.log("Response Data:", data);

                    if (response.status === 503) {
                        console.warn(`${i+1}. Model overloaded (503). Retrying in ${delay / 1000} seconds...`);
                        await new Promise(resolve => setTimeout(resolve, delay));
                        delay *= 2; // Exponential backoff
                        continue; // Try the loop again
                    }

                    if (data.candidates?.[0]?.content?.parts?.[0]) {
                        const aiResponse = data.candidates[0].content.parts[0].text;
                        outputDiv.innerHTML = aiResponse;

                        // using the outout in text remove only tag show
                        Array.from(outputDiv.childNodes).forEach(node => {
                            if (node.nodeType === Node.TEXT_NODE) node.remove();
                        });
                        // end using the outout in text remove only tag show

                        document.getElementById('emailForm').style.display = 'block';
                        window.scrollTo({
                            top: document.getElementById('emailForm').offsetTop - 20,
                            behavior: 'smooth'
                        });
                        return; // Exit the function on success
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Analysis Failed',
                            text: 'Could not get a valid response from the AI. Please try again.',
                            confirmButtonColor: '#4361ee'
                        });
                        break; // Exit the loop on other errors
                    }

                } catch (error) {
                    console.error("Error:", error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Connection Error',
                        text: `An error occurred: ${error.message}. Please check your connection and try again.`,
                        confirmButtonColor: '#4361ee'
                    });
                } finally {
                    loadingMessage.style.display = 'none';
                }
            }
        }
        async function submitEmail() {
            const email = document.getElementById('userEmail').value.trim();
            if (!email || !email.includes('@')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Email',
                    text: 'Please enter a valid email address',
                    confirmButtonColor: '#4361ee'
                });
                return;
            }

            const submitBtn = document.getElementById('submitEmailButton');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

            try {
                let outputDivSave = document.getElementById('output');

                const response = await fetch('/free/save-analysis-marketing', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email: email,
                        idea: document.getElementById('ideaInput').value.trim(),
                        analysis: outputDivSave.innerHTML.trim(),
                    })
                });

                if (!response.ok) {
                    const errorData = await response.json().catch(() => null);
                    throw new Error(errorData?.message || 'Server error');
                }

                const data = await response.json();

                if (data.success) {
                    document.getElementById('otpSection').style.display = 'block';
                    document.getElementById('verifyOtpButton').style.display = 'block';
                    document.getElementById('submitEmailButton').style.display = 'none';

                    Swal.fire({
                        icon: 'success',
                        title: 'Verification Sent',
                        text: 'A 6-digit verification code has been sent to your email. Please check your inbox.',
                        confirmButtonColor: '#4361ee'
                    });
                } else {
                    throw new Error(data.message || 'Unknown error');
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Submission Failed',
                    text: 'Error: ' + error.message,
                    confirmButtonColor: '#4361ee'
                });
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Analysis';
            }
        }

        async function verifyOtp() {
            const otp = document.getElementById('otpInput').value.trim();
            if (!otp || otp.length !== 6) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Code',
                    text: 'Please enter a valid 6-digit verification code',
                    confirmButtonColor: '#4361ee'
                });
                return;
            }

            const verifyBtn = document.getElementById('verifyOtpButton');
            verifyBtn.disabled = true;
            verifyBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';

            try {
                const response = await fetch('/free/verify-otp-marketing', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email: document.getElementById('userEmail').value.trim(),
                        otp: otp
                    })
                });

                const data = await response.json();

                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Verification Successful!',
                        html: `Your full analysis has been sent to <strong>${document.getElementById('userEmail').value.trim()}</strong>.<br><br>You can now close this form.`,
                        confirmButtonColor: '#4361ee'
                    }).then(() => {
                        clearForm();
                    });
                } else {
                    throw new Error(data.message || 'Verification failed');
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Verification Failed',
                    text: 'Error: ' + error.message,
                    confirmButtonColor: '#4361ee'
                });
            } finally {
                verifyBtn.disabled = false;
                verifyBtn.innerHTML = '<i class="fas fa-check-circle"></i> Verify Code';
            }
        }

        //end ai using gemini report create
    </script>
@endpush

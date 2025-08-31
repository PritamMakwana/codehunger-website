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
        <h1>Estimate Your Android App Development Cost in Minutes</h1>
        <p>Got an Android app idea but unsure about the budget? Our Android App Cost Estimator delivers instant, accurate,
            and customizable cost projections based on your app’s features, tech stack, and complexity — no email, no sales
            calls, no waiting.
            From MVPs to enterprise-grade apps, get the financial clarity you need to build smarter, faster, and within
            budget.</p>
    </div>
    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free AI Android App Cost Estimator</h1>
                <p><strong>Why Use an Android App Cost Estimator?</strong></p>
                <p>Developing an Android app requires careful planning across multiple factors — design, platform versions,
                    device compatibility, backend requirements, and more. This tool helps you:</p>
                <ul>
                    <li><strong>Forecast Budget Accurately:</strong> No vague ballparks — just realistic figures.</li>
                    <li><strong>Plan Features Strategically:</strong> Prioritize what matters for launch and scale.</li>
                    <li><strong>Save Time & Energy:</strong> Instant answers without project consultations.</li>
                    <li><strong>Pitch Confidently:</strong> Use estimates in decks for investors or internal buy-in.</li>
                </ul>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/AiTools/appAi/banner.svg') }}" alt="Image">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')

    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Android App Cost Estimator</h3>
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
                        <h1 class="tool-title text-danger"><i class="fas fa-lightbulb"></i> Android App Cost Estimator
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
                                    placeholder="Example: 'An Android app that helps users track their fitness goals, integrates with wearable devices, provides personalized workout plans, and includes social sharing features.'"></textarea>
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

    <section class="estimate-info my-5">
        <div class="container">
            <div class="section-title">
                <h2>What You Can Calculate</h2>
                <p>Our Android App Cost Estimator breaks down your project based on:</p>
            </div>
            <div class="estimate-details">
                <h3>App Category</h3>
                <ul>
                    <li>On-Demand Service App</li>
                    <li>Marketplace App</li>
                    <li>Social Networking App</li>
                    <li>E-commerce / mCommerce</li>
                    <li>IoT or Hardware-Integrated App</li>
                    <li>Fintech or Banking App</li>
                    <li>Health & Fitness App</li>
                    <li>Education / eLearning App</li>
                </ul>

                <h3>Core Features</h3>
                <ul>
                    <li>User Login & Profile</li>
                    <li>GPS & Navigation</li>
                    <li>In-app Chat & Notifications</li>
                    <li>Payment Gateway (Razorpay, Stripe, etc.)</li>
                    <li>Admin Panel & Analytics</li>
                    <li>Multi-language Support</li>
                    <li>Push Notifications</li>
                    <li>Offline Mode</li>
                    <li>Third-party API Integrations</li>
                </ul>

                <h3>Design Preferences</h3>
                <ul>
                    <li>Basic Android UI Components</li>
                    <li>Custom Material Design</li>
                    <li>Animated Transitions</li>
                </ul>

                <h3>Technology Choices</h3>
                <ul>
                    <li>Native Android (Kotlin / Java)</li>
                    <li>Cross-platform via Flutter (for potential iOS future)</li>
                    <li>Firebase, AWS, or Custom Backend</li>
                </ul>

                <h3>Development Model</h3>
                <ul>
                    <li>Fixed Scope</li>
                    <li>Agile (Time & Material)</li>
                    <li>Dedicated Android Team</li>
                </ul>

                <h3>Deployment & Support</h3>
                <ul>
                    <li>Google Play Store Launch</li>
                    <li>Post-launch Maintenance</li>
                    <li>User Feedback Integration</li>
                </ul>
            </div>
            @include('components.ads.default_tools_ads')
            <div class="section-title mt-5">
                <h2>Who Is It For?</h2>
            </div>
            <ul class="usage-list">
                <li><strong>Startup Founders</strong> – validating MVP or full product budgets</li>
                <li><strong>Entrepreneurs</strong> – exploring app-based business models</li>
                <li><strong>Investors</strong> – assessing tech viability during due diligence</li>
                <li><strong>Agencies</strong> – quoting Android-only builds</li>
                <li><strong>CTOs & Product Owners</strong> – optimizing sprint cycles and cost mapping</li>
            </ul>
            <div class="how-it-works">
                <h3>How the Estimator Works</h3>
                <ul>
                    <li><strong>Select App Goals:</strong> Define what you're trying to build.</li>
                    <li><strong>Choose Features & Tech:</strong> Tailor inputs to match your roadmap.</li>
                    <li><strong>Get Real-Time Estimate:</strong> See a live cost + timeline projection.</li>
                    <li><strong>Download the Report:</strong> Perfect for investor decks or team planning.</li>
                    <li><strong>Book Expert Advice (Optional):</strong> Move from idea to prototype with confidence.</li>
                </ul>
                <p><strong>Built for Android. Backed by Data.</strong></p>
                <p>Our estimator pulls from over 200+ Android development projects across diverse industries. It blends
                    real-world benchmarks with current dev market trends — ensuring your estimate is data-driven, not just a
                    shot in the dark.</p>
            </div>
        </div>
    </section>
    @include('components.ads.default_tools_ads')
    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Android App Cost Estimator FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/AiTools/faq.jpg') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Android App Cost Estimator</h2>
                    <p>Below are some common questions users have about our **Android App Cost Estimator** tool,
                        focusing on how it aids in **project estimation**. These answers will help you better understand how
                        to use the tool effectively.</p>
                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How detailed is the estimate I receive?
                                </a>
                                <p class="accordion-content show">The estimate includes a breakdown by feature, design
                                    complexity, tech stack, deployment model, and development approach (e.g., agile vs fixed
                                    scope).</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I estimate costs for future scalability or feature updates?
                                </a>
                                <p class="accordion-content">Yes. You can factor in post-launch features, backend
                                    scalability, and optional maintenance to get a long-term cost view.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Does it account for different Android versions and device types?
                                </a>
                                <p class="accordion-content">The tool assumes multi-device compatibility and supports
                                    recent Android versions. If your app targets specific hardware or older versions, you
                                    can flag it during consultation.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How do I choose between native and cross-platform in the estimator?
                                </a>
                                <p class="accordion-content">Select the technology under the “Tech Stack” section. Native
                                    Android (Kotlin/Java) is ideal for performance, while Flutter gives cross-platform
                                    flexibility at a lower cost.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can this estimate be used to compare freelancers vs agencies?
                                </a>
                                <p class="accordion-content">Yes. While the tool offers a generic market average, it helps
                                    you compare development approaches and choose between freelancers, in-house teams, or
                                    agencies.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Will I get a timeline as well as cost?
                                </a>
                                <p class="accordion-content">Yes. The estimator provides a projected development timeline
                                    alongside the cost, helping you map your launch schedule accurately.</p>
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
    @include('ai-tools::android-app-cost-estimator.schema-js')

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
                Analyze the following app idea comprehensively, providing detailed estimates and insights.
                Focus on practical aspects and structure the response clearly under the specified headings.
                The response should be in markdown format that can be directly rendered into HTML for display,
                including appropriate use of headings (h2, h3), lists (ul, ol), paragraphs (p), and tables.

                User Idea: "${idea}"

                ---

                **Expected Output Structure:**
                ## 1.App Category ?
                * On-Demand Service App
                * Marketplace App
                * Social Networking App
                * E-commerce / mCommerce
                * IoT or Hardware-Integrated App
                * Fintech or Banking App
                * Health & Fitness App
                * Education / eLearning App

                ## 2.Core Features
                * User Login & Profile
                * GPS & Navigation
                * In-app Chat & Notifications
                * Payment Gateway (Razorpay, Stripe, etc.)
                * Admin Panel & Analytics
                * Multi-language Support
                * Push Notifications
                * Offline Mode
                * Third-party API Integrations

                ## 3. Design Preferences
                * Basic Android UI Components
                * Custom Material Design
                * Animated Transitions

                ## 4.Technology Choices
                * Native Android (Kotlin / Java)
                * Cross-platform via Flutter (for potential iOS future)
                * Firebase, AWS, or Custom Backend

                ## 5.Development Model
                * Fixed Scope
                * Agile (Time & Material)
                * Dedicated Android Team

                ## 6.Deployment & Support
                * Google Play Store Launch
                * Post-launch Maintenance
                * User Feedback Integration

                ## 7. Product and Service Description
                * A clear and concise description of the product/service.
                * Key features and functionalities.
                * Target audience.

                ## 8. Profitability Analysis
                * Potential revenue streams (e.g., subscription, ads, premium features).
                * Estimated initial investment.
                * Estimated time to profitability.
                * Potential profit margins.

                ## 9. Future Scope and Viability (Work or Not Work)
                * Market trends and demand.
                * Scalability potential.
                * Potential challenges and risks.
                * Overall viability assessment.

                ## 10. Idea Review
                * Strengths and weaknesses of the idea.
                * Unique selling proposition (USP).
                * Suggestions for improvement.

                ## 11. App Development Advice
                * General best practices for development.
                * User experience (UX) and user interface (UI) considerations.
                * Security and data privacy advice.

                ## 12. Advantages and Disadvantages
                * List of main advantages of pursuing this idea.
                * List of main disadvantages/risks.

                ## 14. Estimated Cost & Time for Development
                * Breakdown of estimated development costs (design, frontend, backend, testing, deployment).
                * Estimated development timeline (MVP to full-featured).
                * Average creation price.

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

                const response = await fetch('/free/save-analysis-app', {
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
                const response = await fetch('/free/verify-otp-app', {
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

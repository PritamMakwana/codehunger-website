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
            color: #dc133b;
        }

        .label-align {
            display: flex;
            justify-content: flex-start;
            margin-top: 3%;
        }

        #job-title,
        #company-name,
        #tone,
        #job-description,
        #your-experience,
        {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #dc133b;
        border-radius: 4px;
        font-family: inherit;
        font-size: 1rem;
        transition: border-color 0.2s;
        }

        #job-description,
        #your-experience {
            width: 100%;
            border: 1px solid #eeeeee;
            padding: 1%;
        }

        #job-title:focus,
        #company-name:focus,
        #tone:focus,
        #job-description:focus,
        #your-experience:focus {
            outline: none;
            border-color: #dc133b;
        }

        #job-description:focus,
        #your-experience:focus {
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
            background-color: #eeeeee;
        }

        #generate-btn:disabled {
            background-color: #E0E0E0;
            cursor: not-allowed;
        }

        .output-container {
            min-height: 300px;
            border: 1px solid #DADCE0;
            border-radius: 4px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            white-space: pre-wrap;
            background-color: #F8F9FA;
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
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Effortlessly Create Your Resume Cover Letter with Our Free AI Cover Letter Generator!</h1>
        <p>Need a professional **resume cover letter** in seconds? Our AI-powered cover letter generator crafts
            personalized, effective
            cover letters for job seekers, students, and professionals. Just enter your details and let AI do the rest!</p>
    </div>
    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free AI Cover Letter Generator Tool</h1>
                <p>This **free tool** uses advanced AI algorithms to generate tailored **resume cover letters**. Simply
                    provide your job title,
                    skills, and experience to receive a well-structured, impactful cover letter ready for your application.
                    It can even help you conceptualize a **cover letter LaTeX form** if you're aiming for a highly formatted
                    document.
                </p>

                <h5>Example Usage:</h5>
                <ul>
                    <li>If a user enters their job details:</li>
                    <ul>
                        <li><strong>Input:</strong>
                            <p>Applying for Software Engineer at TechCorp. Skills: Python, teamwork, problem-solving.
                                Experience: 3 years in web development.</p>
                        </li>
                        <li><strong>Generated Cover Letter:</strong>
                            <p>I am excited to apply for the Software Engineer position at TechCorp. With 3 years of web
                                development experience and strong skills in Python, teamwork, and problem-solving, I am
                                confident I can contribute effectively to your team.</p>
                        </li>
                    </ul>
                </ul>

                <p>Our **AI Cover Letter Generator** is the perfect solution for anyone looking to make a strong impression
                    and
                    streamline their job application process, providing you with a high-quality **resume cover letter** in
                    moments.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/AICoverLetterGenerator/banner.png') }}" alt="Image">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')

    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the AI Cover Letter Generator Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/input.png') }}" />
                        </div>
                        <h5>1. Enter Job Details</h5>
                        <p>Fill in all required fields.Select a tone (Professional, Enthusiastic, etc.)</p>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/ai-text-summarizer.png') }}" />
                        </div>
                        <h5>2. Generate Your Letter</h5>
                        <p>Click "Generate Cover Letter".Wait a few seconds while AI crafts your personalized letter.View
                            the result in the output box</p>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/summary.png') }}" />
                        </div>
                        <h5>3. Copy & Use</h5>
                        <p>Review the generated cover letter.Click "Copy to Clipboard" to save it.</p>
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
                        <h1 class="tool-title">AI Cover Letter Generator</h1>
                        <p class="tool-subtitle">Generate personalized, professional **resume cover letters** instantly with
                            this **free AI tool**</p>
                    </div>

                    <div class="row">
                        <div class="input-section">
                            <h2 class="section-title"><i class="fas fa-edit"></i> Job Details</h2>

                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <label class="label-align" for="job-title">Job Title <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" type="text" id="job-title"
                                        placeholder="e.g. Senior Software Engineer" required>
                                </div>

                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label class="label-align" for="company-name">Company Name <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" id="company-name"
                                            placeholder="e.g. Google" required>
                                    </div>
                                </div>

                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label class="label-align" for="job-description">Job Description <span
                                                class="text-danger">*</span></label>
                                        <textarea rows="4" id="job-description" placeholder="Paste the job description here..." required></textarea>
                                    </div>
                                </div>

                                <div class="col-lg-12 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label class="label-align" for="your-experience">Your Relevant Experience <span
                                                class="text-danger">*</span></label>
                                        <textarea rows="4" id="your-experience" placeholder="Describe your skills and experience relevant to this job..."
                                            required></textarea>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <label class="label-align" for="tone">Tone</label>
                                        <select id="tone" class="form-control">
                                            <option value="professional">Professional</option>
                                            <option value="enthusiastic">Enthusiastic</option>
                                            <option value="friendly">Friendly</option>
                                            <option value="formal">Formal</option>
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="d-flex justify-content-start mt-2">
                                <button id="generate-btn">
                                    <span id="btn-text">Generate Cover Letter</span>
                                    <span id="btn-loader" class="loading" style="display: none;"></span>
                                </button>
                            </div>
                        </div>

                        <div class="output-section">
                            <h2 class="section-title"><i class="fas fa-file-alt"></i> Generated Cover Letter</h2>

                            <div class="output-container" id="output-text"></div>

                            <div class="output-actions">
                                <button id="copy-btn" class="copy-btn btn " disabled>
                                    <i class="fas fa-copy"></i> Copy to Clipboard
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
                <span class="sub-title">AI Cover Letter Generator FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/AICoverLetterGenerator/faq.webp') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Our AI Cover Letter Generator Tool</h2>
                    <p>Below are some common questions users have about our **AI Cover Letter Generator free tool**. These
                        answers
                        will help you better understand how to use the tool effectively and create your perfect **resume
                        cover letter**.</p>
                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What is an AI Cover Letter Generator?
                                </a>
                                <p class="accordion-content show">An AI Cover Letter Generator is a **free tool** that uses
                                    artificial intelligence to create personalized and professional **resume cover letters**
                                    based on
                                    your job title, skills, and experience.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How does this free AI Cover Letter Generator work?
                                </a>
                                <p class="accordion-content">Our **free AI Cover Letter Generator** analyzes the
                                    information you
                                    provide—such as job title, skills, and experience—and generates a tailored **resume
                                    cover letter**
                                    using advanced language models.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the AI Cover Letter Generator free to use?
                                </a>
                                <p class="accordion-content">Yes, our **AI Cover Letter Generator** is completely **free to
                                    use**.
                                    You can generate as many **resume cover letters** as you need without any cost.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I customize the generated resume cover letter?
                                </a>
                                <p class="accordion-content">Absolutely! You can edit and refine the generated **resume
                                    cover letter**
                                    to better match your personal style or the specific job requirements. This allows for
                                    more personalized applications, even for a **cover letter LaTeX form** output.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the generated cover letter suitable for all jobs?
                                </a>
                                <p class="accordion-content">The **AI Cover Letter Generator** is designed to create
                                    **resume cover letters** for a wide range of jobs and industries. However, you should
                                    review and adjust
                                    the content to ensure it fits your specific application and job posting, especially if
                                    you're aiming for a specialized format like a **cover letter LaTeX form**.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can this tool help with a cover letter LaTeX form?
                                </a>
                                <p class="accordion-content">While the tool generates the content, you can easily copy the
                                    text and format it into a **cover letter LaTeX form** using a LaTeX editor. The
                                    generated content is designed to be highly adaptable.</p>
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
    @include('ai-tools::ai-cover-letter-generator.schema-js')
    <script>
        document.getElementById('output-text').textContent = "Your AI-generated cover letter will appear here...";

        // Replace with your actual API key (in production, use environment variables or backend)
        const API_KEY = `{{ $key }}`;
        const API_URL =
            `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=${API_KEY}`;

        // DOM Elements
        const generateBtn = document.getElementById('generate-btn');
        const copyBtn = document.getElementById('copy-btn');
        const outputText = document.getElementById('output-text');
        const successMessage = document.getElementById('success-message');

        // Form inputs
        const jobTitle = document.getElementById('job-title');
        const companyName = document.getElementById('company-name');
        const jobDescription = document.getElementById('job-description');
        const yourExperience = document.getElementById('your-experience');
        const tone = document.getElementById('tone');

        // Generate cover letter
        generateBtn.addEventListener('click', async () => {
            // Validate inputs
            if (!jobTitle.value || !companyName.value || !jobDescription.value || !yourExperience.value) {

                Swal.fire({
                    title: 'Missing Fields',
                    text: 'Please fill in all required fields.',
                    icon: 'warning',
                    confirmButtonText: 'Okay'
                });

                return;
            }

            // Show loading state
            generateBtn.disabled = true;
            document.getElementById('btn-text').style.display = 'none';
            document.getElementById('btn-loader').style.display = 'block';
            outputText.textContent = 'Generating your cover letter...';

            try {
                const prompt = createPrompt();
                const coverLetter = await generateCoverLetter(prompt);

                outputText.textContent = coverLetter;
                copyBtn.disabled = false;
            } catch (error) {
                console.error('Error generating cover letter:', error);
                outputText.textContent = 'Error generating cover letter. Please try again.';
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

        // Create the prompt for Gemini AI
        function createPrompt() {
            return `
    Create a professional cover letter for the position of ${jobTitle.value} at ${companyName.value}.
    The tone should be ${tone.value}.

    Job Description:
    ${jobDescription.value}

    Applicant's Relevant Experience:
    ${yourExperience.value}

    Guidelines:
    - Address the hiring manager (use "Dear Hiring Manager" if name is unknown)
    - First paragraph should express interest in the position and company
    - Second paragraph should highlight relevant skills and experience
    - Third paragraph should explain why you're a good fit for the company
    - Close professionally with "Sincerely" or "Best regards"
    - Keep it concise (3-4 paragraphs)
    - Use professional language but avoid clichés
    `;
        }

        // Call Gemini AI API
        async function generateCoverLetter(prompt) {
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

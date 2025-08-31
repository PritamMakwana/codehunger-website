@extends('layouts.app')
@inject('adService', 'App\Services\AdService')
@section('content')
    @include('layouts.title')
    @push('styles')
        <style>
            .services-area {
                padding-bottom: 70px;
                position: relative;
                z-index: 1;
            }

            .bg-F4F7FC {
                /* background-color: #F4F7FC; */
                background-color: #fffafa;
            }

            .single-services-box .icon {
                width: 75px;
                height: 75px;
                text-align: center;
                line-height: 75px;
                background-color: rgba(250, 112, 112, 0.1);
                border-radius: 50%;
                color: #fa7070;
                transition: 0.5s;
                font-size: 35px;
                margin-bottom: 25px;
            }

            .ptb-100 {
                padding-top: 100px;
                padding-bottom: 100px;
            }

            .section-title {
                text-align: center;
                max-width: 70%;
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

            .section-title h2 {
                max-width: 560px;
                text-transform: capitalize;
                font-size: 40px;
                margin-left: auto;
                margin-right: auto;
                margin-bottom: 0;
            }

            .single-services-box {
                margin-bottom: 30px;
                background-color: #ffffff;
                padding: 40px 30px;
                position: relative;
                transition: 0.5s;
                z-index: 1;
            }

            .single-services-box .icon {
                width: 75px;
                height: 75px;
                text-align: center;
                line-height: 75px;
                background-color: rgba(250, 112, 112, 0.1);
                border-radius: 50%;
                color: #fa7070;
                transition: 0.5s;
                font-size: 35px;
                margin-bottom: 25px;
            }

            .single-services-box h3 {
                transition: 0.4s;
                margin-bottom: 0;
                font-size: 24px;
            }

            .single-services-box h3 a {
                display: inline-block;
            }

            .single-services-box .read-more-btn {
                color: #0000ff;
                display: inline-block;
                position: absolute;
                bottom: 0;
                left: 30px;
                opacity: 0;
                visibility: hidden;
                transition: 0.6s;
                font-size: 16px;
                font-weight: 400;
            }

            .single-services-box .read-more-btn i {
                font-size: 14px;
            }

            .single-services-box p {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                text-overflow: ellipsis;
            }
        </style>
    @endpush
    <!-- Start Tools Area -->

    <section class="services-area ptb-100 bg-F4F7FC">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">online free tools</span>
                <h1>Essential Free Tools and Services Every Business Needs for Growth, Productivity, and Success in
                    {{ date('Y') }}</h1>
                <p> Discover a curated list of essential free tools and services that can drive your business forward in
                    2024. From productivity apps to marketing platforms, these resources are designed to enhance growth,
                    streamline operations, and maximize efficiency all without straining your budget. Equip your business
                    for success with the best free solutions available.</p>
            </div>

            <div class="row">

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3" src="{{ asset('assets/image/freetool/AiTools/websiteAi/icon.png') }}"
                                alt="Website Design Cost Calculator" />
                        </div>
                        <h3><a href="{{ route('freetool.website-design-cost-calculator') }}">Website Design Cost
                                Calculator</a>
                        </h3>
                        <p>Calculate the cost of designing a website with our free Website Design Cost Calculator. Input
                            your design preferences, features, and requirements to get an instant estimate tailored to your
                            project needs.</p>
                        <a href="{{ route('freetool.website-design-cost-calculator') }}" class="read-more-btn">See now
                            →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3" src="{{ asset('assets/image/freetool/AiTools/appAi/icon.webp') }}"
                                alt="Android App Cost Estimator" />
                        </div>
                        <h3><a href="{{ route('freetool.android-app-cost-estimator') }}">Android App Cost
                                Estimator</a>
                        </h3>
                        <p>Estimate the cost of developing an Android app with our free Android App Cost Estimator. Input
                            your app features, design preferences, and platform requirements to get an instant estimate
                            tailored to your project needs.</p>
                        <a href="{{ route('freetool.android-app-cost-estimator') }}" class="read-more-btn">See now
                            →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3"
                                src="{{ asset('assets/image/freetool/AiTools/digitalMarketingAi/icon.png') }}"
                                alt="Digital Marketing Cost Estimator" />
                        </div>
                        <h3><a href="{{ route('freetool.digital-marketing-cost-estimator') }}">Digital Marketing Cost
                                Estimator</a>
                        </h3>
                        <p>Estimate the cost of digital marketing campaigns with our free Digital Marketing Cost Estimator.
                            Input your campaign goals, target audience, and budget preferences to get an instant estimate
                            tailored to your marketing needs.</p>
                        <a href="{{ route('freetool.digital-marketing-cost-estimator') }}" class="read-more-btn">See now
                            →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2" src="{{ asset('assets/image/freetool/ai-text-summarizer.png') }}"
                                alt="AI Text Summarizer" />
                        </div>
                        <h3><a href="{{ route('freetool.ai-text-summarizer') }}">Best AI Text Summarizer Tool</a></h3>
                        <p>Transform long text into short, digestible summaries with our AI-powered tool. The best solution
                            for quick and accurate summarization of articles, reports, and more.</p>
                        <a href="{{ route('freetool.ai-text-summarizer') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2"
                                src="{{ asset('assets/image/freetool/AI-Blog-Title-Generator/AI-Blog-Title-Generator-icon.png') }}"
                                alt="AI Blog Title Generator" />
                        </div>
                        <h3><a href="{{ route('freetool.ai-blog-title-generator') }}">AI Blog Title & Meta Title
                                Generator</a></h3>
                        <p>Generate compelling meta titles, short titles, and blog headlines instantly with our free
                            AI-powered tool. Perfect for SEO professionals, bloggers, and marketers looking to increase
                            engagement.</p>
                        <a href="{{ route('freetool.ai-blog-title-generator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2"
                                src="{{ asset('assets/image/freetool/AICodeExplainer/ai-code-explainer.png') }}"
                                alt="AI Code Explainer" />
                        </div>
                        <h3><a href="{{ route('freetool.ai-code-explainer') }}">AI Code Explainer</a></h3>
                        <p>Effortlessly understand Python code with our AI-powered Python Explainer tool. Paste your code
                            and get clear,
                            concise explanations to help you learn, debug, or document your Python scripts more effectively.
                        </p>
                        <a href="{{ route('freetool.ai-code-explainer') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2" src="{{ asset('assets/image/freetool/AICoverLetterGenerator/icon.png') }}"
                                alt="AI Cover Letter Generator" />
                        </div>
                        <h3><a href="{{ route('freetool.ai-cover-letter-generator') }}">AI Cover Letter Generator</a></h3>
                        <p>Craft a compelling **resume cover letter** instantly with our AI-powered Generator. Simply input
                            your details and job description to get a tailored cover letter in seconds.</p>
                        <a href="{{ route('freetool.ai-cover-letter-generator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2" src="{{ asset('assets/image/freetool/AITweetGenerator/icon.png') }}"
                                alt="ai tweet generator" />
                        </div>
                        <h3><a href="{{ route('freetool.ai-tweet-generator') }}">AI Tweet Generator</a></h3>
                        <p>Effortlessly generate engaging and creative tweets with our AI-powered Tweet Generator. Enter
                            your topic or keywords and get instant tweet suggestions to boost your social media presence,
                            streamlining your **post generation** process.
                        </p>
                        <a href="{{ route('freetool.ai-tweet-generator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2" src="{{ asset('assets/image/freetool/Robots.txt-Generator-icon.png') }}" />
                        </div>
                        <h3><a href="{{ route('robots-generator') }}">Robots.txt Generator</a></h3>
                        <p>This tool generates a robots.txt file for your website. The robots.txt file is
                            used to manage and restrict the behavior of search engine crawlers and robots accessing your
                            site.</p>
                        <a href="{{ route('robots-generator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3" src="{{ asset('assets/image/freetool/qr-code-icon.png') }}" />
                        </div>
                        <h3><a href="{{ route('qrcode-generator') }}">QR Code Generator</a></h3>
                        <p>Our free QR Code Generator is an easy-to-use tool designed to generate custom QR codes instantly
                            for various types of data. Create scannable codes that work on any mobile device to access
                            encoded information quickly.</p>
                        <a href="{{ route('qrcode-generator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2" src="{{ asset('assets/image/freetool/upi-icon.png') }}" />
                        </div>
                        <h3><a href="{{ route('upi-generator') }}">UPI Link Generator</a></h3>
                        <p>
                            Instantly <strong>generate UPI payment links</strong> with our free tool. Simply enter your UPI
                            ID, amount, and optional note to <strong>create a shareable payment link</strong>.
                            Perfect for businesses, freelancers, and peer-to-peer transactions—no coding required!
                        </p>
                        <a href="{{ route('upi-generator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3" src="{{ asset('assets/image/freetool/gst-calculator-icon.png') }}" />
                        </div>
                        <h3><a href="{{ route('gst-calculator') }}">GST Calculator</a></h3>
                        <p>The Free GST Calculator Tool is a user-friendly online solution designed to help businesses,
                            freelancers,
                            and
                            individuals accurately calculate the Goods and Services Tax (GST) on various transactions. This
                            tool
                            simplifies the process of determining the GST component and the total amount, making it an
                            essential
                            resource for those involved in sales, invoicing, or financial planning.</p>
                        <a href="{{ route('gst-calculator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2" src="{{ asset('assets/image/freetool/barcode-scan-icon.png') }}" />
                        </div>
                        <h3><a href="{{ route('barcode-generator') }}">Barcode Generator</a></h3>
                        <p>Create professional UPC barcodes with automatic check digit calculation. Generate
                            industry-standard barcodes for retail, logistics, and inventory management in seconds.</p>
                        <a href="{{ route('barcode-generator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3"
                                src="{{ asset('assets/image/freetool/youtube-video-download-icon.png') }}" />
                        </div>
                        <h3><a href="{{ route('get-youtube-video-seo') }}">YouTube SEO Optimizer</a></h3>
                        <p>Boost your video rankings with our complete SEO toolkit - analyze, optimize and track performance
                            with professional SEO tools.</p>
                        <a href="{{ route('get-youtube-video-seo') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3" src="{{ asset('assets/image/freetool/paypal-icon.png') }}" />
                        </div>
                        <h3><a href="{{ route('paypal-page') }}">PayPal Fee Calculator for Sellers & Businesses</a></h3>
                        <p>Our Free PayPal Fee Calculator is the most accurate online tool for calculating PayPal
                            transaction fees. Whether you're selling goods/services internationally, receiving payments, or
                            sending money, instantly calculate PayPal's seller fees, international transaction fees, and
                            goods & services fees to know exactly what you'll receive.</p>
                        <a href="{{ route('paypal-page') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3" src="{{ asset('assets/image/freetool/upwork-cal-icon.png') }}" />
                        </div>
                        <h3><a href="{{ route('upwork-page') }}">Upwork Fee Calculator: Calculate Client Fees</a></h3>
                        <p>Our free Upwork fee calculator helps both freelancers and clients accurately estimate transaction
                            costs. Calculate Upwork's service fees for fixed-price and hourly contracts, including client
                            payment processing fees and freelancer earnings. Make informed financial decisions for your
                            Upwork projects.</p>
                        <a href="{{ route('upwork-page') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3" src="{{ asset('assets/image/freetool/stripe-cal-icon.png') }}" />
                        </div>
                        <h3><a href="{{ route('stripe-page') }}">Stripe Fee Calculator for Sellers & Businesses</a></h3>
                        <p>Our free Stripe fee calculator helps merchants and businesses accurately estimate transaction
                            costs for card payments, international transactions, and goods & services sales. Calculate
                            Stripe's processing fees, seller costs, and cross-border charges in seconds.</p>
                        <a href="{{ route('stripe-page') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3" src="{{ asset('assets/image/freetool/invoice-gen-icon.png') }}" />
                        </div>
                        <h3><a href="{{ route('invoice-generator-page') }}">Commercial Invoice Generator: Create &
                                Download
                                Bills Instantly</a></h3>
                        <p>Generate professional invoices in seconds with our free commercial invoice generator. Perfect for
                            businesses, freelancers, and mobile professionals who need to create bills on-the-go. Customize
                            templates, add payment details, and download mobile-friendly invoices in multiple formats.</p>
                        <a href="{{ route('invoice-generator-page') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3" src="{{ asset('assets/image/freetool/php-compiler-icon.png') }}" />
                        </div>
                        <h3><a href="{{ route('php-online-compiler-page') }}">PHP Online Compiler</a></h3>
                        <p>An online PHP compiler or interpreter allows you to run and test PHP code in your web browser
                            without needing to set up a local server environment. These tools are especially useful for
                            quick testing or learning PHP.</p>
                        <a href="{{ route('php-online-compiler-page') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-1"
                                src="{{ asset('assets/image/freetool/css-compiler/free-css-icon.png') }}" />
                        </div>
                        <h3><a href="{{ route('free.css.online.compiler.page') }}">CSS Online Compiler</a></h3>
                        <p>An online CSS compiler allows you to write, test, and preview CSS code directly in your web
                            browser without needing to set up a local development environment. These tools are particularly
                            helpful for quick styling experiments or learning CSS.</p>
                        <a href="{{ route('free.css.online.compiler.page') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2"
                                src="{{ asset('assets/image/freetool/javascript-compiler/icon-javascript.png') }}" />
                        </div>
                        <h3><a href="{{ route('free.javascript.online.compiler.page') }}">Online JavaScript Compiler</a>
                        </h3>
                        <p>An online JavaScript compiler allows you to write, test, and run JavaScript code directly in your
                            web browser without needing to set up a local development environment. These tools are
                            particularly helpful for quick coding experiments or learning JavaScript.</p>
                        <a href="{{ route('free.javascript.online.compiler.page') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2" src="{{ asset('assets/image/freetool/income-tax-india.png') }}" />
                        </div>
                        <h3><a href="{{ route('freetool.incometax-calculator') }}">Online Income Tax calculator</a>
                        </h3>
                        <p>An online JavaScript compiler allows you to write, test, and run JavaScript code directly in your
                            web browser without needing to set up a local development environment. These tools are
                            particularly helpful for quick coding experiments or learning JavaScript.</p>
                        <a href="{{ route('freetool.incometax-calculator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>


                {{-- Bulk tools starts here --}}
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2" src="{{ asset('assets/image/freetool/bmi-calculator.png') }}"
                                alt="BMI Calculator" />
                        </div>
                        <h3><a href="{{ route('freetool.bmi-calculator') }}">Online BMI Calculator</a></h3>
                        <p>Effortlessly calculate your BMI with our free online BMI calculator. Enter your height and weight
                            to determine your BMI and understand your health status. Ideal for individuals looking to manage
                            their health and fitness.</p>
                        <a href="{{ route('freetool.bmi-calculator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2" src="{{ asset('assets/image/freetool/password-strength-check.png') }}"
                                alt="Password Strength Check" />
                        </div>
                        <h3><a href="{{ route('freetool.password-strength-check') }}">Online Password Strength Check</a>
                        </h3>
                        <p>Ensure your passwords are strong and secure with our free online Password Strength Check tool.
                            Enter your password to get instant feedback and suggestions for improvement.</p>
                        <a href="{{ route('freetool.password-strength-check') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2" src="{{ asset('assets/image/freetool/timezone-converter.png') }}"
                                alt="Timezone Converter" />
                        </div>
                        <h3><a href="{{ route('freetool.timezone-converter') }}">Online Timezone Converter</a></h3>
                        <p>Convert time between different time zones with our free online Timezone Converter tool. Enter the
                            time and select the source and target time zones to get the converted time instantly.</p>
                        <a href="{{ route('freetool.timezone-converter') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2"
                                src="{{ asset('assets/image/freetool/ImageTools/ImagetoBase64ConverterTool/icon.png') }}"
                                alt="image to base64 converter" />
                        </div>
                        <h3><a href="{{ route('freetool.image-to-base64-converter') }}">Image to Base64 Converter Tool</a>
                        </h3>
                        <p>Quickly convert images to Base64 with our free online tool. Just upload your image and get the
                            Base64 string instantly for use in web development or data embedding.</p>

                        <a href="{{ route('freetool.image-to-base64-converter') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2"
                                src="{{ asset('assets/image/freetool/ImageTools/PNGtoJPGConverterTool/icon.png') }}"
                                alt="png to jpg converter" />
                        </div>
                        <h3><a href="{{ route('freetool.png-to-jpg-converter') }}">PNG to JPG Converter Tool</a>
                        </h3>
                        <p>Easily convert your PNG images to JPG format online for free. Preserve image quality while
                            reducing file size for better compatibility and sharing.</p>
                        <a href="{{ route('freetool.png-to-jpg-converter') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2"
                                src="{{ asset('assets/image/freetool/ImageTools/ImageResizerTool/icon.png') }}"
                                alt="image resizer" />
                        </div>
                        <h3><a href="{{ route('freetool.image-resizer') }}">Image Resizer Tool</a>
                        </h3>
                        <p>Resize your images online for free! Easily adjust the width and height of your photos to meet
                            specific requirements for social media, websites, or printing.</p>
                        <a href="{{ route('freetool.image-resizer') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2"
                                src="{{ asset('assets/image/freetool/ImageTools/webp-converter/icon.png') }}"
                                alt="WebP Converter Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.webp-converter') }}">WebP Converter</a>
                        </h3>
                        <p>Convert your images to WebP format online for free! Optimize your website's loading speed and
                            improve image quality.</p>
                        <a href="{{ route('freetool.webp-converter') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2"
                                src="{{ asset('assets/image/freetool/ImageTools/image-compressor/icon.png') }}"
                                alt="Image Compressor Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.image-compressor') }}">Image Compressor</a>
                        </h3>
                        <p>Convert your images to WebP format online for free! Optimize your website's loading speed and
                            improve image quality.</p>
                        <a href="{{ route('freetool.image-compressor') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2" src="{{ asset('assets/image/freetool/PDFTools/MergePdfs/icon.png') }}"
                                alt="Merge PDFs Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.merge-pdfs') }}">Merge PDFs</a>
                        </h3>
                        <p>Combine multiple PDF files into one document online for free! Fast, secure, and high-quality
                            merging.</p>
                        <a href="{{ route('freetool.merge-pdfs') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-4" src="{{ asset('assets/image/freetool/PDFTools/Rotate-PDF/icon.png') }}"
                                alt="Rotate PDF" />
                        </div>
                        <h3><a href="{{ route('freetool.rotate-pdf') }}">Rotate PDF</a>
                        </h3>
                        <p>Fix PDF page orientation quickly and easily. Rotate entire documents or specific pages online for
                            free!</p>
                        <a href="{{ route('freetool.rotate-pdf') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2"
                                src="{{ asset('assets/image/freetool/WritingTools/grammar-checker/icon.webp') }}"
                                alt="Grammar Checker" />
                        </div>
                        <h3><a href="{{ route('freetool.grammar-checker') }}">Grammar Checker</a>
                        </h3>
                        <p>Our Grammar Checker Tool is essential for anyone who needs to quickly and easily proofread their
                            writing
                            for flawless communication.</p>
                        <a href="{{ route('freetool.grammar-checker') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3"
                                src="{{ asset('assets/image/freetool/WritingTools/ParaphrasingTool/icon.png') }}"
                                alt="Paraphrasing Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.paraphrasing-tool') }}">Paraphrasing Tool</a>
                        </h3>
                        <p>Our Paraphrasing Tool is essential for students, writers, and professionals who need to rephrase
                            content
                            while maintaining its original meaning and improving quality.</p>
                        <a href="{{ route('freetool.paraphrasing-tool') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3"
                                src="{{ asset('assets/image/freetool/WritingTools/WordCounter/icon.png') }}"
                                alt="Word Counter" />
                        </div>
                        <h3><a href="{{ route('freetool.word-counter') }}">Word Counter</a>
                        </h3>
                        <p>Our Word Counter Tool is an indispensable resource for students, writers, editors, and anyone
                            needing to
                            quickly analyze their written content.</p>
                        <a href="{{ route('freetool.word-counter') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3"
                                src="{{ asset('assets/image/freetool/WritingTools/ReadabilityChecker/icon.png') }}"
                                alt="Readability Checker" />
                        </div>
                        <h3><a href="{{ route('freetool.readability-checker') }}">Readability Checker</a>
                        </h3>
                        <p>Our Readability Checker is an essential tool for content creators, educators, business
                            communicators, and
                            anyone who wants to ensure their writing is appropriate for their target audience.</p>
                        <a href="{{ route('freetool.readability-checker') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3"
                                src="{{ asset('assets/image/freetool/WritingTools/plagiarism-checker/icon.png') }}"
                                alt="Plagiarism Checker" />
                        </div>
                        <h3><a href="{{ route('freetool.plagiarism-checker') }}">Plagiarism Checker</a>
                        </h3>
                        <p>This tool allows you to paste any text and instantly scan it for duplicate content across the web
                            and
                            other sources.</p>
                        <a href="{{ route('freetool.plagiarism-checker') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3" src="{{ asset('assets/image/freetool/documents/Invoice.png') }}"
                                alt="free online invoice generator" />
                        </div>
                        <h3><a href="{{ url('/free-online-invoice-generator') }}">Online Invoice Generator</a>
                        </h3>
                        <p>Create professional invoices online for free! Our Online Invoice Generator lets you customize,
                            preview, and download invoices instantly—no registration required. Perfect for freelancers,
                            small businesses, and anyone needing fast, accurate billing.</p>
                        <a href="{{ url('/free-online-invoice-generator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3" src="{{ asset('assets/image/freetool/documents/Purchase.png') }}"
                                alt="free online purchase order generator" />
                        </div>
                        <h3><a href="{{ url('/free-online-purchase-order-generator') }}">Online Purchase Order
                                Generator</a>
                        </h3>
                        <p>Create professional purchase orders online for free! Our Online Purchase Order Generator lets you
                            customize, preview, and download purchase orders instantly—no registration required. Perfect for
                            businesses, suppliers, and anyone needing fast, accurate order documentation.</p>
                        <a href="{{ url('/free-online-purchase-order-generator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3" src="{{ asset('assets/image/freetool/documents/Quote.png') }}"
                                alt="free online quote generator" />
                        </div>
                        <h3><a href="{{ url('/free-online-quote-generator') }}">Online Quote Generator</a>
                        </h3>
                        <p>Create professional sales quotes online for free! Our Online Quote Generator lets you customize,
                            preview, and download quotes instantly—no registration required. Perfect for freelancers,
                            agencies, and businesses needing fast, accurate quoting for clients.</p>
                        <a href="{{ url('/free-online-quote-generator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2" src="{{ asset('assets/image/freetool/ColorTools/icon.png') }}"
                                alt="Color Picker Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.color-picker') }}">Color Picker Tool</a>
                        </h3>
                        <p>Our powerful tool helps you identify colors, convert between HEX, RGB, and HSL formats, and
                            create
                            harmonious color palettes. Perfect for designers, developers, and digital artists.</p>
                        <a href="{{ route('freetool.color-picker') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3"
                                src="{{ asset('assets/image/freetool/ColorTools/gradient-generator/icon.png') }}"
                                alt="Gradient Generator Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.gradient-generator') }}">Gradient Generator Tool</a>
                        </h3>
                        <p>Our Gradient Generator is an essential tool for web designers, UI/UX designers, front-end
                            developers, and
                            digital artists.</p>
                        <a href="{{ route('freetool.gradient-generator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3"
                                src="{{ asset('assets/image/freetool/ColorTools/color-palette-generator/icon.png') }}"
                                alt="Color Palette Generator Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.color-palette-generator') }}">Color Palette Generator Tool</a>
                        </h3>
                        <p>Generate beautiful color palettes with our free online tool. Perfect for designers, artists, and
                            developers. Create harmonious color schemes for websites, branding, and graphic design.</p>
                        <a href="{{ route('freetool.color-palette-generator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2"
                                src="{{ asset('assets/image/freetool/ColorTools/contrast-checker/icon.png') }}"
                                alt="Contrast Checker Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.contrast-checker') }}">Contrast Checker Tool</a>
                        </h3>
                        <p>Test color combinations for WCAG 2.1 compliance with our free contrast checker. Ensure your
                            designs meet accessibility standards for text readability and ADA compliance.</p>
                        <a href="{{ route('freetool.contrast-checker') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2"
                                src="{{ asset('assets/image/freetool/ColorTools/hex-to-rgb-converter/icon.png') }}"
                                alt="Hex to RGB Converter Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.hex-to-rgb-converter') }}">Hex to RGB Converter Tool</a>
                        </h3>
                        <p>This tool is perfect for developers, UI/UX designers, frontend engineers, and digital artists.
                        </p>
                        <a href="{{ route('freetool.hex-to-rgb-converter') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3"
                                src="{{ asset('assets/image/freetool/website-audit/broken-link-checker/icon.png') }}"
                                alt="Broken Link Checker Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.broken-link-checker') }}">Broken Link Checker Tool</a>
                        </h3>
                        <p>This tool scans your website or specific webpage and lists all broken or unreachable links
                            instantly.
                        </p>
                        <a href="{{ route('freetool.broken-link-checker') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2"
                                src="{{ asset('assets/image/freetool/website-audit/page-speed-tester/icon.png') }}"
                                alt="Page Speed Tester Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.page-speed-tester') }}">Page Speed Tester Tool</a>
                        </h3>
                        <p>Use our free online Page Speed Tester tool to check how fast your website loads. Get detailed
                            insights on performance, loading time, and optimization suggestions.
                        </p>
                        <a href="{{ route('freetool.page-speed-tester') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3"
                                src="{{ asset('assets/image/freetool/website-audit/mobile-friendly-test/icon.png') }}"
                                alt="Mobile Friendly Test Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.mobile-friendly-test') }}">Mobile Friendly Test Tool</a>
                        </h3>
                        <p>Use our free Mobile Friendly Test Tool to instantly check if your website is optimized for
                            smartphones and tablets. Improve usability, SEO, and mobile performance.
                        </p>
                        <a href="{{ route('freetool.mobile-friendly-test') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3"
                                src="{{ asset('assets/image/freetool/website-audit/meta-tag-analyzer/icon.png') }}"
                                alt="Meta Tag Analyzer Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.meta-tag-analyzer-tool') }}">Meta Tag Analyzer Tool</a>
                        </h3>
                        <p>Use our free Meta Tag Analyzer Tool to evaluate your website’s title, description, keywords, and
                            other important meta tags. Improve your on-page SEO easily.
                        </p>
                        <a href="{{ route('freetool.meta-tag-analyzer-tool') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3"
                                src="{{ asset('assets/image/freetool/website-audit/sitemap-validator/icon.png') }}"
                                alt="Sitemap Validator Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.sitemap-validator') }}">Sitemap Validator Tool</a>
                        </h3>
                        <p>This tool scans your sitemap XML file for syntax errors, unreachable links, and SEO compliance
                            issues.
                        </p>
                        <a href="{{ route('freetool.sitemap-validator') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3"
                                src="{{ asset('assets/image/freetool/text-tools/case-converter/icon.png') }}"
                                alt="Case Converter Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.case-converter') }}">Case Converter Tool</a>
                        </h3>
                        <p>Use our free Case Converter Tool to quickly change your text to uppercase, lowercase, sentence
                            case, title case, or capitalized case online.
                        </p>
                        <a href="{{ route('freetool.case-converter') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-3"
                                src="{{ asset('assets/image/freetool/text-tools/remove-duplicate-lines/icon.png') }}"
                                alt="Remove Duplicate Lines Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.remove-duplicate-lines') }}">Remove Duplicate Lines Tool</a>
                        </h3>
                        <p>Use our free Remove Duplicate Lines Tool to clean and deduplicate your text. Eliminate repeated
                            lines instantly with options to sort and trim whitespace.</p>
                        <a href="{{ route('freetool.remove-duplicate-lines') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-services-box">
                        <div class="icon">
                            <img class="p-2"
                                src="{{ asset('assets/image/freetool/text-tools/text-reverser/icon.png') }}"
                                alt="Text Reverser Tool" />
                        </div>
                        <h3><a href="{{ route('freetool.text-reverser') }}">Text Reverser Tool</a>
                        </h3>
                        <p>Use our free Text Reverser Tool to flip your text backwards instantly. Reverse entire text,
                            words, or characters with one click.</p>
                        <a href="{{ route('freetool.text-reverser') }}" class="read-more-btn">See now →</a>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End Tools Area -->

    @include('pages.freetools.carousel')

    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Questions Asked By Most Customer</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ url('assets/image/why-choose-img1.png') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Some Quick Reply To Your Questions</h2>
                    <p>Below we have added some questions which comes inside the mind before starting any website
                        development project, as they are also mostly asked question by client, for the self help we have
                        added the answer to those questions</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What are the best free tools for generating barcodes and QR codes?
                                </a>

                                <p class="accordion-content show">There are several free tools available online for
                                    generating barcodes and QR codes. Popular options include Barcode Generator and QR Code
                                    Generator, both of which allow you to create customized codes easily without any cost.
                                </p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How can I create professional invoices for free?
                                </a>

                                <p class="accordion-content">You can create professional invoices for free using online
                                    tools like Invoice Generator. These platforms provide customizable templates that let
                                    you input your business details and generate invoices quickly without any software
                                    installation.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Are there any free tools to download audio from YouTube?
                                </a>

                                <p class="accordion-content">Yes, there are free tools available that allow you to download
                                    audio from YouTube. These include YouTube Audio Downloader websites and apps, which let
                                    you extract audio files in various formats, including MP3.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How do I calculate Stripe, Upwork, and PayPal fees easily?
                                </a>
                                <p class="accordion-content">You can use free online calculators specifically designed to
                                    compute fees for platforms like Stripe, Upwork, and PayPal. These calculators allow you
                                    to input the transaction amount and instantly see the fees deducted by each platform.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What are the most reliable free tools for freelancers and small businesses?
                                </a>
                                <p class="accordion-content">Freelancers and small businesses can benefit from a variety of
                                    free tools, including PayPal Fee Calculator, Upwork Fee Calculator, Stripe Fee
                                    Calculator, and other utilities like barcode and QR code generators. These tools help
                                    streamline operations without incurring additional costs.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @push('scripts')
        @include('pages.freetools.schema-js')
    @endpush
@endsection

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


        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .main-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        @media (min-width: 1024px) {
            .main-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .column {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .card {
            background-color: #ffffff;
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        /* --- Typography --- */
        .title {
            font-size: 2.25rem;
            font-weight: 700;
            color: #dc133b;
        }

        .subtitle {
            color: #4b5563;
            margin-top: 0.5rem;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .label {
            font-weight: 600;
        }

        /* --- Forms and Inputs --- */
        .form-group-container {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .form-group {
            display: flex;
            align-items: center;
        }

        .form-group label {
            width: 4rem;
            font-weight: 600;
        }

        .form-input {
            flex-grow: 1;
            padding: 0.5rem;
            border: 1px solid #dc133b;
            border-radius: 0.375rem;
        }

        .form-input:focus {
            border-color: #dc133b;
            box-shadow: 0 0 0 2px rgba(220, 19, 59, 0.5);
            outline: none;
        }

        .copy-btn {
            margin-left: 0.5rem;
            padding: 0.5rem;
            border: none;
            background: none;
            cursor: pointer;
            border-radius: 0.375rem;
        }

        .copy-btn:hover {
            background-color: #e5e7eb;
        }

        .copy-btn svg {
            width: 20px;
            height: 20px;
            color: #4b5563;
        }

        input[type="file"] {
            font-size: 0.875rem;
            color: #6b7280;
        }

        input[type="file"]::file-selector-button {
            margin-right: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            border: 0;
            font-size: 0.875rem;
            font-weight: 600;
            background-color: #dc133b;
            color: white;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button:hover {
            opacity: 0.9;
        }

        /* --- Color Picker Specific --- */
        .color-picker-wrapper {
            display: flex;
            gap: 1rem;
        }

        .color-picker-container {
            width: 280px;
            height: 280px;
            position: relative;
            cursor: crosshair;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .color-picker-cursor {
            width: 1rem;
            height: 1rem;
            border-radius: 9999px;
            border: 2px solid white;
            box-shadow: 0 0 0 1.5px #000, inset 0 0 0 1.5px #000;
            position: absolute;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .hue-slider-container {
            position: relative;
            height: 280px;
        }

        .hue-slider-cursor {
            width: 2rem;
            height: 0.5rem;
            border-radius: 9999px;
            border: 2px solid white;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
            position: absolute;
            transform: translateY(-50%);
            left: -0.5rem;
            pointer-events: none;
        }

        .image-picker-canvas-container {
            max-height: 400px;
            overflow: auto;
            margin-top: 1rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .image-picker-canvas {
            cursor: crosshair;
            display: block;
        }

        .image-picker-preview.hidden {
            display: none;
        }

        .image-picker-note {
            font-size: 0.875rem;
            color: #6b7280;
            margin-top: 0.5rem;
            text-align: center;
        }

        /* --- Accessibility Checker --- */
        .accessibility-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .color-box {
            width: 100%;
            height: 3rem;
            margin-top: 0.25rem;
            border-radius: 0.375rem;
            border: 1px solid #d1d5db;
        }

        .contrast-results {
            margin-top: 1rem;
            text-align: center;
        }

        .contrast-ratio {
            font-size: 1.125rem;
        }

        .contrast-ratio span {
            font-weight: 700;
        }

        .wcag-grid {
            margin-top: 0.5rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .wcag-status {
            font-weight: 700;
        }

        .status-pass {
            color: #16a34a;
        }

        .status-fail {
            color: #dc2626;
        }

        /* --- Preview Section --- */
        .color-preview-box {
            width: 100%;
            height: 12rem;
            border-radius: 0.5rem;
            box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.05);
        }

        .example-usage {
            margin-top: 1.5rem;
        }

        .example-usage-title {
            font-weight: 700;
            font-size: 1.125rem;
            margin-bottom: 0.5rem;
        }

        .preview-content {
            padding: 1rem;
            border-radius: 0.5rem;
            border: 1px solid #e5e7eb;
        }

        .preview-heading {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .preview-text {
            margin-top: 0.5rem;
        }

        .preview-button {
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            margin-top: 1rem;
            color: white;
            font-weight: 600;
            border: none;
        }


        /* --- Notification --- */
        .notification {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            padding: 12px 24px;
            border-radius: 8px;
            color: white;
            background-color: #dc133b;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s;
            z-index: 1000;
        }

        .notification.show {
            opacity: 1;
            visibility: visible;
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Color Picker Tool - Select, Convert & Identify Colors Online for Free!</h1>
        <p>Easily pick colors from any source, convert between color formats, and create beautiful color schemes with our
            advanced color picker tool. Essential for web design, graphic design, and digital art!</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free Online Color Picker</h1>
                <p>Our powerful tool helps you identify colors, convert between HEX, RGB, and HSL formats, and create
                    harmonious color palettes. Perfect for designers, developers, and digital artists.</p>

                <h5>Key Features:</h5>
                <ul>
                    <li>Pick colors from any source with eye-dropper tool</li>
                    <li>Convert between HEX, RGB, and HSL color formats</li>
                    <li>Create and save custom color palettes</li>
                    <li>Generate complementary color schemes</li>
                    <li>Adjust color values with intuitive sliders</li>
                    <li>100% free with no installation required</li>
                </ul>

                <h5>Example Usage:</h5>
                <ul>
                    <li><strong>Color Identification:</strong>
                        <p>Upload an image or use the eye-dropper to select any color from your screen</p>
                    </li>
                    <li><strong>Color Conversion:</strong>
                        <p>Convert HEX #ff5733 to RGB (255, 87, 51) and HSL (11°, 100%, 60%)</p>
                    </li>
                    <li><strong>Palette Creation:</strong>
                        <p>Generate a monochromatic color scheme from your base color</p>
                    </li>
                </ul>

                <p>Our Color Picker Tool is an essential resource for web designers, graphic artists, UI/UX designers, and
                    anyone working with digital colors.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/ColorTools/banner.webp') }}"
                    alt="Color Picker Tool Banner" class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Color Picker Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/enter.png') }}" />
                        </div>
                        <h5>1. Select Color </h5>
                        <p>Click/drag on the color palette or hue slider Or upload an image and click to pick colors from
                            it.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/view-3.png') }}" />
                        </div>
                        <h5>2. View Color Codes</h5>
                        <p>Automatically displays in HEX, RGB, HSL, and CMYK formats.All values update in real-time as you
                            select colors.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/summary.png') }}" />
                        </div>
                        <h5>3. Copy & Use</h5>
                        <p>Click copy buttons next to any color format.See instant previews of how your color looks in UI
                            elements.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/check-process.png') }}" />
                        </div>
                        <h5>4. Check Accessibility</h5>
                        <p>View contrast ratio against white background.See WCAG compliance for normal and large text.</p>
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
                        <h1 class="tool-title text-danger">Color Picker Tool</h1>
                        <p class="tool-subtitle">A comprehensive tool for all your color needs.</p>
                    </div>

                    <div class="container">
                        <div class="main-grid">
                            <!-- Left Column: Picker and Controls -->
                            <div class="column">
                                <!-- Interactive Color Palette -->
                                <div class="card">
                                    <h2 class="card-title">Interactive Palette</h2>
                                    <div class="color-picker-wrapper">
                                        <div class="color-picker-container" id="color-picker-container">
                                            <canvas id="color-picker-canvas"></canvas>
                                            <div id="color-picker-cursor" class="color-picker-cursor"></div>
                                        </div>
                                        <div class="hue-slider-container" id="hue-slider-container">
                                            <canvas id="hue-slider-canvas"></canvas>
                                            <div id="hue-slider-cursor" class="hue-slider-cursor"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Color Codes -->
                                <div class="card">
                                    <h2 class="card-title">Color Codes</h2>
                                    <div class="form-group-container">
                                        <!-- HEX -->
                                        <div class="form-group">
                                            <label for="hex-input">HEX</label>
                                            <input type="text" id="hex-input" class="form-input">
                                            <button class="copy-btn" data-target="hex-input" title="Copy HEX">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    fill="currentColor" viewBox="0 0 16 16">
                                                    <path
                                                        d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z" />
                                                    <path
                                                        d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zM-1 7a.5.5 0 0 1 .5-.5h15a.5.5 0 0 1 0 1h-15A.5.5 0 0 1-1 7zM4.5 5a.5.5 0 0 0 0 1h7a.5.5 0 0 0 0-1h-7z" />
                                                </svg>
                                            </button>
                                        </div>
                                        <!-- RGB -->
                                        <div class="form-group">
                                            <label for="rgb-input">RGB</label>
                                            <input type="text" id="rgb-input" class="form-input">
                                            <button class="copy-btn" data-target="rgb-input" title="Copy RGB">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    fill="currentColor" viewBox="0 0 16 16">
                                                    <path
                                                        d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z" />
                                                    <path
                                                        d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zM-1 7a.5.5 0 0 1 .5-.5h15a.5.5 0 0 1 0 1h-15A.5.5 0 0 1-1 7zM4.5 5a.5.5 0 0 0 0 1h7a.5.5 0 0 0 0-1h-7z" />
                                                </svg>
                                            </button>
                                        </div>
                                        <!-- HSL -->
                                        <div class="form-group">
                                            <label for="hsl-input">HSL</label>
                                            <input type="text" id="hsl-input" class="form-input">
                                            <button class="copy-btn" data-target="hsl-input" title="Copy HSL">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    fill="currentColor" viewBox="0 0 16 16">
                                                    <path
                                                        d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z" />
                                                    <path
                                                        d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zM-1 7a.5.5 0 0 1 .5-.5h15a.5.5 0 0 1 0 1h-15A.5.5 0 0 1-1 7zM4.5 5a.5.5 0 0 0 0 1h7a.5.5 0 0 0 0-1h-7z" />
                                                </svg>
                                            </button>
                                        </div>
                                        <!-- CMYK -->
                                        <div class="form-group">
                                            <label for="cmyk-input">CMYK</label>
                                            <input type="text" id="cmyk-input" class="form-input">
                                            <button class="copy-btn" data-target="cmyk-input" title="Copy CMYK">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    fill="currentColor" viewBox="0 0 16 16">
                                                    <path
                                                        d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z" />
                                                    <path
                                                        d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zM-1 7a.5.5 0 0 1 .5-.5h15a.5.5 0 0 1 0 1h-15A.5.5 0 0 1-1 7zM4.5 5a.5.5 0 0 0 0 1h7a.5.5 0 0 0 0-1h-7z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Middle Column: Image Picker & Accessibility -->
                            <div class="column">
                                <!-- Image Color Picker -->
                                <div class="card">
                                    <h2 class="card-title">Image Color Picker</h2>
                                    <input type="file" id="image-loader" accept="image/*">
                                    <div id="image-picker-preview" class="image-picker-preview hidden">
                                        <div class="image-picker-canvas-container">
                                            <canvas id="image-picker-canvas" class="image-picker-canvas"></canvas>
                                        </div>
                                        <p class="image-picker-note">Click on the image to pick a color.</p>
                                    </div>
                                </div>

                                <!-- Accessibility Checker -->
                                <div class="card">
                                    <h2 class="card-title">Accessibility Checker</h2>
                                    <div class="accessibility-grid">
                                        <div>
                                            <label class="label">Foreground</label>
                                            <div class="color-box" id="access-fg"></div>
                                        </div>
                                        <div>
                                            <label class="label">Background</label>
                                            <div class="color-box" id="access-bg" style="background-color: #ffffff;">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="contrast-results">
                                        <p class="contrast-ratio">Contrast Ratio: <span id="contrast-ratio">1.00</span>
                                        </p>
                                        <div class="wcag-grid">
                                            <div>
                                                <p class="label">Normal Text</p>
                                                <p id="wcag-normal" class="wcag-status status-fail">Fail</p>
                                            </div>
                                            <div>
                                                <p class="label">Large Text</p>
                                                <p id="wcag-large" class="wcag-status status-fail">Fail</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Swatches and Previews -->
                            <div class="column">
                                <div class="card">
                                    <h2 class="card-title">Color Preview</h2>
                                    <div class="color-preview-box" id="color-preview"></div>
                                    <div class="example-usage">
                                        <h3 class="example-usage-title">Example Usage</h3>
                                        <div class="preview-content" id="preview-bg">
                                            <h4 class="preview-heading" id="preview-heading">Heading Text</h4>
                                            <p class="preview-text" id="preview-text">This is some sample paragraph text
                                                to
                                                demonstrate the color contrast for readability.</p>
                                            <button class="preview-button" id="preview-button">Button</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="notification" class="notification">Copied to clipboard!</div>

                </div>
            </div>
        </div>
    </div>


    @include('components.ads.default_tools_ads')
    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Color Picker Tool FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/ColorTools/faq.jpg') }}"
                        alt="Color Picker Tool FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Color Picker</h2>
                    <p>Below are some common questions about using our online color picker tool. These answers will help you
                        understand how to use the tool effectively for all your color-related needs.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What color formats does this tool support?
                                </a>
                                <p class="accordion-content show">Our color picker supports HEX, RGB, and HSL color formats
                                    with real-time conversion between them.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I pick colors from my screen?
                                </a>
                                <p class="accordion-content">Yes, our tool includes an eye-dropper feature that lets you
                                    select colors from anywhere on your screen.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I save my favorite colors?
                                </a>
                                <p class="accordion-content">Yes, you can create and save custom color palettes for future
                                    reference and projects.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Does this tool work on mobile devices?
                                </a>
                                <p class="accordion-content">Absolutely! Our color picker is fully responsive and works on
                                    all devices including smartphones and tablets.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I generate color schemes with this tool?
                                </a>
                                <p class="accordion-content">Yes, you can generate complementary, monochromatic, analogous,
                                    and triadic color schemes from any base color.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the Color Picker Tool completely free?
                                </a>
                                <p class="accordion-content">Yes, our online Color Picker Tool is completely free to use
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
    @include('color-tools::color-picker.schema-js')

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            // --- DOM ELEMENT REFERENCES ---
            const colorPickerCanvas = document.getElementById('color-picker-canvas');
            const colorPickerCtx = colorPickerCanvas.getContext('2d', {
                willReadFrequently: true
            });
            const colorPickerContainer = document.getElementById('color-picker-container');
            const colorPickerCursor = document.getElementById('color-picker-cursor');

            const hueSliderCanvas = document.getElementById('hue-slider-canvas');
            const hueSliderCtx = hueSliderCanvas.getContext('2d', {
                willReadFrequently: true
            });
            const hueSliderContainer = document.getElementById('hue-slider-container');
            const hueSliderCursor = document.getElementById('hue-slider-cursor');

            const hexInput = document.getElementById('hex-input');
            const rgbInput = document.getElementById('rgb-input');
            const hslInput = document.getElementById('hsl-input');
            const cmykInput = document.getElementById('cmyk-input');

            const colorPreview = document.getElementById('color-preview');
            const copyButtons = document.querySelectorAll('.copy-btn');
            const notification = document.getElementById('notification');

            const imageLoader = document.getElementById('image-loader');
            const imagePickerPreview = document.getElementById('image-picker-preview');
            const imagePickerCanvas = document.getElementById('image-picker-canvas');
            const imagePickerCtx = imagePickerCanvas.getContext('2d', {
                willReadFrequently: true
            });

            const accessFg = document.getElementById('access-fg');
            const accessBg = document.getElementById('access-bg');
            const contrastRatioEl = document.getElementById('contrast-ratio');
            const wcagNormal = document.getElementById('wcag-normal');
            const wcagLarge = document.getElementById('wcag-large');

            const previewBg = document.getElementById('preview-bg');
            const previewHeading = document.getElementById('preview-heading');
            const previewText = document.getElementById('preview-text');
            const previewButton = document.getElementById('preview-button');


            // --- STATE VARIABLES ---
            let hue = 0;
            let saturation = 1;
            let lightness = 0.5;
            let currentRgb = {
                r: 255,
                g: 0,
                b: 0
            };
            let isDraggingPicker = false;
            let isDraggingHue = false;


            // --- COLOR CONVERSION FUNCTIONS ---

            function rgbToHex(r, g, b) {
                return "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1);
            }

            function hexToRgb(hex) {
                const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
                return result ? {
                    r: parseInt(result[1], 16),
                    g: parseInt(result[2], 16),
                    b: parseInt(result[3], 16)
                } : null;
            }

            function rgbToHsl(r, g, b) {
                r /= 255;
                g /= 255;
                b /= 255;
                const max = Math.max(r, g, b),
                    min = Math.min(r, g, b);
                let h, s, l = (max + min) / 2;
                if (max === min) {
                    h = s = 0;
                } else {
                    const d = max - min;
                    s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
                    switch (max) {
                        case r:
                            h = (g - b) / d + (g < b ? 6 : 0);
                            break;
                        case g:
                            h = (b - r) / d + 2;
                            break;
                        case b:
                            h = (r - g) / d + 4;
                            break;
                    }
                    h /= 6;
                }
                return {
                    h: Math.round(h * 360),
                    s: Math.round(s * 100),
                    l: Math.round(l * 100)
                };
            }

            function hslToRgb(h, s, l) {
                s /= 100;
                l /= 100;
                let c = (1 - Math.abs(2 * l - 1)) * s,
                    x = c * (1 - Math.abs((h / 60) % 2 - 1)),
                    m = l - c / 2,
                    r = 0,
                    g = 0,
                    b = 0;
                if (0 <= h && h < 60) {
                    r = c;
                    g = x;
                    b = 0;
                } else if (60 <= h && h < 120) {
                    r = x;
                    g = c;
                    b = 0;
                } else if (120 <= h && h < 180) {
                    r = 0;
                    g = c;
                    b = x;
                } else if (180 <= h && h < 240) {
                    r = 0;
                    g = x;
                    b = c;
                } else if (240 <= h && h < 300) {
                    r = x;
                    g = 0;
                    b = c;
                } else if (300 <= h && h < 360) {
                    r = c;
                    g = 0;
                    b = x;
                }
                r = Math.round((r + m) * 255);
                g = Math.round((g + m) * 255);
                b = Math.round((b + m) * 255);
                return {
                    r,
                    g,
                    b
                };
            }

            function rgbToCmyk(r, g, b) {
                let c = 1 - (r / 255);
                let m = 1 - (g / 255);
                let y = 1 - (b / 255);
                let k = Math.min(c, m, y);
                if (k === 1) {
                    return {
                        c: 0,
                        m: 0,
                        y: 0,
                        k: 100
                    };
                }
                c = (c - k) / (1 - k);
                m = (m - k) / (1 - k);
                y = (y - k) / (1 - k);
                return {
                    c: Math.round(c * 100),
                    m: Math.round(m * 100),
                    y: Math.round(y * 100),
                    k: Math.round(k * 100)
                };
            }

            // --- CANVAS DRAWING ---

            function drawColorPicker() {
                const width = colorPickerCanvas.width;
                const height = colorPickerCanvas.height;

                colorPickerCtx.clearRect(0, 0, width, height);

                // Base color
                colorPickerCtx.fillStyle = `hsl(${hue}, 100%, 50%)`;
                colorPickerCtx.fillRect(0, 0, width, height);

                // White gradient (for saturation)
                const whiteGrad = colorPickerCtx.createLinearGradient(0, 0, width, 0);
                whiteGrad.addColorStop(0, 'rgba(255,255,255,1)');
                whiteGrad.addColorStop(1, 'rgba(255,255,255,0)');
                colorPickerCtx.fillStyle = whiteGrad;
                colorPickerCtx.fillRect(0, 0, width, height);

                // Black gradient (for lightness)
                const blackGrad = colorPickerCtx.createLinearGradient(0, 0, 0, height);
                blackGrad.addColorStop(0, 'rgba(0,0,0,0)');
                blackGrad.addColorStop(1, 'rgba(0,0,0,1)');
                colorPickerCtx.fillStyle = blackGrad;
                colorPickerCtx.fillRect(0, 0, width, height);
            }

            function drawHueSlider() {
                const width = hueSliderCanvas.width;
                const height = hueSliderCanvas.height;
                const gradient = hueSliderCtx.createLinearGradient(0, 0, 0, height);

                for (let i = 0; i <= 360; i += 30) {
                    gradient.addColorStop(i / 360, `hsl(${i}, 100%, 50%)`);
                }

                hueSliderCtx.fillStyle = gradient;
                hueSliderCtx.fillRect(0, 0, width, height);
            }

            // --- UI UPDATE & INTERACTION ---

            function updateAll(source) {
                const hex = rgbToHex(currentRgb.r, currentRgb.g, currentRgb.b);
                const hsl = rgbToHsl(currentRgb.r, currentRgb.g, currentRgb.b);
                const cmyk = rgbToCmyk(currentRgb.r, currentRgb.g, currentRgb.b);

                // Update inputs only if they are not the source of the change
                if (source !== 'hex') hexInput.value = hex;
                if (source !== 'rgb') rgbInput.value = `${currentRgb.r}, ${currentRgb.g}, ${currentRgb.b}`;
                if (source !== 'hsl') hslInput.value = `${hsl.h}, ${hsl.s}%, ${hsl.l}%`;
                if (source !== 'cmyk') cmykInput.value = `${cmyk.c}%, ${cmyk.m}%, ${cmyk.y}%, ${cmyk.k}%`;

                // Update color previews
                const colorString = `rgb(${currentRgb.r}, ${currentRgb.g}, ${currentRgb.b})`;
                colorPreview.style.backgroundColor = colorString;
                accessFg.style.backgroundColor = colorString;

                // Update preview elements
                previewBg.style.borderColor = colorString;
                previewHeading.style.color = colorString;
                previewButton.style.backgroundColor = colorString;

                // Update picker visuals if the change came from an input field
                if (source === 'input') {
                    hue = hsl.h;
                    saturation = hsl.s / 100;
                    lightness = hsl.l / 100;

                    drawColorPicker();

                    const pickerX = saturation * colorPickerCanvas.width;

                    // This logic is complex, approximating the visual position from HSL
                    const hsv_s = hsl.s / 100;
                    const hsv_v = (2 * hsl.l + hsv_s * (1 - Math.abs(2 * hsl.l / 100 - 1))) / 200;

                    const pickerY = (1 - hsv_v) * colorPickerCanvas.height;

                    colorPickerCursor.style.left = `${pickerX}px`;
                    colorPickerCursor.style.top = `${pickerY}px`;

                    const hueY = (hue / 360) * hueSliderCanvas.height;
                    hueSliderCursor.style.top = `${hueY}px`;
                }

                updateAccessibility();
            }

            function pickColor(e, canvas, context) {
                const rect = canvas.getBoundingClientRect();
                const x = Math.max(0, Math.min(e.clientX - rect.left, rect.width - 1));
                const y = Math.max(0, Math.min(e.clientY - rect.top, rect.height - 1));
                const pixel = context.getImageData(x, y, 1, 1).data;
                currentRgb = {
                    r: pixel[0],
                    g: pixel[1],
                    b: pixel[2]
                };
                updateAll('picker');

                // Update picker cursor position
                if (canvas === colorPickerCanvas) {
                    colorPickerCursor.style.left = `${x}px`;
                    colorPickerCursor.style.top = `${y}px`;
                }
            }

            function handlePickerMove(e) {
                if (!isDraggingPicker) return;
                pickColor(e, colorPickerCanvas, colorPickerCtx);
            }

            function handleHueMove(e) {
                if (!isDraggingHue) return;
                const rect = hueSliderCanvas.getBoundingClientRect();
                let y = e.clientY - rect.top;
                y = Math.max(0, Math.min(y, rect.height));

                hue = (y / rect.height) * 360;
                hueSliderCursor.style.top = `${y}px`;
                drawColorPicker();

                // After changing hue, re-pick color from picker to update RGB
                const pickerX = parseFloat(colorPickerCursor.style.left || 0);
                const pickerY = parseFloat(colorPickerCursor.style.top || 0);
                const pixel = colorPickerCtx.getImageData(pickerX, pickerY, 1, 1).data;
                currentRgb = {
                    r: pixel[0],
                    g: pixel[1],
                    b: pixel[2]
                };
                updateAll('hue');
            }

            // --- ACCESSIBILITY CHECKER ---
            function getLuminance(r, g, b) {
                const a = [r, g, b].map(v => {
                    v /= 255;
                    return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
                });
                return a[0] * 0.2126 + a[1] * 0.7152 + a[2] * 0.0722;
            }

            function updateAccessibility() {
                const fgRgb = currentRgb;
                const bgRgb = {
                    r: 255,
                    g: 255,
                    b: 255
                }; // Fixed white background

                const lum1 = getLuminance(fgRgb.r, fgRgb.g, fgRgb.b);
                const lum2 = getLuminance(bgRgb.r, bgRgb.g, bgRgb.b);

                const contrast = lum1 > lum2 ?
                    (lum1 + 0.05) / (lum2 + 0.05) :
                    (lum2 + 0.05) / (lum1 + 0.05);

                contrastRatioEl.textContent = contrast.toFixed(2);

                checkContrast(wcagNormal, contrast, 4.5);
                checkContrast(wcagLarge, contrast, 3);
            }

            function checkContrast(element, ratio, threshold) {
                if (ratio >= threshold) {
                    element.textContent = 'Pass';
                    element.classList.remove('status-fail');
                    element.classList.add('status-pass');
                } else {
                    element.textContent = 'Fail';
                    element.classList.remove('status-pass');
                    element.classList.add('status-fail');
                }
            }

            // --- IMAGE PICKER ---
            imageLoader.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = (event) => {
                    const img = new Image();
                    img.onload = () => {
                        // Show the preview container first
                        imagePickerPreview.classList.remove('hidden');

                        // Calculate dimensions after container is visible
                        const containerWidth = imagePickerPreview.clientWidth;
                        const scale = containerWidth / img.width;

                        imagePickerCanvas.width = containerWidth;
                        imagePickerCanvas.height = img.height * scale;

                        // Small delay to ensure layout is complete
                        setTimeout(() => {
                            imagePickerCtx.drawImage(img, 0, 0, imagePickerCanvas.width,
                                imagePickerCanvas.height);
                        }, 10);
                    };
                    img.src = event.target.result;
                };
                reader.readAsDataURL(file);
            });

            imagePickerCanvas.addEventListener('click', (e) => pickColor(e, imagePickerCanvas, imagePickerCtx));

            // --- EVENT LISTENERS ---

            // Picker and Slider Mouse Events
            colorPickerContainer.addEventListener('mousedown', (e) => {
                isDraggingPicker = true;
                pickColor(e, colorPickerCanvas, colorPickerCtx);
            });
            hueSliderContainer.addEventListener('mousedown', (e) => {
                isDraggingHue = true;
                handleHueMove(e);
            });
            document.addEventListener('mousemove', (e) => {
                handlePickerMove(e);
                handleHueMove(e);
            });
            document.addEventListener('mouseup', () => {
                isDraggingPicker = false;
                isDraggingHue = false;
            });

            // Copy Button Events
            copyButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const targetId = button.dataset.target;
                    const inputToCopy = document.getElementById(targetId);

                    const textArea = document.createElement('textarea');
                    textArea.value = inputToCopy.value;
                    document.body.appendChild(textArea);
                    textArea.select();
                    try {
                        document.execCommand('copy');
                        notification.classList.add('show');
                        setTimeout(() => notification.classList.remove('show'), 2000);
                    } catch (err) {
                        console.error('Failed to copy text: ', err);
                    }
                    document.body.removeChild(textArea);
                });
            });

            // Manual Input Events
            hexInput.addEventListener('input', (e) => {
                const rgb = hexToRgb(e.target.value);
                if (rgb) {
                    currentRgb = rgb;
                    updateAll('input');
                }
            });

            // --- INITIALIZATION ---
            function init() {
                // Set canvas dimensions
                colorPickerCanvas.width = 280;
                colorPickerCanvas.height = 280;
                hueSliderCanvas.width = 30;
                hueSliderCanvas.height = 280;

                drawHueSlider();
                drawColorPicker();

                // Set initial cursor positions from default color
                currentRgb = {
                    r: 220,
                    g: 19,
                    b: 59
                };
                const initialHsl = rgbToHsl(currentRgb.r, currentRgb.g, currentRgb.b);
                hue = initialHsl.h;

                const hsv_s = initialHsl.s / 100;
                const hsv_v = (2 * initialHsl.l + hsv_s * (1 - Math.abs(2 * initialHsl.l / 100 - 1))) / 200;

                colorPickerCursor.style.left = `${hsv_s * colorPickerCanvas.width}px`;
                colorPickerCursor.style.top = `${(1-hsv_v) * colorPickerCanvas.height}px`;
                hueSliderCursor.style.top = `${(hue / 360) * hueSliderCanvas.height}px`;

                updateAll('init');
            }

            init();
        });
    </script>
@endpush

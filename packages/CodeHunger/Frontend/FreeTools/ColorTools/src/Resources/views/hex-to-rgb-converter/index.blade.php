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
        .converter {
            --primary: #dc133b;
            --white: #ffffff;
            --light-gray: #f5f5f5;
            --gray: #e0e0e0;
            --dark-gray: #333333;
            --error: #ff4444;

            max-width: 100%;
            width: 100%;
            margin: 0 auto;
            padding: 2rem;
            border-radius: 10px;
            background-color: var(--white);
        }

        .converter__header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .converter__title {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .converter__description {
            color: var(--dark-gray);
            opacity: 0.8;
        }

        .converter__input-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .converter__label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark-gray);
            font-weight: 600;
        }

        .converter__input {
            width: 88%;
            padding: 0.8rem;
            border: 2px solid var(--gray);
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .converter__input--hex {
            padding-left: 3.5rem;
        }

        .converter__input--rgb {
            padding-left: 0.8rem;
        }

        .converter__input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .converter__input--error {
            border-color: var(--error);
        }

        .converter__error {
            color: var(--error);
            font-size: 0.8rem;
            margin-top: 0.3rem;
            display: none;
        }

        .converter__preview {
            height: 100px;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            background-color: var(--light-gray);
            transition: background-color 0.3s;
        }

        .converter__result {
            background-color: var(--light-gray);
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            font-family: monospace;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .converter__result-text {
            color: var(--dark-gray);
        }

        .converter__copy-btn {
            background-color: var(--primary);
            color: var(--white);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: opacity 0.3s;
        }

        .converter__copy-btn:hover {
            opacity: 0.9;
        }

        .converter__copy-btn:active {
            opacity: 0.8;
        }

        .converter__toggle {
            text-align: center;
            margin-top: 1.5rem;
        }

        .converter__toggle-btn {
            background: none;
            border: none;
            color: var(--primary);
            text-decoration: underline;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .converter__color-picker {
            position: absolute;
            left: 0.5rem;
            top: 2.3rem;
            width: 2.5rem;
            height: 2.5rem;
            border: 2px solid var(--gray);
            border-radius: 4px;
            cursor: pointer;
        }

        @media (max-width: 600px) {
            .converter {
                padding: 1.5rem;
                margin: 1rem;
            }
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Hex to RGB Converter – Free Online Color Code Conversion Tool</h1>
        <p>Convert HEX color codes (like <code>#FF5733</code>) to RGB format (<code>rgb(255, 87, 51)</code>) instantly.
            Ideal for developers and designers.</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h2>Hex to RGB Conversion Made Easy</h2>
                <p>This tool allows you to convert HEX color codes into RGB format instantly and accurately.</p>

                <h5>Key Features:</h5>
                <ul>
                    <li>Instant HEX to RGB color code conversion</li>
                    <li>Real-time color preview while typing</li>
                    <li>Supports shorthand (e.g., <code>#FFF</code>) and full HEX codes</li>
                    <li>One-click copy to clipboard</li>
                    <li>Simple, clean, and fast interface</li>
                    <li>Optional RGB to HEX converter for reverse conversion</li>
                </ul>

                <h5>Example Use Cases:</h5>
                <ul>
                    <li><strong>Web Development:</strong> Quickly get RGB values for CSS styling</li>
                    <li><strong>Design Tools:</strong> Convert codes for Photoshop, Figma, Sketch</li>
                    <li><strong>UI Testing:</strong> Ensure color format consistency across tools</li>
                </ul>

                <p>This tool is perfect for developers, UI/UX designers, frontend engineers, and digital artists.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/ColorTools/hex-to-rgb-converter/banner.png') }}"
                    alt="Color Palette Generator Tool Banner" class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Hex to RGB Converter Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/enter.png') }}" />
                        </div>
                        <h5>1. Enter Color </h5>
                        <p>Type a HEX code (e.g., #FF5733 or FF5733) or use the color picker (🟥) to select a color
                            visually.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/view-3.png') }}" />
                        </div>
                        <h5>2. See Results</h5>
                        <p>The tool instantly converts it to RGB (e.g., rgb(255, 87, 51)) and shows a live preview.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/ai-text-summarizer.png') }}" />
                        </div>
                        <h5>3. Copy</h5>
                        <p>Click Copy to save the RGB/HEX result.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/check-process.png') }}" />
                        </div>
                        <h5>4. Validate</h5>
                        <p>Invalid formats show an error. Fix to continue.</p>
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
                        <h1 class="tool-title text-danger">Hex to RGB Converter</h1>
                        <p class="tool-subtitle">Convert between color formats instantly</p>
                    </div>

                    <div class="converter">

                        <div class="converter__preview" id="colorPreview"></div>

                        <div class="converter__input-group">
                            <label for="hexInput" class="converter__label" id="inputLabel">HEX Color</label>
                            <input type="color" class="converter__color-picker" id="colorPicker" value="#dc133b">
                            <input type="text" id="hexInput" class="converter__input converter__input--hex"
                                placeholder="#FF5733 or FF5733" maxlength="7">
                            <div class="converter__error" id="hexError">Please enter a valid HEX color (3 or 6 digits)
                            </div>
                        </div>

                        <div class="converter__result">
                            <span class="converter__result-text" id="rgbResult">RGB: rgb(220, 19, 59)</span>
                            <button class="converter__copy-btn" id="copyBtn">Copy</button>
                        </div>

                        <!-- <div class="converter__toggle">
                                            <button class="converter__toggle-btn" id="toggleBtn">Switch to RGB to HEX</button>
                                        </div> -->
                    </div>

                </div>
            </div>
        </div>
    </div>


    @include('components.ads.default_tools_ads')
    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Hex to RGB Converter FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/ColorTools/color-palette-generator/faq.png') }}"
                        alt="Hex to RGB Converter FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Hex to RGB Converter</h2>
                    <p>Below are some common questions about using our online Hex to RGB Converter tool.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What is a HEX code?
                                </a>
                                <p class="accordion-content show">A HEX code is a 6-digit code representing RGB values in
                                    hexadecimal format (e.g., #FF0000 for red).</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What is RGB format?
                                </a>
                                <p class="accordion-content">RGB stands for Red, Green, and Blue. It represents colors using
                                    integer values from 0 to 255 (e.g., rgb(255, 0, 0)).</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I convert RGB to HEX?
                                </a>
                                <p class="accordion-content">Yes, our tool supports optional RGB to HEX conversion for
                                    reverse usage.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is this tool free to use?
                                </a>
                                <p class="accordion-content">Absolutely! It’s 100% free to use with no login required.</p>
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
    @include('color-tools::hex-to-rgb-converter.schema-js')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hexInput = document.getElementById('hexInput');
            const colorPicker = document.getElementById('colorPicker');
            const rgbResult = document.getElementById('rgbResult');
            const colorPreview = document.getElementById('colorPreview');
            const copyBtn = document.getElementById('copyBtn');
            const toggleBtn = document.getElementById('toggleBtn');
            const hexError = document.getElementById('hexError');
            const inputLabel = document.getElementById('inputLabel');

            let isHexToRgb = true;

            // Initialize with default color
            updateConversion('#dc133b');

            // Event listeners
            hexInput.addEventListener('input', handleInputChange);
            colorPicker.addEventListener('input', handleColorPickerChange);
            copyBtn.addEventListener('click', handleCopyClick);
            toggleBtn.addEventListener('click', handleToggleClick);

            function handleInputChange() {
                const value = this.value.trim();
                if (isHexToRgb) {
                    handleHexInput(value);
                } else {
                    handleRgbInput(value);
                }
            }

            function handleColorPickerChange() {
                const color = this.value;
                hexInput.value = color.toUpperCase();
                updateConversion(color);
            }

            function handleCopyClick() {
                const textToCopy = rgbResult.textContent.replace('RGB: ', '').replace('HEX: ', '');
                navigator.clipboard.writeText(textToCopy).then(() => {
                    copyBtn.textContent = 'Copied!';
                    setTimeout(() => {
                        copyBtn.textContent = 'Copy';
                    }, 2000);
                });
            }

            function handleToggleClick() {
                isHexToRgb = !isHexToRgb;
                hexInput.value = '';
                hexError.style.display = 'none';
                hexInput.classList.remove('converter__input--error');

                if (isHexToRgb) {
                    // Switch to HEX to RGB mode
                    toggleBtn.textContent = 'Switch to RGB to HEX';
                    inputLabel.textContent = 'HEX Color';
                    hexInput.placeholder = '#FF5733 or FF5733';
                    hexInput.classList.remove('converter__input--rgb');
                    hexInput.classList.add('converter__input--hex');
                    colorPicker.style.display = 'block';
                    rgbResult.textContent = 'RGB: rgb(220, 19, 59)';
                    colorPicker.value = '#dc133b';
                    updateConversion('#dc133b');
                } else {
                    // Switch to RGB to HEX mode
                    toggleBtn.textContent = 'Switch to HEX to RGB';
                    inputLabel.textContent = 'RGB Color';
                    hexInput.placeholder = 'rgb(255, 87, 51) or 255, 87, 51';
                    hexInput.classList.remove('converter__input--hex');
                    hexInput.classList.add('converter__input--rgb');
                    colorPicker.style.display = 'none';
                    rgbResult.textContent = 'HEX: #dc133b';
                    updateConversion('rgb(220, 19, 59)');
                }
            }

            function handleHexInput(value) {
                if (!value) {
                    hexError.style.display = 'none';
                    hexInput.classList.remove('converter__input--error');
                    return;
                }

                const hexRegex = /^#?([0-9A-F]{3}){1,2}$/i;
                if (hexRegex.test(value)) {
                    hexError.style.display = 'none';
                    hexInput.classList.remove('converter__input--error');
                    const hex = value.startsWith('#') ? value : `#${value}`;
                    colorPicker.value = hex.toLowerCase();
                    updateConversion(hex);
                } else {
                    hexError.style.display = 'block';
                    hexInput.classList.add('converter__input--error');
                }
            }

            function handleRgbInput(value) {
                if (!value) return;

                // Support both rgb(255, 255, 255) and 255, 255, 255 formats
                const rgbRegex =
                    /^rgb\((\d{1,3}),\s*(\d{1,3}),\s*(\d{1,3})\)$|^(\d{1,3}),\s*(\d{1,3}),\s*(\d{1,3})$/i;
                const match = value.match(rgbRegex);

                if (match) {
                    hexError.style.display = 'none';
                    hexInput.classList.remove('converter__input--error');

                    let r, g, b;
                    if (match[1]) { // rgb(r, g, b) format
                        r = parseInt(match[1]);
                        g = parseInt(match[2]);
                        b = parseInt(match[3]);
                    } else { // r, g, b format
                        r = parseInt(match[4]);
                        g = parseInt(match[5]);
                        b = parseInt(match[6]);
                    }

                    if (r > 255 || g > 255 || b > 255) {
                        hexError.style.display = 'block';
                        hexInput.classList.add('converter__input--error');
                        return;
                    }

                    updateConversion(`rgb(${r}, ${g}, ${b})`);
                } else {
                    hexError.style.display = 'block';
                    hexInput.classList.add('converter__input--error');
                }
            }

            function updateConversion(color) {
                if (isHexToRgb) {
                    const rgb = hexToRgb(color);
                    if (rgb) {
                        rgbResult.textContent = `RGB: rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;
                        colorPreview.style.backgroundColor = color;
                    }
                } else {
                    const hex = rgbToHex(color);
                    if (hex) {
                        rgbResult.textContent = `HEX: ${hex}`;
                        colorPreview.style.backgroundColor = hex;
                    }
                }
            }

            function hexToRgb(hex) {
                // Remove # if present
                hex = hex.replace('#', '');

                // Expand short form (e.g. 03F) to full form (0033FF)
                if (hex.length === 3) {
                    hex = hex.split('').map(c => c + c).join('');
                }

                const r = parseInt(hex.substring(0, 2), 16);
                const g = parseInt(hex.substring(2, 4), 16);
                const b = parseInt(hex.substring(4, 6), 16);

                return {
                    r,
                    g,
                    b
                };
            }

            function rgbToHex(rgb) {
                // Extract numbers from string
                const match = rgb.match(/(\d{1,3}),\s*(\d{1,3}),\s*(\d{1,3})/);
                if (!match) return null;

                let r = parseInt(match[1]);
                let g = parseInt(match[2]);
                let b = parseInt(match[3]);

                // Validate RGB values
                if (r > 255 || g > 255 || b > 255 || r < 0 || g < 0 || b < 0) {
                    return null;
                }

                const toHex = (c) => {
                    const hex = c.toString(16);
                    return hex.length === 1 ? '0' + hex : hex;
                };

                return `#${toHex(r)}${toHex(g)}${toHex(b)}`.toUpperCase();
            }
        });
    </script>
@endpush


{{-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hex to RGB Converter</title>
    <style>
        .converter {
            --primary: #dc133b;
            --white: #ffffff;
            --light-gray: #f5f5f5;
            --gray: #e0e0e0;
            --dark-gray: #333333;
            --error: #ff4444;

            max-width: 500px;
            margin: 0 auto;
            padding: 2rem;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            background-color: var(--white);
        }

        .converter__header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .converter__title {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .converter__description {
            color: var(--dark-gray);
            opacity: 0.8;
        }

        .converter__input-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .converter__label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark-gray);
            font-weight: 600;
        }

        .converter__input {
            width: 88%;
            padding: 0.8rem;
            border: 2px solid var(--gray);
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .converter__input--hex {
            padding-left: 3.5rem;
        }

        .converter__input--rgb {
            padding-left: 0.8rem;
        }

        .converter__input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .converter__input--error {
            border-color: var(--error);
        }

        .converter__error {
            color: var(--error);
            font-size: 0.8rem;
            margin-top: 0.3rem;
            display: none;
        }

        .converter__preview {
            height: 100px;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            background-color: var(--light-gray);
            transition: background-color 0.3s;
        }

        .converter__result {
            background-color: var(--light-gray);
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            font-family: monospace;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .converter__result-text {
            color: var(--dark-gray);
        }

        .converter__copy-btn {
            background-color: var(--primary);
            color: var(--white);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: opacity 0.3s;
        }

        .converter__copy-btn:hover {
            opacity: 0.9;
        }

        .converter__copy-btn:active {
            opacity: 0.8;
        }

        .converter__toggle {
            text-align: center;
            margin-top: 1.5rem;
        }

        .converter__toggle-btn {
            background: none;
            border: none;
            color: var(--primary);
            text-decoration: underline;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .converter__color-picker {
            position: absolute;
            left: 0.5rem;
            top: 2.3rem;
            width: 2.5rem;
            height: 2.5rem;
            border: 2px solid var(--gray);
            border-radius: 4px;
            cursor: pointer;
        }

        @media (max-width: 600px) {
            .converter {
                padding: 1.5rem;
                margin: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="converter">
        <div class="converter__header">
            <h1 class="converter__title">Hex to RGB Converter</h1>
            <p class="converter__description">Convert between color formats instantly</p>
        </div>

        <div class="converter__preview" id="colorPreview"></div>

        <div class="converter__input-group">
            <label for="hexInput" class="converter__label" id="inputLabel">HEX Color</label>
            <input type="color" class="converter__color-picker" id="colorPicker" value="#dc133b">
            <input type="text" id="hexInput" class="converter__input converter__input--hex"
                placeholder="#FF5733 or FF5733" maxlength="7">
            <div class="converter__error" id="hexError">Please enter a valid HEX color (3 or 6 digits)</div>
        </div>

        <div class="converter__result">
            <span class="converter__result-text" id="rgbResult">RGB: rgb(220, 19, 59)</span>
            <button class="converter__copy-btn" id="copyBtn">Copy</button>
        </div>

        <div class="converter__toggle">
            <button class="converter__toggle-btn" id="toggleBtn">Switch to RGB to HEX</button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hexInput = document.getElementById('hexInput');
            const colorPicker = document.getElementById('colorPicker');
            const rgbResult = document.getElementById('rgbResult');
            const colorPreview = document.getElementById('colorPreview');
            const copyBtn = document.getElementById('copyBtn');
            const toggleBtn = document.getElementById('toggleBtn');
            const hexError = document.getElementById('hexError');
            const inputLabel = document.getElementById('inputLabel');

            let isHexToRgb = true;

            // Initialize with default color
            updateConversion('#dc133b');

            // Event listeners
            hexInput.addEventListener('input', handleInputChange);
            colorPicker.addEventListener('input', handleColorPickerChange);
            copyBtn.addEventListener('click', handleCopyClick);
            toggleBtn.addEventListener('click', handleToggleClick);

            function handleInputChange() {
                const value = this.value.trim();
                if (isHexToRgb) {
                    handleHexInput(value);
                } else {
                    handleRgbInput(value);
                }
            }

            function handleColorPickerChange() {
                const color = this.value;
                hexInput.value = color.toUpperCase();
                updateConversion(color);
            }

            function handleCopyClick() {
                const textToCopy = rgbResult.textContent.replace('RGB: ', '').replace('HEX: ', '');
                navigator.clipboard.writeText(textToCopy).then(() => {
                    copyBtn.textContent = 'Copied!';
                    setTimeout(() => {
                        copyBtn.textContent = 'Copy';
                    }, 2000);
                });
            }

            function handleToggleClick() {
                isHexToRgb = !isHexToRgb;
                hexInput.value = '';
                hexError.style.display = 'none';
                hexInput.classList.remove('converter__input--error');

                if (isHexToRgb) {
                    // Switch to HEX to RGB mode
                    toggleBtn.textContent = 'Switch to RGB to HEX';
                    inputLabel.textContent = 'HEX Color';
                    hexInput.placeholder = '#FF5733 or FF5733';
                    hexInput.classList.remove('converter__input--rgb');
                    hexInput.classList.add('converter__input--hex');
                    colorPicker.style.display = 'block';
                    rgbResult.textContent = 'RGB: rgb(220, 19, 59)';
                    colorPicker.value = '#dc133b';
                    updateConversion('#dc133b');
                } else {
                    // Switch to RGB to HEX mode
                    toggleBtn.textContent = 'Switch to HEX to RGB';
                    inputLabel.textContent = 'RGB Color';
                    hexInput.placeholder = 'rgb(255, 87, 51) or 255, 87, 51';
                    hexInput.classList.remove('converter__input--hex');
                    hexInput.classList.add('converter__input--rgb');
                    colorPicker.style.display = 'none';
                    rgbResult.textContent = 'HEX: #dc133b';
                    updateConversion('rgb(220, 19, 59)');
                }
            }

            function handleHexInput(value) {
                if (!value) {
                    hexError.style.display = 'none';
                    hexInput.classList.remove('converter__input--error');
                    return;
                }

                const hexRegex = /^#?([0-9A-F]{3}){1,2}$/i;
                if (hexRegex.test(value)) {
                    hexError.style.display = 'none';
                    hexInput.classList.remove('converter__input--error');
                    const hex = value.startsWith('#') ? value : `#${value}`;
                    colorPicker.value = hex.toLowerCase();
                    updateConversion(hex);
                } else {
                    hexError.style.display = 'block';
                    hexInput.classList.add('converter__input--error');
                }
            }

            function handleRgbInput(value) {
                if (!value) return;

                // Support both rgb(255, 255, 255) and 255, 255, 255 formats
                const rgbRegex =
                    /^rgb\((\d{1,3}),\s*(\d{1,3}),\s*(\d{1,3})\)$|^(\d{1,3}),\s*(\d{1,3}),\s*(\d{1,3})$/i;
                const match = value.match(rgbRegex);

                if (match) {
                    hexError.style.display = 'none';
                    hexInput.classList.remove('converter__input--error');

                    let r, g, b;
                    if (match[1]) { // rgb(r, g, b) format
                        r = parseInt(match[1]);
                        g = parseInt(match[2]);
                        b = parseInt(match[3]);
                    } else { // r, g, b format
                        r = parseInt(match[4]);
                        g = parseInt(match[5]);
                        b = parseInt(match[6]);
                    }

                    if (r > 255 || g > 255 || b > 255) {
                        hexError.style.display = 'block';
                        hexInput.classList.add('converter__input--error');
                        return;
                    }

                    updateConversion(`rgb(${r}, ${g}, ${b})`);
                } else {
                    hexError.style.display = 'block';
                    hexInput.classList.add('converter__input--error');
                }
            }

            function updateConversion(color) {
                if (isHexToRgb) {
                    const rgb = hexToRgb(color);
                    if (rgb) {
                        rgbResult.textContent = `RGB: rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;
                        colorPreview.style.backgroundColor = color;
                    }
                } else {
                    const hex = rgbToHex(color);
                    if (hex) {
                        rgbResult.textContent = `HEX: ${hex}`;
                        colorPreview.style.backgroundColor = hex;
                    }
                }
            }

            function hexToRgb(hex) {
                // Remove # if present
                hex = hex.replace('#', '');

                // Expand short form (e.g. 03F) to full form (0033FF)
                if (hex.length === 3) {
                    hex = hex.split('').map(c => c + c).join('');
                }

                const r = parseInt(hex.substring(0, 2), 16);
                const g = parseInt(hex.substring(2, 4), 16);
                const b = parseInt(hex.substring(4, 6), 16);

                return {
                    r,
                    g,
                    b
                };
            }

            function rgbToHex(rgb) {
                // Extract numbers from string
                const match = rgb.match(/(\d{1,3}),\s*(\d{1,3}),\s*(\d{1,3})/);
                if (!match) return null;

                let r = parseInt(match[1]);
                let g = parseInt(match[2]);
                let b = parseInt(match[3]);

                // Validate RGB values
                if (r > 255 || g > 255 || b > 255 || r < 0 || g < 0 || b < 0) {
                    return null;
                }

                const toHex = (c) => {
                    const hex = c.toString(16);
                    return hex.length === 1 ? '0' + hex : hex;
                };

                return `#${toHex(r)}${toHex(g)}${toHex(b)}`.toUpperCase();
            }
        });
    </script>
</body>

</html> --}}

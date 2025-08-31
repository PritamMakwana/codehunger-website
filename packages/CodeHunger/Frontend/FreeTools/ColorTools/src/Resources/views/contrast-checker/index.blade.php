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

        .contrast-checker {
            --primary: #dc133b;
            --white: #ffffff;
            --black: #000000;
            --gray-light: #f5f5f5;
            --gray-medium: #e0e0e0;
            --gray-dark: #757575;
            --success: #4caf50;
            --warning: #ff9800;
            --error: #f44336;
        }

        .contrast-checker__header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .contrast-checker__title {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .contrast-checker__description {
            color: var(--gray-dark);
            margin-top: 0;
        }

        .contrast-checker__form {
            display: grid;
            gap: 1.5rem;
        }

        .contrast-checker__color-group {
            display: flex;
            flex-direction: row;
            justify-content: space-evenly;
        }

        .contrast-checker__color-input {
            display: flex;
            flex-direction: column;
        }

        .contrast-checker__label {
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--black);
        }

        .contrast-checker__input-container {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .contrast-checker__color-picker {
            width: 40px;
            height: 40px;
            padding: 0;
            border: 2px solid var(--gray-medium);
            border-radius: 4px;
            cursor: pointer;
        }

        .contrast-checker__color-picker:focus {
            outline: none;
            border-color: var(--primary);
        }

        .contrast-checker__text-input-container {
            flex: 1;
            position: relative;
        }

        .contrast-checker__text-input {
            width: 100%;
            padding: 0.75rem 0.75rem 0.75rem 0.75rem;
            border: 2px solid var(--gray-medium);
            border-radius: 4px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .contrast-checker__text-input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .contrast-checker__copy-btn {
            position: absolute;
            right: -2.5rem;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            cursor: pointer;
            color: var(--gray-dark);
            font-size: 2rem;
            padding: 0.25rem;
            border-radius: 4px;
            transition: all 0.2s;
        }

        .contrast-checker__copy-btn:hover {
            color: var(--primary);
            background-color: var(--gray-light);
        }

        .contrast-checker__copy-btn.copied {
            color: var(--success);
        }

        .contrast-checker__preview {
            height: 120px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 1rem;
            border: 1px solid var(--gray-medium);
            transition: all 0.3s ease;
        }

        .contrast-checker__preview-text {
            font-size: 1.25rem;
            font-weight: bold;
            padding: 0.5rem 1rem;
            border-radius: 4px;
        }

        .contrast-checker__results {
            margin-top: 1.5rem;
            padding: 1rem;
            border-radius: 4px;
            background-color: var(--gray-light);
        }

        .contrast-checker__ratio {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: var(--black);
        }

        .contrast-checker__rating {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-weight: bold;
            margin-right: 0.5rem;
        }

        .contrast-checker__rating--aaa {
            background-color: var(--success);
            color: var(--white);
        }

        .contrast-checker__rating--aa {
            background-color: var(--success);
            color: var(--white);
        }

        .contrast-checker__rating--fail {
            background-color: var(--error);
            color: var(--white);
        }

        .contrast-checker__message {
            margin-top: 0.5rem;
            font-weight: 500;
        }

        .contrast-checker__message--success {
            color: var(--success);
        }

        .contrast-checker__message--warning {
            color: var(--warning);
        }

        .contrast-checker__message--error {
            color: var(--error);
        }

        .contrast-checker__features {
            margin-top: 2rem;
            padding: 0;
            list-style-type: none;
        }

        .contrast-checker__feature {
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }

        .contrast-checker__feature-icon {
            margin-right: 0.5rem;
            font-size: 1.2rem;
        }

        @media (max-width: 600px) {
            .contrast-checker__color-group {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Color Contrast Checker - Test WCAG 2.1 Compliance for Free</h1>
        <p>Verify your color combinations meet accessibility standards with real-time contrast ratio calculations and
            compliance ratings.</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free Online Contrast Checker Tool</h1>
                <p>Our professional tool helps designers and developers ensure their color combinations meet WCAG 2.1
                    accessibility standards for text readability.</p>

                <h5>Key Features:</h5>
                <ul>
                    <li>Real-time contrast ratio calculation</li>
                    <li>WCAG 2.1 AA/AAA compliance indicators</li>
                    <li>Supports HEX, RGB, and HSL color formats</li>
                    <li>Visual preview of text on background</li>
                    <li>Copy color values with one click</li>
                    <li>Detailed accessibility recommendations</li>
                    <li>100% free with no registration required</li>
                </ul>

                <h5>Example Usage:</h5>
                <ul>
                    <li><strong>Web Accessibility:</strong>
                        <p>Ensure text meets WCAG standards for all users</p>
                    </li>
                    <li><strong>UI/UX Design:</strong>
                        <p>Test button, link, and form field contrast</p>
                    </li>
                    <li><strong>Brand Compliance:</strong>
                        <p>Verify brand colors work accessibly together</p>
                    </li>
                </ul>

                <p>Essential for web developers, UI designers, accessibility specialists, and anyone creating digital
                    content that needs to meet accessibility standards.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/ColorTools/contrast-checker/banner.png') }}"
                    alt="Contrast Checker Tool Banner" class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Color Contrast Checker Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/choose.png') }}" />
                        </div>
                        <h5>1. Select Colors </h5>
                        <p>Use the color picker or type values (HEX/RGB/HSL) for text and background colors.Click the 📋
                            button to copy any color value.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/view-3.png') }}" />
                        </div>
                        <h5>2. View Preview</h5>
                        <p>See how your color combination looks in real-time.The sample text updates automatically as you
                            adjust colors.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/summary.png') }}" />
                        </div>
                        <h5>3. Check Results </h5>
                        <p>View the contrast ratio (e.g., 4.5:1).See WCAG compliance ratings (AA/AAA).Read the accessibility
                            feedback message.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/php-execute-2.png') }}" />
                        </div>
                        <h5>4. Adjust as Needed</h5>
                        <p>If contrast is too low, try darker/lighter variations.Use the copy feature to save compliant
                            color combinations.</p>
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
                        <h1 class="tool-title text-danger">Color Contrast Checker</h1>
                        <p class="tool-subtitle">Test your color combinations for WCAG 2.1 compliance</p>
                    </div>

                    <div class="contrast-checker">
                        <div class="contrast-checker__form">
                            <div class="contrast-checker__color-group">
                                <div class="contrast-checker__color-input">
                                    <label for="text-color" class="contrast-checker__label">Text Color</label>
                                    <div class="contrast-checker__input-container">
                                        <input type="color" id="text-color-picker" class="contrast-checker__color-picker"
                                            value="#000000">
                                        <div class="contrast-checker__text-input-container">
                                            <input type="text" id="text-color" class="contrast-checker__text-input"
                                                value="#000000" placeholder="Hex, RGB, or HSL">
                                            <button class="contrast-checker__copy-btn" title="Copy color"
                                                data-target="text-color">📋</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="contrast-checker__color-input">
                                    <label for="bg-color" class="contrast-checker__label">Background Color</label>
                                    <div class="contrast-checker__input-container">
                                        <input type="color" id="bg-color-picker" class="contrast-checker__color-picker"
                                            value="#ffffff">
                                        <div class="contrast-checker__text-input-container">
                                            <input type="text" id="bg-color" class="contrast-checker__text-input"
                                                value="#ffffff" placeholder="Hex, RGB, or HSL">
                                            <button class="contrast-checker__copy-btn" title="Copy color"
                                                data-target="bg-color">📋</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="contrast-checker__preview" id="preview">
                                <div class="contrast-checker__preview-text" id="preview-text">Sample Text</div>
                            </div>

                            <div class="contrast-checker__results" id="results">
                                <div class="contrast-checker__ratio" id="ratio">4.62:1</div>
                                <div>
                                    <span class="contrast-checker__rating contrast-checker__rating--aaa">AAA</span>
                                    <span class="contrast-checker__rating contrast-checker__rating--aa">AA</span>
                                </div>
                                <p class="contrast-checker__message contrast-checker__message--success" id="message">
                                    This combination passes all WCAG 2.1 guidelines.
                                </p>
                            </div>
                        </div>

                        <ul class="contrast-checker__features">
                            <li class="contrast-checker__feature">
                                <span class="contrast-checker__feature-icon">✅</span> Check contrast between text and
                                background colors
                            </li>
                            <li class="contrast-checker__feature">
                                <span class="contrast-checker__feature-icon">📊</span> WCAG 2.1 compliance rating (AA / AAA)
                            </li>
                            <li class="contrast-checker__feature">
                                <span class="contrast-checker__feature-icon">🎨</span> Supports HEX, RGB, HSL input formats
                            </li>
                            <li class="contrast-checker__feature">
                                <span class="contrast-checker__feature-icon">🔁</span> Real-time contrast preview
                            </li>
                            <li class="contrast-checker__feature">
                                <span class="contrast-checker__feature-icon">⚠️</span> Alerts for non-accessible
                                combinations
                            </li>
                            <li class="contrast-checker__feature">
                                <span class="contrast-checker__feature-icon">📋</span> Copy color values with one click
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>


    @include('components.ads.default_tools_ads')
    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Contrast Checker FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/ColorTools/contrast-checker/faq.jpg') }}"
                        alt="Color Contrast Checker Tool FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Contrast Checking</h2>
                    <p>Below are some common questions about using our online contrast checker tool.</p>
                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What contrast ratio is required for WCAG compliance?
                                </a>
                                <p class="accordion-content show">WCAG 2.1 requires at least 4.5:1 for normal text (AA) and
                                    7:1 for AAA compliance. Large text (18pt+) requires 3:1 for AA.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What color formats does the tool support?
                                </a>
                                <p class="accordion-content">We support HEX (#FFFFFF), RGB (rgb(255,255,255)), and HSL
                                    (hsl(0,100%,100%)) color formats.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Does this check contrast for color blindness?
                                </a>
                                <p class="accordion-content">While we don't simulate color blindness, we do evaluate
                                    luminance contrast which is critical for all vision types.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I check contrast for non-text elements?
                                </a>
                                <p class="accordion-content">Yes, the tool works for any elements requiring sufficient
                                    contrast, like icons or form controls.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is this tool suitable for ADA compliance?
                                </a>
                                <p class="accordion-content">Yes, meeting WCAG contrast ratios helps comply with ADA
                                    digital accessibility requirements.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the Contrast Checker completely free?
                                </a>
                                <p class="accordion-content">Yes, our Contrast Checker is 100% free with no limitations or
                                    hidden costs.</p>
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
    @include('color-tools::contrast-checker.schema-js')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const textColorInput = document.getElementById('text-color');
            const textColorPicker = document.getElementById('text-color-picker');
            const bgColorInput = document.getElementById('bg-color');
            const bgColorPicker = document.getElementById('bg-color-picker');
            const preview = document.getElementById('preview');
            const previewText = document.getElementById('preview-text');
            const results = document.getElementById('results');
            const ratioDisplay = document.getElementById('ratio');
            const messageDisplay = document.getElementById('message');
            const copyButtons = document.querySelectorAll('.contrast-checker__copy-btn');

            // Initialize with default values
            updateContrast();

            // Add event listeners for real-time updates
            textColorInput.addEventListener('input', function() {
                const color = parseColor(textColorInput.value);
                if (color) {
                    textColorPicker.value = color;
                    updateContrast();
                }
            });

            textColorPicker.addEventListener('input', function() {
                textColorInput.value = textColorPicker.value;
                updateContrast();
            });

            bgColorInput.addEventListener('input', function() {
                const color = parseColor(bgColorInput.value);
                if (color) {
                    bgColorPicker.value = color;
                    updateContrast();
                }
            });

            bgColorPicker.addEventListener('input', function() {
                bgColorInput.value = bgColorPicker.value;
                updateContrast();
            });

            // Add copy functionality
            copyButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    input.select();
                    document.execCommand('copy');

                    // Visual feedback
                    this.classList.add('copied');
                    this.textContent = '✓';
                    setTimeout(() => {
                        this.classList.remove('copied');
                        this.textContent = '📋';
                    }, 2000);
                });
            });

            function updateContrast() {
                const textColor = parseColor(textColorInput.value) || '#000000';
                const bgColor = parseColor(bgColorInput.value) || '#ffffff';

                // Update preview
                preview.style.backgroundColor = bgColor;
                previewText.style.color = textColor;
                previewText.textContent = getPreviewText(textColor, bgColor);

                // Calculate contrast ratio
                const contrastRatio = getContrastRatio(textColor, bgColor);
                ratioDisplay.textContent = contrastRatio.toFixed(2) + ':1';

                // Update WCAG compliance
                updateWCAGCompliance(contrastRatio);
            }

            function parseColor(colorStr) {
                // Try to parse as hex first
                if (/^#([A-Fa-f0-9]{3}){1,2}$/.test(colorStr)) {
                    return colorStr;
                }

                // Try to parse as rgb/rgba
                const rgbMatch = colorStr.match(/^rgba?\((\d+),\s*(\d+),\s*(\d+)(?:,\s*(\d+(?:\.\d+)?))?\)$/i);
                if (rgbMatch) {
                    const r = parseInt(rgbMatch[1]);
                    const g = parseInt(rgbMatch[2]);
                    const b = parseInt(rgbMatch[3]);
                    return rgbToHex(r, g, b);
                }

                // Try to parse as hsl/hsla
                const hslMatch = colorStr.match(/^hsla?\((\d+),\s*(\d+)%,\s*(\d+)%(?:,\s*(\d+(?:\.\d+)?))?\)$/i);
                if (hslMatch) {
                    const h = parseInt(hslMatch[1]);
                    const s = parseInt(hslMatch[2]);
                    const l = parseInt(hslMatch[3]);
                    return hslToHex(h, s, l);
                }

                return null;
            }

            function rgbToHex(r, g, b) {
                return '#' + [r, g, b].map(x => {
                    const hex = x.toString(16);
                    return hex.length === 1 ? '0' + hex : hex;
                }).join('');
            }

            function hslToHex(h, s, l) {
                l /= 100;
                const a = s * Math.min(l, 1 - l) / 100;
                const f = n => {
                    const k = (n + h / 30) % 12;
                    const color = l - a * Math.max(Math.min(k - 3, 9 - k, 1), -1);
                    return Math.round(255 * color).toString(16).padStart(2, '0');
                };
                return `#${f(0)}${f(8)}${f(4)}`;
            }

            function getLuminance(color) {
                // Convert hex to RGB
                let r, g, b;
                if (color.length === 4) {
                    r = parseInt(color[1] + color[1], 16);
                    g = parseInt(color[2] + color[2], 16);
                    b = parseInt(color[3] + color[3], 16);
                } else {
                    r = parseInt(color.substring(1, 3), 16);
                    g = parseInt(color.substring(3, 5), 16);
                    b = parseInt(color.substring(5, 7), 16);
                }

                // Convert RGB to linear values
                const [rLinear, gLinear, bLinear] = [r, g, b].map(c => {
                    c /= 255;
                    return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
                });

                // Calculate relative luminance
                return 0.2126 * rLinear + 0.7152 * gLinear + 0.0722 * bLinear;
            }

            function getContrastRatio(color1, color2) {
                const lum1 = getLuminance(color1);
                const lum2 = getLuminance(color2);
                const lighter = Math.max(lum1, lum2);
                const darker = Math.min(lum1, lum2);
                return (lighter + 0.05) / (darker + 0.05);
            }

            function updateWCAGCompliance(ratio) {
                // Clear previous ratings
                const ratings = results.querySelectorAll('.contrast-checker__rating');
                ratings.forEach(rating => {
                    rating.style.display = 'none';
                });

                // Check WCAG compliance
                const passesAA = ratio >= 4.5;
                const passesAALarge = ratio >= 3;
                const passesAAA = ratio >= 7;
                const passesAAALarge = ratio >= 4.5;

                // Display appropriate ratings
                if (passesAAA) {
                    results.querySelector('.contrast-checker__rating--aaa').style.display = 'inline-block';
                    results.querySelector('.contrast-checker__rating--aa').style.display = 'inline-block';
                    messageDisplay.textContent = 'This combination passes all WCAG 2.1 guidelines (AAA and AA).';
                    messageDisplay.className = 'contrast-checker__message contrast-checker__message--success';
                } else if (passesAA) {
                    results.querySelector('.contrast-checker__rating--aa').style.display = 'inline-block';
                    messageDisplay.textContent =
                        'This combination passes WCAG 2.1 AA guidelines. For AAA compliance, aim for 7:1 or higher.';
                    messageDisplay.className = 'contrast-checker__message contrast-checker__message--success';
                } else if (passesAALarge) {
                    messageDisplay.textContent =
                        'This combination passes WCAG 2.1 AA guidelines for large text (18pt+ or 14pt+bold). For regular text, aim for 4.5:1 or higher.';
                    messageDisplay.className = 'contrast-checker__message contrast-checker__message--warning';
                } else {
                    messageDisplay.textContent =
                        'This combination does not meet WCAG 2.1 guidelines. Consider using different colors.';
                    messageDisplay.className = 'contrast-checker__message contrast-checker__message--error';
                }
            }

            function getPreviewText(textColor, bgColor) {
                // Provide more descriptive preview text based on contrast
                const ratio = getContrastRatio(textColor, bgColor);
                if (ratio >= 7) {
                    return 'Excellent contrast!';
                } else if (ratio >= 4.5) {
                    return 'Good contrast';
                } else if (ratio >= 3) {
                    return 'Fair contrast (large text only)';
                } else {
                    return 'Low contrast (hard to read)';
                }
            }
        });
    </script>
@endpush

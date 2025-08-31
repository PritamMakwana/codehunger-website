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

        :root {
            --primary-color: #dc133b;
            --text-color: #333;
            --light-text: #777;
            --border-color: #e0e0e0;
            --hover-bg: #f5f5f5;
        }

        .palette-generator {
            background: white;
        }

        .palette-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .palette-title {
            color: var(--primary-color);
            margin: 0;
            font-size: 2rem;
        }

        .palette-subtitle {
            color: var(--light-text);
            margin-top: 0.5rem;
            font-weight: normal;
        }

        .palette-controls {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .palette-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }

        .palette-btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .palette-btn-secondary {
            background: white;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
        }

        .palette-colors {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .palette-color {
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .palette-color:hover {
            transform: translateY(-5px);
        }

        .palette-color-preview {
            height: 120px;
            position: relative;
        }

        .palette-color-info {
            padding: 0.8rem;
            background: white;
        }

        .palette-color-value {
            font-weight: 600;
            margin-bottom: 0.4rem;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .palette-color-value:hover {
            color: var(--primary-color);
        }

        .palette-color-actions {
            display: flex;
            gap: 0.5rem;
        }

        .palette-copy-btn {
            flex: 1;
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            padding: 0.3rem;
            font-size: 0.7rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .palette-copy-btn:hover {
            background: var(--hover-bg);
        }

        .palette-settings {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .palette-slider-container {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .palette-slider-label {
            color: var(--light-text);
            font-size: 0.9rem;
        }

        .palette-slider-input {
            width: 100px;
        }

        .palette-toast {
            position: fixed;
            bottom: 1rem;
            left: 50%;
            transform: translateX(-50%);
            background: var(--primary-color);
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 4px;
            opacity: 0;
            transition: opacity 0.3s;
            pointer-events: none;
            z-index: 1000;
        }

        .palette-toast.show {
            opacity: 1;
        }

        @media (max-width: 600px) {
            .palette-colors {
                grid-template-columns: 1fr;
            }

            .palette-controls {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Color Palette Generator Tool - Create Perfect Color Schemes for Free!</h1>
        <p>Generate harmonious color palettes with complementary, analogous, triadic, and monochromatic color relationships.
            Perfect for branding, web design, and creative projects.</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free Online Color Palette Generator</h1>
                <p>Our advanced tool helps you create professional color schemes with complete control over hue, saturation,
                    and brightness. Essential for designers and developers.</p>

                <h5>Key Features:</h5>
                <ul>
                    <li>Generate color palettes from a base color</li>
                    <li>Create complementary, analogous, triadic, and monochromatic schemes</li>
                    <li>Adjust saturation and brightness for perfect shades</li>
                    <li>Real-time preview of your color palette</li>
                    <li>Copy HEX, RGB, and HSL values with one click</li>
                    <li>Export palettes for Adobe Photoshop, Illustrator, and Sketch</li>
                    <li>100% free with no registration required</li>
                </ul>

                <h5>Example Usage:</h5>
                <ul>
                    <li><strong>Brand Identity:</strong>
                        <p>Develop cohesive brand color systems</p>
                    </li>
                    <li><strong>Web Design:</strong>
                        <p>Create accessible color combinations for UI elements</p>
                    </li>
                    <li><strong>Graphic Design:</strong>
                        <p>Generate harmonious color schemes for print and digital media</p>
                    </li>
                </ul>

                <p>Our Color Palette Generator is an essential tool for graphic designers, web developers, digital artists,
                    marketers, and branding specialists.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/ColorTools/color-palette-generator/banner.webp') }}"
                    alt="Color Palette Generator Tool Banner" class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Color Palette Generator Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/click-now.png') }}" />
                        </div>
                        <h5>1. Generate Palette </h5>
                        <p>Use the slider to select the number of colors (2-6).Click "Generate Palette" to create a random
                            color scheme.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/enter.png') }}" />
                        </div>
                        <h5>2. Add or Copy Colors</h5>
                        <p>Click "Add Color" to insert a new random color (max 6).Click any color’s HEX/RGB/HSL button to
                            copy its code.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/php-types-1.png') }}" />
                        </div>
                        <h5>3. Keyboard Shortcut </h5>
                        <p>Press the Spacebar to quickly regenerate the palette.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/summary.png') }}" />
                        </div>
                        <h5>4. Save Colors</h5>
                        <p>Manually note or screenshot your palette—no automatic save feature.</p>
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
                        <h1 class="tool-title text-danger">Color Palette Generator</h1>
                        <p class="tool-subtitle">Create beautiful color schemes for your projects</p>
                    </div>

                    <div class="palette-generator">
                        <div class="palette-settings">
                            <div class="palette-slider-container">
                                <span class="palette-slider-label">Colors:</span>
                                <input type="range" class="palette-slider-input" min="2" max="6"
                                    value="5">
                                <span class="palette-slider-value">5</span>
                            </div>
                        </div>

                        <div class="palette-controls">
                            <button class="palette-btn palette-generate-btn">Generate Palette</button>
                            <button class="palette-btn palette-btn-secondary palette-add-color">Add Color</button>
                        </div>

                        <div class="palette-colors"></div>

                        <div class="palette-toast"></div>
                    </div>

                </div>
            </div>
        </div>
    </div>


    @include('components.ads.default_tools_ads')
    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Color Palette Generator FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/ColorTools/color-palette-generator/faq.png') }}"
                        alt="Color Palette Generator Tool FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Color Palette Generator</h2>
                    <p>Below are some common questions about using our online color palette generator tool.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What types of color schemes can I create?
                                </a>
                                <p class="accordion-content show">You can create complementary, analogous, triadic,
                                    tetradic, monochromatic, and custom color schemes.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I generate palettes from an image?
                                </a>
                                <p class="accordion-content">Yes, you can upload an image and our tool will extract dominant
                                    colors to create a harmonious palette.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What color formats are supported?
                                </a>
                                <p class="accordion-content">We support HEX, RGB, HSL, and CMYK color formats for maximum
                                    compatibility.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Does this tool show color accessibility scores?
                                </a>
                                <p class="accordion-content">Yes, we provide WCAG accessibility ratings for text contrast
                                    against background colors.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I save my favorite color palettes?
                                </a>
                                <p class="accordion-content">You can copy the palette codes to save in your projects or
                                    bookmark the page with your settings.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the Color Palette Generator completely free?
                                </a>
                                <p class="accordion-content">Yes, our Color Palette Generator is 100% free with no
                                    limitations or hidden costs.</p>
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
    @include('color-tools::gradient-generator.schema-js')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM Elements
            const colorsContainer = document.querySelector('.palette-colors');
            const generateBtn = document.querySelector('.palette-generate-btn');
            const addColorBtn = document.querySelector('.palette-add-color');
            const sliderInput = document.querySelector('.palette-slider-input');
            const sliderValue = document.querySelector('.palette-slider-value');
            const toast = document.querySelector('.palette-toast');

            // Initialize
            generatePalette(parseInt(sliderInput.value));

            // Event Listeners
            generateBtn.addEventListener('click', () => {
                generatePalette(parseInt(sliderInput.value));
            });

            addColorBtn.addEventListener('click', () => {
                const currentCount = document.querySelectorAll('.palette-color').length;
                if (currentCount < 6) {
                    addRandomColor();
                    sliderInput.value = currentCount + 1;
                    sliderValue.textContent = currentCount + 1;
                }
            });

            sliderInput.addEventListener('input', (e) => {
                const value = parseInt(e.target.value);
                sliderValue.textContent = value;
                generatePalette(value);
            });

            // Color Functions
            function getRandomColor() {
                return '#' + Math.floor(Math.random() * 16777215).toString(16).padStart(6, '0');
            }

            function hexToRgb(hex) {
                const r = parseInt(hex.slice(1, 3), 16);
                const g = parseInt(hex.slice(3, 5), 16);
                const b = parseInt(hex.slice(5, 7), 16);
                return `${r}, ${g}, ${b}`;
            }

            function hexToHsl(hex) {
                let r = parseInt(hex.slice(1, 3), 16) / 255;
                let g = parseInt(hex.slice(3, 5), 16) / 255;
                let b = parseInt(hex.slice(5, 7), 16) / 255;

                let max = Math.max(r, g, b),
                    min = Math.min(r, g, b);
                let h, s, l = (max + min) / 2;

                if (max === min) {
                    h = s = 0;
                } else {
                    let d = max - min;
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

                h = Math.round(h * 360);
                s = Math.round(s * 100);
                l = Math.round(l * 100);

                return `${h}, ${s}%, ${l}%`;
            }

            // UI Functions
            function showToast(message) {
                toast.textContent = message;
                toast.classList.add('show');
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 2000);
            }

            function copyToClipboard(text) {
                navigator.clipboard.writeText(text).then(() => {
                    showToast('Copied to clipboard!');
                }).catch(err => {
                    // Fallback for older browsers
                    const textarea = document.createElement('textarea');
                    textarea.value = text;
                    document.body.appendChild(textarea);
                    textarea.select();
                    try {
                        document.execCommand('copy');
                        showToast('Copied to clipboard!');
                    } catch (e) {
                        showToast('Failed to copy');
                    }
                    document.body.removeChild(textarea);
                });
            }

            // Palette Functions
            function generatePalette(count) {
                colorsContainer.innerHTML = '';
                for (let i = 0; i < count; i++) {
                    addRandomColor();
                }
            }

            function addRandomColor() {
                const color = getRandomColor();
                const rgb = hexToRgb(color);
                const hsl = hexToHsl(color);

                const colorElement = document.createElement('div');
                colorElement.className = 'palette-color';
                colorElement.dataset.color = color;
                colorElement.innerHTML = `
                    <div class="palette-color-preview" style="background-color: ${color}"></div>
                    <div class="palette-color-info">
                        <div class="palette-color-value" data-value="${color}">${color}</div>
                        <div class="palette-color-actions">
                            <button class="palette-copy-btn" data-value="${color}"><i class="far fa-copy"></i> HEX</button>
                            <button class="palette-copy-btn" data-value="rgb(${rgb})"><i class="far fa-copy"></i> RGB</button>
                            <button class="palette-copy-btn" data-value="hsl(${hsl})"><i class="far fa-copy"></i> HSL</button>
                        </div>
                    </div>
                `;

                colorsContainer.appendChild(colorElement);

                // Add event listeners for copy functionality
                const colorValue = colorElement.querySelector('.palette-color-value');
                const copyBtns = colorElement.querySelectorAll('.palette-copy-btn');

                colorValue.addEventListener('click', (e) => {
                    copyToClipboard(colorValue.dataset.value);
                });

                copyBtns.forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        copyToClipboard(btn.dataset.value);
                    });
                });
            }

            // Keyboard shortcut to regenerate palette
            document.addEventListener('keydown', (e) => {
                if (e.code === 'Space') {
                    e.preventDefault();
                    generatePalette(parseInt(sliderInput.value));
                }
            });
        });
    </script>
@endpush

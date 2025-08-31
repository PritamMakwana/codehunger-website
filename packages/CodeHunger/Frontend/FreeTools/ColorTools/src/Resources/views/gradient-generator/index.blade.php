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
            --white: #ffffff;
            --gray-light: #f5f5f5;
            --gray-medium: #e0e0e0;
            --gray-dark: #757575;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .gradient-generator {
            max-width: 100%;
        }

        .gradient-generator__header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .gradient-generator__title {
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .gradient-generator__subtitle {
            color: var(--gray-dark);
            font-weight: normal;
        }

        .gradient-generator__preview {
            height: 200px;
            width: 100%;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-medium);
        }

        .gradient-generator__controls {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .gradient-generator__type-controls {
            background-color: var(--gray-light);
            padding: 1.5rem;
            border-radius: 8px;
        }

        .gradient-generator__color-controls {
            background-color: var(--gray-light);
            padding: 1.5rem;
            border-radius: 8px;
        }

        .gradient-generator__control-group {
            margin-bottom: 1.5rem;
        }

        .gradient-generator__control-label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--gray-dark);
            font-weight: 600;
        }

        .gradient-generator__color-stops {
            margin-top: 1rem;
        }

        .gradient-generator__color-stop {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .gradient-generator__color-input {
            width: 50px;
            height: 30px;
            margin-right: 0.5rem;
            border: 1px solid var(--gray-medium);
            border-radius: 4px;
            cursor: pointer;
        }

        .gradient-generator__color-slider {
            flex-grow: 1;
            margin-right: 0.5rem;
        }

        .gradient-generator__color-percent {
            width: 40px;
            text-align: center;
        }

        .gradient-generator__remove-color {
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 4px;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin-left: 0.5rem;
            transition: background-color 0.2s;
        }

        .gradient-generator__remove-color:hover {
            background-color: #b01030;
        }

        .gradient-generator__add-color {
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 4px;
            padding: 0.5rem 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 1rem;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        .gradient-generator__add-color:hover {
            background-color: #b01030;
        }

        .gradient-generator__angle-control {
            width: 100%;
        }

        .gradient-generator__css-output {
            width: 100%;
            min-height: 100px;
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid var(--gray-medium);
            font-family: monospace;
            resize: vertical;
            background-color: var(--gray-light);
        }

        .gradient-generator__copy-btn {
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 4px;
            padding: 0.75rem 1.5rem;
            cursor: pointer;
            font-weight: 600;
            margin-top: 1rem;
            display: block;
            width: 100%;
            transition: background-color 0.2s;
        }

        .gradient-generator__copy-btn:hover {
            background-color: #b01030;
        }

        .gradient-generator__radio-group {
            display: flex;
            gap: 1rem;
        }

        .gradient-generator__radio-option {
            display: flex;
            align-items: center;
        }

        .gradient-generator__radio-input {
            margin-right: 0.5rem;
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Gradient Generator Tool - Create Beautiful CSS Gradients for Free!</h1>
        <p>Design custom linear and radial gradients with multiple color stops, perfect for website backgrounds, buttons,
            and UI elements. Export ready-to-use CSS code instantly!</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free Online Gradient Generator</h1>
                <p>Our powerful tool helps you create professional CSS gradients with complete control over colors,
                    positions, and gradient types. Essential for modern web design.</p>

                <h5>Key Features:</h5>
                <ul>
                    <li>Create both linear and radial gradients</li>
                    <li>Add unlimited color stops with precise positioning</li>
                    <li>Adjust gradient angle for linear gradients</li>
                    <li>Real-time preview of your gradient</li>
                    <li>Copy CSS code with one click</li>
                    <li>100% free with no installation required</li>
                </ul>

                <h5>Example Usage:</h5>
                <ul>
                    <li><strong>Website Backgrounds:</strong>
                        <p>Create smooth gradient backgrounds for headers and sections</p>
                    </li>
                    <li><strong>UI Elements:</strong>
                        <p>Design gradient buttons, cards, and other interactive elements</p>
                    </li>
                    <li><strong>Brand Colors:</strong>
                        <p>Combine brand colors into professional gradients</p>
                    </li>
                </ul>

                <p>Our Gradient Generator is an essential tool for web designers, UI/UX designers, front-end developers, and
                    digital artists.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/ColorTools/gradient-generator/banner.png') }}" alt="Gradient Generator Tool Banner"
                    class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Gradient Generator Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/click-now.png') }}" />
                        </div>
                        <h5>1. Choose Type </h5>
                        <p>Select between Linear or Radial gradient.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/enter.png') }}" />
                        </div>
                        <h5>2. Add Colors</h5>
                        <p>Click "+ Add Color" to insert stops and adjust colors/positions.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/setting.png') }}" />
                        </div>
                        <h5>3. Customize </h5>
                        <p>Set angle (for linear) and tweak color stops as needed.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/copy.png') }}" />
                        </div>
                        <h5>4. Copy CSS</h5>
                        <p>Click "Copy CSS" to use the generated code in your project.</p>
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
                        <h1 class="tool-title text-danger">Gradient Generator Tool</h1>
                        <p class="tool-subtitle">Create beautiful CSS gradients with ease</p>
                    </div>

                    <div class="gradient-generator">

                        <div class="gradient-generator__preview" id="gradientPreview"></div>

                        <div class="gradient-generator__controls">
                            <div class="gradient-generator__type-controls">
                                <div class="gradient-generator__control-group">
                                    <label class="gradient-generator__control-label">Gradient Type</label>
                                    <div class="gradient-generator__radio-group">
                                        <label class="gradient-generator__radio-option">
                                            <input type="radio" name="gradientType" value="linear" checked
                                                class="gradient-generator__radio-input">
                                            Linear
                                        </label>
                                        <label class="gradient-generator__radio-option">
                                            <input type="radio" name="gradientType" value="radial"
                                                class="gradient-generator__radio-input">
                                            Radial
                                        </label>
                                    </div>
                                </div>

                                <div class="gradient-generator__control-group" id="angleControl">
                                    <label class="gradient-generator__control-label">Angle/Direction</label>
                                    <input type="range" min="0" max="360" value="90"
                                        class="gradient-generator__angle-control" id="gradientAngle">
                                    <div style="text-align: center; margin-top: 0.5rem;">
                                        <span id="angleValue">90deg</span>
                                    </div>
                                </div>
                            </div>

                            <div class="gradient-generator__color-controls">
                                <label class="gradient-generator__control-label">Color Stops</label>
                                <div class="gradient-generator__color-stops" id="colorStops">
                                    <!-- Color stops will be added here dynamically -->
                                </div>
                                <button class="gradient-generator__add-color" id="addColor">+ Add Color</button>
                            </div>
                        </div>

                        <div class="gradient-generator__control-group">
                            <label class="gradient-generator__control-label">CSS Code</label>
                            <textarea class="gradient-generator__css-output" id="cssOutput" readonly></textarea>
                            <button class="gradient-generator__copy-btn" id="copyBtn">🧾 Copy CSS</button>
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
                <span class="sub-title">Gradient Generator Tool FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/ColorTools/gradient-generator/faq.jpg') }}" alt="Gradient Generator Tool FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Gradient Generator</h2>
                    <p>Below are some common questions about using our online gradient generator tool.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What types of gradients can I create?
                                </a>
                                <p class="accordion-content show">You can create both linear and radial gradients with
                                    custom angles and color distributions.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How many color stops can I add?
                                </a>
                                <p class="accordion-content">You can add unlimited color stops to create complex gradients
                                    with smooth transitions.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I adjust the gradient angle?
                                </a>
                                <p class="accordion-content">Yes, for linear gradients you can set any angle from 0 to 360
                                    degrees.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Does this tool work on mobile devices?
                                </a>
                                <p class="accordion-content">Yes, our gradient generator is fully responsive and works on
                                    all devices.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I save my gradient designs?
                                </a>
                                <p class="accordion-content">You can copy the CSS code to use in your projects or bookmark
                                    the page with your settings.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the Gradient Generator completely free?
                                </a>
                                <p class="accordion-content">Yes, our Gradient Generator is 100% free with no limitations
                                    or hidden costs.</p>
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
            // DOM elements
            const gradientPreview = document.getElementById('gradientPreview');
            const colorStopsContainer = document.getElementById('colorStops');
            const addColorBtn = document.getElementById('addColor');
            const gradientTypeRadios = document.querySelectorAll('input[name="gradientType"]');
            const gradientAngle = document.getElementById('gradientAngle');
            const angleValue = document.getElementById('angleValue');
            const cssOutput = document.getElementById('cssOutput');
            const copyBtn = document.getElementById('copyBtn');

            // Initial colors
            let colorStops = [{
                    color: '#dc133b',
                    position: 0
                },
                {
                    color: '#ffffff',
                    position: 100
                }
            ];

            // Initialize the gradient generator
            function init() {
                renderColorStops();
                updateGradient();
                updateAngleValue();
            }

            // Render color stops
            function renderColorStops() {
                colorStopsContainer.innerHTML = '';

                colorStops.forEach((stop, index) => {
                    const colorStopElement = document.createElement('div');
                    colorStopElement.className = 'gradient-generator__color-stop';

                    const removeButton = index > 0 && index < colorStops.length - 1 ?
                        `<button class="gradient-generator__remove-color" data-index="${index}">×</button>` :
                        '';

                    colorStopElement.innerHTML = `
                        <input type="color" class="gradient-generator__color-input" value="${stop.color}" data-index="${index}">
                        <input type="range" min="0" max="100" value="${stop.position}" class="gradient-generator__color-slider" data-index="${index}">
                        <span class="gradient-generator__color-percent">${stop.position}%</span>
                        ${removeButton}
                    `;

                    colorStopsContainer.appendChild(colorStopElement);
                });

                // Add event listeners to the new elements
                document.querySelectorAll('.gradient-generator__color-input').forEach(input => {
                    input.addEventListener('input', handleColorChange);
                });

                document.querySelectorAll('.gradient-generator__color-slider').forEach(slider => {
                    slider.addEventListener('input', handlePositionChange);
                });

                document.querySelectorAll('.gradient-generator__remove-color').forEach(btn => {
                    btn.addEventListener('click', handleRemoveColor);
                });
            }

            // Update gradient preview
            function updateGradient() {
                const gradientType = document.querySelector('input[name="gradientType"]:checked').value;
                let gradientCSS;

                if (gradientType === 'linear') {
                    const angle = gradientAngle.value;
                    gradientCSS =
                        `linear-gradient(${angle}deg, ${colorStops.map(stop => `${stop.color} ${stop.position}%`).join(', ')})`;
                } else {
                    gradientCSS =
                        `radial-gradient(circle, ${colorStops.map(stop => `${stop.color} ${stop.position}%`).join(', ')})`;
                }

                gradientPreview.style.background = gradientCSS;
                cssOutput.value = `background: ${gradientCSS};`;
            }

            // Update angle value display
            function updateAngleValue() {
                angleValue.textContent = `${gradientAngle.value}deg`;
            }

            // Event handlers
            function handleColorChange(e) {
                const index = parseInt(e.target.dataset.index);
                colorStops[index].color = e.target.value;
                updateGradient();
            }

            function handlePositionChange(e) {
                const index = parseInt(e.target.dataset.index);
                const newPosition = parseInt(e.target.value);

                // Ensure positions are in order
                if (index > 0 && newPosition <= colorStops[index - 1].position) {
                    e.target.value = colorStops[index - 1].position + 1;
                    colorStops[index].position = colorStops[index - 1].position + 1;
                } else if (index < colorStops.length - 1 && newPosition >= colorStops[index + 1].position) {
                    e.target.value = colorStops[index + 1].position - 1;
                    colorStops[index].position = colorStops[index + 1].position - 1;
                } else {
                    colorStops[index].position = newPosition;
                }

                // Update the percentage display
                const percentSpan = e.target.nextElementSibling;
                percentSpan.textContent = `${colorStops[index].position}%`;

                updateGradient();
            }

            function handleRemoveColor(e) {
                const index = parseInt(e.target.dataset.index);
                if (index > 0 && index < colorStops.length - 1) {
                    colorStops.splice(index, 1);
                    renderColorStops();
                    updateGradient();
                }
            }

            function handleAddColor() {
                // Find a position in the middle (between the last two stops)
                if (colorStops.length >= 2) {
                    const lastPosition = colorStops[colorStops.length - 1].position;
                    const prevPosition = colorStops[colorStops.length - 2].position;
                    const newPosition = Math.floor((prevPosition + lastPosition) / 2);

                    // Add a new color in the middle
                    const newColor = getIntermediateColor(
                        colorStops[colorStops.length - 2].color,
                        colorStops[colorStops.length - 1].color,
                        0.5
                    );

                    colorStops.splice(colorStops.length - 1, 0, {
                        color: newColor,
                        position: newPosition
                    });

                    renderColorStops();
                    updateGradient();
                }
            }

            // Helper function to calculate intermediate color
            function getIntermediateColor(color1, color2, ratio) {
                const r1 = parseInt(color1.substring(1, 3), 16);
                const g1 = parseInt(color1.substring(3, 5), 16);
                const b1 = parseInt(color1.substring(5, 7), 16);

                const r2 = parseInt(color2.substring(1, 3), 16);
                const g2 = parseInt(color2.substring(3, 5), 16);
                const b2 = parseInt(color2.substring(5, 7), 16);

                const r = Math.round(r1 + (r2 - r1) * ratio);
                const g = Math.round(g1 + (g2 - g1) * ratio);
                const b = Math.round(b1 + (b2 - b1) * ratio);

                return `#${((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1)}`;
            }

            // Add event listeners
            addColorBtn.addEventListener('click', handleAddColor);

            gradientTypeRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    document.getElementById('angleControl').style.display =
                        this.value === 'linear' ? 'block' : 'none';
                    updateGradient();
                });
            });

            gradientAngle.addEventListener('input', function() {
                updateAngleValue();
                updateGradient();
            });

            copyBtn.addEventListener('click', function() {
                cssOutput.select();
                document.execCommand('copy');

                // Visual feedback
                const originalText = copyBtn.textContent;
                copyBtn.textContent = 'Copied!';
                setTimeout(() => {
                    copyBtn.textContent = originalText;
                }, 2000);
            });

            // Initialize
            init();
        });
    </script>
@endpush

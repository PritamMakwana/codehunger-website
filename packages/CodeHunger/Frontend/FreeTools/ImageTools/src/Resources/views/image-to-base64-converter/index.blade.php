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

        .converter-container {
            background-color: #FFFFFF;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .upload-section {
            border: 2px dashed #6c757d;
            border-radius: 8px;
            padding: 40px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .upload-section:hover {
            border-color: #4361ee;
            background-color: rgba(67, 97, 238, 0.05);
        }

        .upload-section.active {
            border-color: #4361ee;
            background-color: rgba(67, 97, 238, 0.05);
        }

        .upload-icon {
            font-size: 48px;
            color: #4361ee;
            margin-bottom: 15px;
        }

        .upload-text {
            margin-bottom: 15px;
        }

        .preview-section {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .preview-row {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .preview-col {
            flex: 1;
            min-width: 250px;
        }

        .image-preview {
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e9ecef;
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200px;
        }

        .image-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .result-section {
            position: relative;
        }

        #base64Result {
            width: 100%;
            height: 200px;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            font-family: monospace;
            resize: none;
            background-color: #f8f9fa;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .file-info {
            margin-top: 15px;
            font-size: 14px;
            color: #6c757d;
        }

        .hidden {
            display: none;
        }

        .loading {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(255, 255, 255, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 8px;
            z-index: 10;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(67, 97, 238, 0.2);
            border-radius: 50%;
            border-top-color: #4361ee;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }

            .preview-row {
                flex-direction: column;
            }
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Effortlessly Convert Images with Our Image to Base64 Converter!</h1>
        <p>Need a quick way to convert images to Base64? Our free online tool makes it easy to encode images for web use,
            data storage, or embedding in HTML/CSS. Just upload and convert instantly!</p>
    </div>
    @include('components.ads.default_tools_ads')
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free Image to Base64 Converter Tool</h1>
                <p>This tool allows you to upload images and instantly convert them into Base64 encoded strings. It's
                    perfect for embedding images directly into HTML, CSS, or JSON without the need for external hosting.</p>

                <h5>Example Usage:</h5>
                <ul>
                    <li>If a user uploads an image:</li>
                    <ul>
                        <li><strong>Input:</strong>
                            <p>Upload: logo.png</p>
                        </li>
                        <li><strong>Base64 Output:</strong>
                            <p>data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAA...</p>
                        </li>
                    </ul>
                </ul>

                <p>Our Image to Base64 Converter is a must-have tool for developers, designers, and anyone working with
                    embedded web content or data formats.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/ImageTools/ImagetoBase64ConverterTool/banner.png') }}"
                    alt="Image to Base64 Converter Banner">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')
    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Image to Base64 Converter Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/input.png') }}" />
                        </div>
                        <h5>1. Upload Image </h5>
                        <p>Drag & drop your image file into the dashed area,OR click "Select Image" to browse your files.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/ai.png') }}" />
                        </div>
                        <h5>2. Preview Conversion</h5>
                        <p>Your image will appear in the preview section.The Base64 code will generate automatically.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/share.png') }}" />
                        </div>
                        <h5>3. Copy or Download </h5>
                        <p>Click "Copy to Clipboard" for immediate use.OR "Download as Text" to save the Base64 code.</p>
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
                        <h1 class="tool-title">Image to Base64 Converter</h1>
                        <p class="tool-subtitle">Convert images to Base64 format instantly for use in web development</p>
                    </div>

                    <div class="converter-container">
                        <div class="upload-section" id="dropArea">
                            <div class="upload-icon">📁</div>
                            <h3 class="upload-text">⬆️ Drag & Drop your image here</h3>
                            <p>or</p>
                            <input type="file" id="fileInput" accept="image/*" class="hidden">
                            <button class="btn btn-danger" id="selectFileBtn">🖼️ Select Image</button>
                            <div class="file-info hidden" id="fileInfo"></div>
                        </div>

                        <div class="preview-section hidden" id="previewSection">
                            <div class="preview-row">
                                <div class="preview-col ms-1">
                                    <h3>Image Preview</h3>
                                    <div class="image-preview">
                                        <img id="imagePreview" src="" alt="Preview">
                                    </div>
                                </div>
                                <div class="preview-col me-1">
                                    <h3>Base64 Result</h3>
                                    <div class="result-section">
                                        <textarea id="base64Result" readonly placeholder="Base64 code will appear here..."></textarea>
                                        <div class="action-buttons mb-1">
                                            <button class="btn btn-success" id="copyBtn">📋 Copy to Clipboard</button>
                                            <button class="btn btn-info text-light" id="downloadBtn">⬇️ Download as
                                                Text</button>
                                            <button class="btn btn-danger" id="clearBtn">🗑️ Clear All</button>
                                        </div>
                                    </div>
                                </div>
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
                <span class="sub-title">Image to Base64 Converter FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/ImageTools/ImagetoBase64ConverterTool/faq.png') }}"
                        alt="Image to Base64 Converter FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About Image to Base64 Converter</h2>
                    <p>Below are some common questions users have about our Image to Base64 Converter tool. These answers
                        will help you understand how to use it efficiently and effectively.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What is an Image to Base64 Converter?
                                </a>
                                <p class="accordion-content show">An Image to Base64 Converter is a tool that transforms
                                    image files into Base64-encoded strings, which can be embedded directly into code or
                                    used in data formats.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How does the Image to Base64 Converter work?
                                </a>
                                <p class="accordion-content">You simply upload an image file, and the tool instantly
                                    encodes it into a Base64 string using standard encoding algorithms.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the Image to Base64 Converter free to use?
                                </a>
                                <p class="accordion-content">Yes, our tool is completely free and available for unlimited
                                    use without any sign-up or subscription.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What file formats are supported?
                                </a>
                                <p class="accordion-content">The converter supports common image formats like JPG, PNG,
                                    GIF, and WebP. Simply upload your file and get the Base64 output instantly.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I decode Base64 back to an image?
                                </a>
                                <p class="accordion-content">Currently, this tool focuses on encoding. For decoding Base64
                                    back to image format, we recommend using a Base64 Decoder tool or code snippet on your
                                    platform of choice.</p>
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
    @include('image-tools::image-to-base64-converter.schema-js')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('fileInput');
            const selectFileBtn = document.getElementById('selectFileBtn');
            const dropArea = document.getElementById('dropArea');
            const imagePreview = document.getElementById('imagePreview');
            const base64Result = document.getElementById('base64Result');
            const copyBtn = document.getElementById('copyBtn');
            const downloadBtn = document.getElementById('downloadBtn');
            const clearBtn = document.getElementById('clearBtn');
            const previewSection = document.getElementById('previewSection');
            const fileInfo = document.getElementById('fileInfo');

            // Handle file selection via button
            selectFileBtn.addEventListener('click', () => fileInput.click());

            // Handle file input change
            fileInput.addEventListener('change', handleFiles);

            // Handle drag and drop
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropArea.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                dropArea.addEventListener(eventName, highlight, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropArea.addEventListener(eventName, unhighlight, false);
            });

            function highlight() {
                dropArea.classList.add('active');
            }

            function unhighlight() {
                dropArea.classList.remove('active');
            }

            dropArea.addEventListener('drop', handleDrop, false);

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                if (files.length) {
                    fileInput.files = files;
                    handleFiles();
                }
            }

            // Process selected files
            function handleFiles() {
                const file = fileInput.files[0];
                if (!file || !file.type.match('image.*')) {
                    alert('Please select an image file.');
                    return;
                }

                // Show file info
                fileInfo.textContent = `File: ${file.name} (${formatFileSize(file.size)})`;
                fileInfo.classList.remove('hidden');

                // Show loading state
                const loadingDiv = document.createElement('div');
                loadingDiv.className = 'loading';
                loadingDiv.innerHTML = '<div class="spinner"></div>';
                dropArea.appendChild(loadingDiv);

                // Preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;

                    // Convert to Base64
                    convertToBase64(file);

                    // Remove loading
                    dropArea.removeChild(loadingDiv);

                    // Show preview section
                    previewSection.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }

            // Convert image to Base64
            function convertToBase64(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    base64Result.value = e.target.result;
                };
                reader.onerror = function(error) {
                    console.error('Error converting image: ', error);
                    alert('Error converting image. Please try another file.');
                };
                reader.readAsDataURL(file);
            }

            // Copy to clipboard
            copyBtn.addEventListener('click', function() {
                base64Result.select();
                document.execCommand('copy');

                // Visual feedback
                const originalText = copyBtn.textContent;
                copyBtn.textContent = 'Copied!';
                copyBtn.style.backgroundColor = '#28a745';
                setTimeout(() => {
                    copyBtn.textContent = originalText;
                    copyBtn.style.backgroundColor = '';
                }, 2000);
            });

            // Download as text file
            downloadBtn.addEventListener('click', function() {
                if (!base64Result.value) return;

                const blob = new Blob([base64Result.value], {
                    type: 'text/plain'
                });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'image_base64.txt';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            });

            // Clear all
            clearBtn.addEventListener('click', function() {
                fileInput.value = '';
                imagePreview.src = '';
                base64Result.value = '';
                previewSection.classList.add('hidden');
                fileInfo.classList.add('hidden');
                fileInfo.textContent = '';
            });

            // Helper function to format file size
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }
        });
    </script>
@endpush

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
        }

        .upload-area {
            border: 2px dashed #ccc;
            border-radius: 10px;
            padding: 40px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 30px;
            position: relative;
            background-color: #f8f9fa;
        }

        .upload-area:hover {
            border-color: #4361ee;
            background-color: rgba(67, 97, 238, 0.05);
        }

        .upload-area.active {
            border-color: #4cc9f0;
            background-color: rgba(76, 201, 240, 0.05);
        }

        .upload-icon {
            font-size: 50px;
            color: #4361ee;
            margin-bottom: 15px;
        }

        .upload-text {
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .file-input {
            display: none;
        }

        .options {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .option-group {
            margin-bottom: 15px;
        }

        input[type="range"],
        select {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        .range-value {
            display: inline-block;
            margin-left: 10px;
            font-weight: bold;
            color: #4361ee;
        }

        .preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .preview-box {
            flex: 1;
            min-width: 250px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .preview-title {
            background: #212529;
            color: white;
            padding: 10px;
            text-align: center;
            font-weight: 500;
        }

        .preview-image {
            width: 100%;
            height: 200px;
            object-fit: contain;
            background: #f8f9fa;
            display: block;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .file-info {
            margin-top: 15px;
            font-size: 0.9rem;
            color: #666;
        }

        .loading {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            z-index: 10;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #4361ee;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 15px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .error-message {
            color: #f72585;
            margin-top: 10px;
            text-align: center;
            font-weight: 500;
        }

        @media (max-width: 600px) {

            .actions {
                flex-direction: column;
            }
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Convert PNG to JPG Instantly with Our Free Online Tool!</h1>
        <p>Need to convert PNG images to JPG format quickly? Our free online converter makes it easy to reduce file sizes
            while maintaining quality. Perfect for web use, email attachments, or social media sharing!</p>
    </div>
    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free PNG to JPG Converter Tool</h1>
                <p>This tool allows you to upload PNG images and convert them to high-quality JPG format instantly. JPG
                    files are ideal for photographs and web graphics with smaller file sizes.</p>

                <h5>Key Benefits:</h5>
                <ul>
                    <li>Reduces image file size significantly</li>
                    <li>Maintains excellent visual quality</li>
                    <li>Works with transparent backgrounds (converts to white)</li>
                    <li>No software installation required</li>
                    <li>100% free with no watermarks</li>
                </ul>

                <h5>Example Usage:</h5>
                <ul>
                    <li>If a user uploads an image:</li>
                    <ul>
                        <li><strong>Input:</strong>
                            <p>Upload: logo.png</p>
                        </li>
                        <li><strong>Output:</strong>
                            <p>Download: logo.jpg</p>
                        </li>
                    </ul>
                </ul>

                <p>Our PNG to JPG Converter is essential for photographers, web designers, social media managers, and anyone
                    needing to optimize images for faster loading.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/ImageTools/PNGtoJPGConverterTool/banner.svg') }}"
                    alt="PNG to JPG Converter Banner" class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')

    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the PNG to JPG Converter Tool</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/upload.png') }}" />
                        </div>
                        <h5>1. Upload Files </h5>
                        <p>Click "Browse Files" or drag & drop PNG images into the upload area.Supports multiple files (up
                            to 10 at once)</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/setting.png') }}" />
                        </div>
                        <h5>2. Adjust Settings (Optional)</h5>
                        <p>Set image quality (1-100%).Choose output format (JPG or WEBP)</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/convert.png') }}" />
                        </div>
                        <h5>3. Convert</h5>
                        <p>Click "Convert All" to process your images.View previews of original vs. converted files</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/downloads.png') }}" />
                        </div>
                        <h5>4. Download</h5>
                        <p>Download individual files or click "Download All".Use "Reset" to start over with new files</p>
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
                        <h1 class="tool-title">PNG to JPG Converter</h1>
                        <p class="tool-subtitle">Convert your PNG images to JPG format quickly and easily for better
                            compatibility and smaller file sizes.</p>
                    </div>

                    <div class="converter-container">
                        <div class="upload-area" id="uploadArea">
                            <div class="upload-icon">📁</div>
                            <h3 class="upload-text">⬆️ Drag & Drop your PNG files here</h3>
                            <p>or</p>
                            <button class="btn btn-danger">🖼️ Browse Files</button>
                            <input type="file" id="fileInput" class="file-input" accept="image/png" multiple>
                            <div class="loading" id="loadingIndicator" style="display: none;">
                                <div class="spinner"></div>
                                <p>Converting images...</p>
                            </div>
                        </div>

                        <div class="error-message" id="errorMessage"></div>

                        <div class="file-info" id="fileInfo"></div>

                        <div class="options" id="optionsPanel" style="display: none;">
                            <h3>Conversion Options</h3>
                            <div class="option-group">
                                <label for="quality">Quality: <span id="qualityValue"
                                        class="range-value">85</span>%</label>
                                <input type="range" id="quality" min="1" max="100" value="85">
                            </div>
                            <div class="option-group">
                                <label for="outputFormat">Output Format</label>
                                <select id="outputFormat">
                                    <option value="jpg">JPG</option>
                                    <option value="webp">WEBP</option>
                                </select>
                            </div>
                        </div>

                        <div class="preview-container" id="previewContainer"></div>

                        <div class="actions" id="actionButtons" style="display: none;">
                            <button class="btn btn-warning mb-2 text-light" id="convertBtn">🔄 Convert All</button>
                            <button class="btn btn-success mb-2" id="downloadAllBtn" style="display: none;">⏬ Download
                                All</button>
                            <button class="btn btn-info mb-2 text-light" id="resetBtn">🗑️ Reset</button>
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
                <span class="sub-title">PNG to JPG Converter FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/ImageTools/PNGtoJPGConverterTool/faq.png') }}"
                        alt="PNG to JPG Converter FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>Frequently Asked Questions About PNG to JPG Converter</h2>
                    <p>Below are some common questions about converting PNG images to JPG format. These answers will help
                        you understand the conversion process and how to get the best results.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Why should I convert PNG to JPG?
                                </a>
                                <p class="accordion-content show">JPG format typically offers smaller file sizes than PNG,
                                    making it better for web use, email attachments, and storage. JPG is ideal for
                                    photographs, while PNG is better for graphics with transparency.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Will converting PNG to JPG reduce quality?
                                </a>
                                <p class="accordion-content">JPG uses lossy compression, so some quality reduction is
                                    expected. However, our converter optimizes the compression to maintain excellent visual
                                    quality while significantly reducing file size.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the PNG to JPG Converter free to use?
                                </a>
                                <p class="accordion-content">Yes, our tool is completely free with no watermarks, sign-ups,
                                    or hidden charges. Convert as many images as you need.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What happens to transparent backgrounds?
                                </a>
                                <p class="accordion-content">JPG doesn't support transparency. When converting from PNG,
                                    transparent areas will become white by default in the resulting JPG image.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I adjust the JPG quality?
                                </a>
                                <p class="accordion-content">Yes, our converter allows you to select the compression level
                                    (quality) before converting. Higher quality means larger files, while lower quality
                                    means smaller files.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is there a file size limit?
                                </a>
                                <p class="accordion-content">You can convert PNG files up to 10MB in size. For larger
                                    files, we recommend resizing or compressing them first for optimal results.</p>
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
    @include('image-tools::png-to-jpg-converter.schema-js')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM Elements
            const uploadArea = document.getElementById('uploadArea');
            const fileInput = document.getElementById('fileInput');
            const optionsPanel = document.getElementById('optionsPanel');
            const previewContainer = document.getElementById('previewContainer');
            const actionButtons = document.getElementById('actionButtons');
            const convertBtn = document.getElementById('convertBtn');
            const downloadAllBtn = document.getElementById('downloadAllBtn');
            const resetBtn = document.getElementById('resetBtn');
            const qualitySlider = document.getElementById('quality');
            const qualityValue = document.getElementById('qualityValue');
            const outputFormat = document.getElementById('outputFormat');
            const fileInfo = document.getElementById('fileInfo');
            const errorMessage = document.getElementById('errorMessage');
            const loadingIndicator = document.getElementById('loadingIndicator');

            // Variables
            let files = [];
            let convertedImages = [];

            // Event Listeners
            uploadArea.addEventListener('click', () => fileInput.click());
            fileInput.addEventListener('change', handleFileSelect);
            uploadArea.addEventListener('dragover', handleDragOver);
            uploadArea.addEventListener('dragleave', handleDragLeave);
            uploadArea.addEventListener('drop', handleDrop);
            qualitySlider.addEventListener('input', updateQualityValue);
            convertBtn.addEventListener('click', convertAllImages);
            downloadAllBtn.addEventListener('click', downloadAllImages);
            resetBtn.addEventListener('click', resetConverter);

            // Functions
            function handleFileSelect(e) {
                const selectedFiles = e.target.files;
                if (selectedFiles.length > 0) {
                    processFiles(selectedFiles);
                }
            }

            function handleDragOver(e) {
                e.preventDefault();
                e.stopPropagation();
                uploadArea.classList.add('active');
            }

            function handleDragLeave(e) {
                e.preventDefault();
                e.stopPropagation();
                uploadArea.classList.remove('active');
            }

            function handleDrop(e) {
                e.preventDefault();
                e.stopPropagation();
                uploadArea.classList.remove('active');

                const droppedFiles = e.dataTransfer.files;
                if (droppedFiles.length > 0) {
                    processFiles(droppedFiles);
                }
            }

            function processFiles(fileList) {
                files = [];
                convertedImages = [];
                previewContainer.innerHTML = '';
                errorMessage.textContent = '';

                // Filter only PNG files
                const pngFiles = Array.from(fileList).filter(file => file.type === 'image/png');

                if (pngFiles.length === 0) {
                    errorMessage.textContent = 'Please select PNG files only.';
                    return;
                }

                if (pngFiles.length > 10) {
                    errorMessage.textContent = 'You can upload up to 10 files at once.';
                    return;
                }

                files = pngFiles;
                updateFileInfo();
                showOptionsPanel();
                showActionButtons();
                createPreviews();
            }

            function updateFileInfo() {
                const totalSize = files.reduce((sum, file) => sum + file.size, 0);
                const sizeInMB = (totalSize / (1024 * 1024)).toFixed(2);

                fileInfo.innerHTML = `
                    <strong>${files.length} file(s) selected</strong> |
                    Total size: ${sizeInMB} MB
                `;
            }

            function showOptionsPanel() {
                optionsPanel.style.display = 'block';
            }

            function showActionButtons() {
                actionButtons.style.display = 'flex';
                downloadAllBtn.style.display = 'none';
            }

            function updateQualityValue() {
                qualityValue.textContent = qualitySlider.value;
            }

            function createPreviews() {
                previewContainer.innerHTML = '';

                files.forEach((file, index) => {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        const previewBox = document.createElement('div');
                        previewBox.className = 'preview-box';
                        previewBox.innerHTML = `
                            <div class="preview-title">${file.name}</div>
                            <img src="${e.target.result}" alt="Preview" class="preview-image">
                        `;
                        previewContainer.appendChild(previewBox);
                    };

                    reader.readAsDataURL(file);
                });
            }

            function convertAllImages() {
                if (files.length === 0) return;

                loadingIndicator.style.display = 'flex';
                convertedImages = [];

                const quality = parseInt(qualitySlider.value) / 100;
                const format = outputFormat.value;

                let conversionsCompleted = 0;

                files.forEach((file, index) => {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        const img = new Image();

                        img.onload = function() {
                            const canvas = document.createElement('canvas');
                            canvas.width = img.width;
                            canvas.height = img.height;

                            const ctx = canvas.getContext('2d');
                            ctx.drawImage(img, 0, 0);

                            let mimeType, fileExtension;

                            if (format === 'webp') {
                                mimeType = 'image/webp';
                                fileExtension = 'webp';
                            } else {
                                mimeType = 'image/jpeg';
                                fileExtension = 'jpg';
                            }

                            canvas.toBlob(function(blob) {
                                const convertedFile = new File(
                                    [blob],
                                    file.name.replace('.png', `.${fileExtension}`), {
                                        type: mimeType
                                    }
                                );

                                convertedImages.push({
                                    originalName: file.name,
                                    file: convertedFile,
                                    url: URL.createObjectURL(blob)
                                });

                                conversionsCompleted++;

                                if (conversionsCompleted === files.length) {
                                    conversionComplete();
                                }
                            }, mimeType, quality);
                        };

                        img.src = e.target.result;
                    };

                    reader.readAsDataURL(file);
                });
            }

            function conversionComplete() {
                loadingIndicator.style.display = 'none';
                downloadAllBtn.style.display = 'inline-block';

                // Update previews to show converted images
                previewContainer.innerHTML = '';

                convertedImages.forEach((converted, index) => {
                    const previewBox = document.createElement('div');
                    previewBox.className = 'preview-box';
                    previewBox.innerHTML = `
                        <div class="preview-title">${converted.originalName} → ${converted.file.name}</div>
                        <img src="${converted.url}" alt="Converted" class="preview-image">
                        <div style="padding: 10px; text-align: center;">
                            <button class="btn btn-success" style="padding: 8px 15px; font-size: 0.9rem;"
                                onclick="downloadSingleImage(${index})">⬇️ Download</button>
                        </div>
                    `;
                    previewContainer.appendChild(previewBox);
                });
            }

            function downloadAllImages() {
                if (convertedImages.length === 0) return;

                convertedImages.forEach((converted, index) => {
                    const a = document.createElement('a');
                    a.href = converted.url;
                    a.download = converted.file.name;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);

                    // For Safari, we need to delay the downloads
                    setTimeout(() => {}, 100 * index);
                });
            }

            function resetConverter() {
                files = [];
                convertedImages = [];
                fileInput.value = '';
                previewContainer.innerHTML = '';
                optionsPanel.style.display = 'none';
                actionButtons.style.display = 'none';
                fileInfo.textContent = '';
                errorMessage.textContent = '';

                // Revoke object URLs to free memory
                convertedImages.forEach(img => {
                    URL.revokeObjectURL(img.url);
                });
            }

            // Make downloadSingleImage available globally for the inline onclick
            window.downloadSingleImage = function(index) {
                if (!convertedImages[index]) return;

                const a = document.createElement('a');
                a.href = convertedImages[index].url;
                a.download = convertedImages[index].file.name;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            };
        });
    </script>
@endpush

@extends('layouts.app')
@inject('adService', 'App\Services\AdService')

@push('styles')
    <script src="https://unpkg.com/pdf-lib/dist/pdf-lib.min.js"></script>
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
        .upload-area {
            border: 2px dashed #dc133b;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            margin: 20px 0;
            background-color: #f8fafc;
            transition: all 0.3s;
        }

        .upload-area:hover {
            background-color: #f0f7fd;
            border-color: #95a5a6;
        }

        /* File input section */
        .file-input-section {
            margin-bottom: 2rem;
            text-align: center;
        }

        .file-input-label {
            cursor: pointer;
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: #dc133b;
            color: white;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: background-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out, transform 0.2s ease-in-out;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .file-input-label:hover {
            background-color: #b0102f;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            transform: scale(1.05);
        }

        .file-input-hidden {
            display: none;
        }

        .file-name-display {
            margin-top: 0.75rem;
            font-size: 0.875rem;
            color: #6b7280;
            text-overflow: ellipsis;
            white-space: nowrap;
            overflow: hidden;
            max-width: 20rem;
            margin-left: auto;
            margin-right: auto;
        }

        /* Controls section */
        .controls-section {
            display: none;
        }

        .controls-container {
            display: flex;
            flex-direction: column;
            margin-bottom: 2rem;
        }

        @media (min-width: 768px) {
            .controls-container {
                flex-direction: row;
                align-items: center;
                justify-content: space-around;
                gap: 1.5rem;
            }
        }

        /* Preview area */
        .preview-container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .preview-label {
            color: #4b5563;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .preview-area {
            width: 12rem;
            height: 16rem;
            background-color: #f9fafb;
            border-radius: 0.5rem;
            border: 2px dashed #d1d5db;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            color: #6b7280;
            transition: transform 0.3s ease-in-out;
        }

        .preview-icon {
            height: 4rem;
            width: 4rem;
            opacity: 0.5;
            margin-bottom: 0.5rem;
            color: #dc133b;
        }

        .preview-file-name {
            font-size: 0.75rem;
            font-weight: 500;
            text-overflow: ellipsis;
            white-space: nowrap;
            overflow: hidden;
            max-width: 100%;
        }

        /* Rotation controls */
        .rotation-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .rotation-label {
            color: #4b5563;
            margin-bottom: 0.25rem;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .control-button {
            padding: 0.625rem 1.25rem;
            border-radius: 0.375rem;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            width: 10rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .rotate-button {
            background-color: #dc133b;
            color: white;
        }

        .rotate-button:hover {
            background-color: #b0102f;
        }

        .rotate-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .rotation-angle-display {
            font-size: 0.875rem;
            color: #6b7280;
            margin-top: 0.5rem;
        }

        /* Action buttons */
        .action-buttons {
            margin-top: 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 1rem;
        }

        @media (min-width: 640px) {
            .action-buttons {
                flex-direction: row;
            }
        }

        .download-button {
            background-color: #dc133b;
            color: white;
            padding: 0.75rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            width: 100%;
        }

        @media (min-width: 640px) {
            .download-button {
                width: auto;
            }
        }

        .download-button:hover {
            background-color: #b0102f;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            transform: scale(1.05);
        }

        .reset-button {
            background-color: #6b7280;
            color: white;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            width: 100%;
        }

        @media (min-width: 640px) {
            .reset-button {
                width: auto;
            }
        }

        .reset-button:hover {
            background-color: #4b5563;
        }

        .button-icon {
            height: 1.25rem;
            width: 1.25rem;
            margin-right: 0.5rem;
        }

        .download-icon {
            height: 1.5rem;
            width: 1.5rem;
            margin-right: 0.5rem;
        }

        /* Message area */
        .message-area {
            margin-top: 1.5rem;
            font-size: 0.875rem;
            text-align: center;
            min-height: 1.25em;
        }

        .message-info {
            color: #6b7280;
        }

        .message-success {
            color: #059669;
        }

        .message-error {
            color: #dc133b;
        }

        /* Footer */
        .footer {
            text-align: center;
            color: #9ca3af;
            margin-top: 2rem;
            font-size: 0.75rem;
        }

        /* Loader */
        .loader {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.6);
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 50;
            backdrop-filter: blur(4px);
        }

        .loader.show {
            display: flex;
        }

        .spinner {
            border: 4px solid rgba(0, 0, 0, 0.1);
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 50%;
            border-left-color: #dc133b;
            animation: spin 1s ease infinite;
            margin-bottom: 1rem;
        }

        .loader-message {
            color: #ffffff;
            font-size: 1.125rem;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Rotate PDF - Fix PDF Page Orientation Online</h1>
        <p>Need to rotate pages in your PDF? Our free online tool lets you adjust the orientation of any PDF file in seconds
            — no registration needed!</p>
    </div>
    @include('components.ads.default_tools_ads')

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <h1>Free Online Rotate PDF Tool</h1>
                <p>This tool lets you upload a PDF file and rotate individual pages or the entire document to the correct
                    orientation.</p>

                <h5>Key Benefits:</h5>
                <ul>
                    <li>Rotate entire PDF or specific pages</li>
                    <li>90°, 180°, or 270° rotation options</li>
                    <li>Maintain original quality and formatting</li>
                    <li>No sign-up or software installation required</li>
                    <li>100% free and secure</li>
                </ul>

                <h5>Example Usage:</h5>
                <ul>
                    <li><strong>Input:</strong>
                        <p>Upload: document.pdf (with pages in wrong orientation)</p>
                    </li>
                    <li><strong>Action:</strong>
                        <p>Select pages and rotation angle, click "Rotate"</p>
                    </li>
                    <li><strong>Output:</strong>
                        <p>Download: rotated_document.pdf (with corrected orientation)</p>
                    </li>
                </ul>

                <p>Perfect for scanned documents, photos, or any PDF files that need orientation correction.</p>
            </div>
            <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                <img src="{{ asset('assets/image/freetool/PDFTools/Rotate-PDF/banner.png') }}" alt="Rotate Pdf Banner"
                    class="img-fluid">
            </div>
        </div>
    </div>
    @include('components.ads.default_tools_ads')

    <!-- Start Steps Area -->
    <section class="featured-services-area ptb-100 pt-0">
        <div class="container">
            <div class="section-title">
                <h3>How to Use the Rotate PDF</h3>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/upload.png') }}" />
                        </div>
                        <h5>1. Upload Your PDF </h5>
                        <p>Click "Select PDF" button.Choose your PDF file from your device.The file name will appear once
                            selected.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-1 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/rotate.png') }}" />
                        </div>
                        <h5>2. Rotate Pages</h5>
                        <p>Use "Left 90°" button to rotate counter-clockwise.Use "Right 90°" button to rotate
                            clockwise.Current rotation angle is displayed below buttons.All pages will be rotated together.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/downloads.png') }}" />
                        </div>
                        <h5>3. Download Result</h5>
                        <p>Click "Download Rotated PDF" when ready.File will save with "_rotated" added to the name.Your
                            original file remains unchanged.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-12 col-md-6">
                    <div class="single-featured-box">
                        <div class="icon">
                            <img class="p-2 mb-2" style="height: 50px;"
                                src="{{ asset('assets/image/freetool/steps/clear-4.png') }}" />
                        </div>
                        <h5>4. Start Over (Optional)</h5>
                        <p>Click "Reset" to clear current file.Upload a new PDF to rotate another document.</p>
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
                        <h1 class="tool-title">Rotate PDF</h1>
                        <p class="tool-subtitle">Upload your PDF and rotate it with ease.</p>
                    </div>

                    <div id="loader" class="loader">
                        <div class="spinner"></div>
                        <p id="loaderMessage" class="loader-message">Processing...</p>
                    </div>

                    <div class="container">
                        <div id="fileInputSection" class="file-input-section">
                            <label for="pdfFile" class="file-input-label">
                                <svg xmlns="http://www.w3.org/2000/svg" class="button-icon" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                Select PDF
                            </label>
                            <input type="file" id="pdfFile" class="file-input-hidden" accept=".pdf">
                            <p id="fileNameDisplay" class="file-name-display">No file selected.</p>
                        </div>

                        <div id="controlsSection" class="controls-section">
                            <div class="controls-container">
                                <div class="preview-container">
                                    <p class="preview-label">Preview</p>
                                    <div id="previewArea" class="preview-area">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="preview-icon" viewBox="0 0 20 20"
                                            fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span id="previewFileName" class="preview-file-name">your-file.pdf</span>
                                    </div>
                                </div>

                                <div class="rotation-container">
                                    <p class="rotation-label">Rotate</p>
                                    <button id="rotateLeftBtn" class="control-button rotate-button">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="button-icon transform -scale-x-100"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                        </svg>
                                        Left 90°
                                    </button>
                                    <button id="rotateRightBtn" class="control-button rotate-button">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="button-icon" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                        </svg>
                                        Right 90°
                                    </button>
                                    <p id="rotationAngleDisplay" class="rotation-angle-display">Current Rotation: 0°</p>
                                </div>
                            </div>

                            <div class="action-buttons">
                                <button id="downloadBtn" class="control-button download-button">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="download-icon" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    Download Rotated PDF
                                </button>
                                <button id="resetBtn" class="control-button reset-button">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="button-icon" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Reset
                                </button>
                            </div>
                        </div>
                        <div id="messageArea" class="message-area message-info"></div>
                    </div>


                </div>
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')
    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Rotate PDF FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/PDFTools/Rotate-PDF/faq.jpg') }}" alt="Rotate Pdf Tool FAQ">
                </div>

                <div class="services-details-desc">
                    <h2>FAQs About PDF Rotation</h2>
                    <p>Common questions and answers to help you understand and get the most out of our Rotate PDF tool.</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is the Rotate PDF tool free?
                                </a>
                                <p class="accordion-content show">Yes, the tool is completely free and doesn't require
                                    sign-up.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I rotate specific pages only?
                                </a>
                                <p class="accordion-content">Yes, you can select individual pages to rotate while keeping
                                    others in their original orientation.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What rotation angles are available?
                                </a>
                                <p class="accordion-content">You can rotate pages by 90°, 180°, or 270° to achieve the
                                    correct orientation.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Are my files stored or shared?
                                </a>
                                <p class="accordion-content">No. All rotation operations are handled securely and
                                    temporarily. We do not store or share your files.</p>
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
    @include('pdf-tools::rotate-pdf.schema-js')

    <script>
        // Ensure pdf-lib is loaded
        const {
            PDFDocument,
            degrees
        } = PDFLib;

        // DOM Elements
        const pdfFileInput = document.getElementById('pdfFile');
        const fileNameDisplay = document.getElementById('fileNameDisplay');
        const previewFileName = document.getElementById('previewFileName');
        const controlsSection = document.getElementById('controlsSection');
        const fileInputSection = document.getElementById('fileInputSection');

        const previewArea = document.getElementById('previewArea');
        const rotateLeftBtn = document.getElementById('rotateLeftBtn');
        const rotateRightBtn = document.getElementById('rotateRightBtn');
        const rotationAngleDisplay = document.getElementById('rotationAngleDisplay');
        const downloadBtn = document.getElementById('downloadBtn');
        const resetBtn = document.getElementById('resetBtn');
        const messageArea = document.getElementById('messageArea');
        const loader = document.getElementById('loader');
        const loaderMessage = document.getElementById('loaderMessage');

        // State variables
        let pdfDoc = null; // Stores the loaded PDFDocument instance from pdf-lib
        let currentRotationAngle = 0; // Tracks the cumulative rotation applied to the preview
        let originalFileName = '';
        let originalFileArrayBuffer = null; // Store the original file buffer for re-processing if needed

        // --- Utility Functions ---
        function showLoader(message = 'Processing...') {
            loaderMessage.textContent = message;
            loader.classList.add('show');
        }

        function hideLoader() {
            loader.classList.remove('show');
        }

        function showMessage(message, type = 'info') {
            messageArea.textContent = message;
            messageArea.className = 'message-area'; // Reset classes

            if (type === 'error') {
                messageArea.classList.add('message-error');
            } else if (type === 'success') {
                messageArea.classList.add('message-success');
            } else {
                messageArea.classList.add('message-info');
            }
        }

        function updateRotationDisplay() {
            // Normalize angle to be between 0 and 359
            let displayAngle = currentRotationAngle % 360;
            if (displayAngle < 0) displayAngle += 360;

            let direction = "";
            if (displayAngle === 90) direction = " (90° CW)";
            else if (displayAngle === 180) direction = " (180°)";
            else if (displayAngle === 270) direction = " (90° CCW)";

            rotationAngleDisplay.textContent = `Current Rotation: ${displayAngle}°${direction}`;
            previewArea.style.transform = `rotate(${currentRotationAngle}deg)`;
        }

        async function loadPdf(file) {
            if (!file) return;
            originalFileName = file.name;
            fileNameDisplay.textContent = originalFileName;
            previewFileName.textContent = originalFileName;

            showLoader('Loading PDF...');
            try {
                originalFileArrayBuffer = await file.arrayBuffer();
                pdfDoc = await PDFDocument.load(originalFileArrayBuffer);

                currentRotationAngle = 0; // Reset rotation for new file
                updateRotationDisplay();

                controlsSection.style.display = 'block';
                fileInputSection.style.display = 'none'; // Hide file input after selection
                showMessage('PDF loaded successfully. Ready to rotate.', 'success');
                downloadBtn.disabled = false;
            } catch (error) {
                console.error("Error loading PDF:", error);
                showMessage('Failed to load PDF. Please select a valid PDF file.', 'error');
                resetApp(); // Reset if loading fails
            } finally {
                hideLoader();
            }
        }

        function applyRotationToPdf(degreesToRotate) {
            if (!pdfDoc) {
                showMessage('No PDF loaded.', 'error');
                return;
            }
            showLoader('Applying rotation...');
            try {
                const pages = pdfDoc.getPages();
                pages.forEach(page => {
                    // Get current page rotation and add new rotation
                    const currentAngle = page.getRotation().angle;
                    page.setRotation(degrees(currentAngle + degreesToRotate));
                });
                currentRotationAngle += degreesToRotate;
                updateRotationDisplay();
                showMessage(
                    `Rotated by ${degreesToRotate > 0 ? '+' : ''}${degreesToRotate}°. Total: ${currentRotationAngle}°`,
                    'info');
            } catch (error) {
                console.error("Error rotating PDF:", error);
                showMessage('Error applying rotation.', 'error');
            } finally {
                hideLoader();
            }
        }

        async function downloadPdf() {
            if (!pdfDoc) {
                showMessage('No PDF to download.', 'error');
                return;
            }
            showLoader('Preparing download...');
            try {
                const pdfBytes = await pdfDoc.save();
                blob = new Blob([pdfBytes], {
                    type: 'application/pdf'
                });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);

                const baseName = originalFileName.substring(0, originalFileName.lastIndexOf('.'));
                const extension = originalFileName.substring(originalFileName.lastIndexOf('.'));
                link.download = `${baseName}_rotated${extension}`;

                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                URL.revokeObjectURL(link.href); // Clean up
                showMessage('PDF downloaded successfully!', 'success');
            } catch (error) {
                console.error("Error saving or downloading PDF:", error);
                showMessage('Error preparing PDF for download.', 'error');
            } finally {
                hideLoader();
            }
        }

        function resetApp() {
            pdfFileInput.value = ''; // Clear file input
            fileNameDisplay.textContent = 'No file selected.';
            previewFileName.textContent = 'your-file.pdf';
            controlsSection.style.display = 'none';
            fileInputSection.style.display = 'block';

            pdfDoc = null;
            originalFileArrayBuffer = null;
            originalFileName = '';
            currentRotationAngle = 0;
            updateRotationDisplay();
            previewArea.style.transform = 'rotate(0deg)'; // Reset preview visual rotation
            downloadBtn.disabled = true;
            showMessage('Tool reset. Select a new PDF.', 'info');
        }

        // --- Event Listeners ---
        pdfFileInput.addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (file && file.type === "application/pdf") {
                loadPdf(file);
            } else if (file) {
                showMessage('Please select a valid PDF file (.pdf).', 'error');
                pdfFileInput.value = ''; // Clear invalid selection
            }
        });

        rotateLeftBtn.addEventListener('click', () => {
            applyRotationToPdf(-90);
        });

        rotateRightBtn.addEventListener('click', () => {
            applyRotationToPdf(90);
        });

        downloadBtn.addEventListener('click', () => {
            downloadPdf();
        });

        resetBtn.addEventListener('click', () => {
            resetApp();
        });

        // Initial setup
        downloadBtn.disabled = true;
        showMessage('Select a PDF file to begin.', 'info');
    </script>
@endpush

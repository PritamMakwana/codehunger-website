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

         .resizer-container {
             display: flex;
             flex-direction: column;
             gap: 2rem;
             border-radius: 8px;
             box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
             padding: 2rem;
             background-color: #FFFFFF;
         }

         .upload-section {
             width: 100%;
         }

         .drop-area {
             border: 2px dashed #ccc;
             border-radius: 8px;
             padding: 3rem 2rem;
             text-align: center;
             cursor: pointer;
             transition: all 0.3s ease;
         }

         .drop-area:hover {
             border-color: #dc133b;
             background-color: rgba(67, 97, 238, 0.05);
         }

         .drop-area i {
             font-size: 3rem;
             color: #dc133b;
             margin-bottom: 1rem;
         }

         .drop-area h3 {
             margin-bottom: 0.5rem;
             color: #212529;
         }

         .drop-area p {
             margin: 0.5rem 0;
             color: #666;
         }

         .controls-section {
             display: flex;
             flex-direction: column;
             gap: 2rem;
         }

         .preview-container {
             display: flex;
             flex-direction: column;
             gap: 1.5rem;
         }

         .image-container {
             position: relative;
             width: 100%;
             height: 300px;
             border: 1px solid #eee;
             border-radius: 8px;
             overflow: hidden;
             display: flex;
             align-items: center;
             justify-content: center;
             background-color: #f9f9f9;
         }

         .image-container img {
             max-width: 100%;
             max-height: 100%;
             object-fit: contain;
             display: none;
         }

         .no-image {
             display: flex;
             flex-direction: column;
             align-items: center;
             justify-content: center;
             color: #999;
         }

         .no-image i {
             font-size: 3rem;
             margin-bottom: 1rem;
         }

         .image-info {
             display: flex;
             flex-wrap: wrap;
             gap: 1rem;
             font-size: 0.9rem;
         }

         .image-info p {
             display: flex;
             gap: 0.5rem;
         }

         .image-info span:first-child {
             font-weight: 600;
             color: #212529;
         }

         .resize-options {
             display: grid;
             grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
             gap: 1.5rem;
         }

         .option-group {
             display: flex;
             flex-direction: column;
             gap: 0.5rem;
             align-items: flex-start;
         }

         .option-group label {
             font-weight: 500;
             color: #212529;
         }

         .option-group input[type="number"],
         .option-group select {
             padding: 0.75rem;
             border: 1px solid #ddd;
             border-radius: 8px;
             font-size: 1rem;
             transition: all 0.3s ease;
         }

         .option-group input[type="number"]:focus,
         .option-group select:focus {
             outline: none;
             border-color: #dc133b;
             box-shadow: 0 0 0 2px rgba(238, 67, 67, 0.2);
         }

         .option-group input[type="range"] {
             width: 100%;
             margin-top: 0.5rem;
         }

         .option-group input[type="checkbox"] {
             width: 18px;
             height: 18px;
             accent-color: #dc133b;
         }

         .action-buttons {
             display: flex;
             flex-wrap: wrap;
             gap: 1rem;
             margin-top: 1rem;
         }

         .btn-ui {
             padding: 0.75rem 1.5rem;
             border: none;
             border-radius: 8px;
             font-size: 1rem;
             font-weight: 500;
             cursor: pointer;
             transition: all 0.3s ease;
             display: inline-flex;
             align-items: center;
             justify-content: center;
             gap: 0.5rem;
         }

         .btn-ui.primary {
             background-color: #dc133b;
             color: white;
         }

         .btn-ui.primary:hover {
             background-color: #dc13137f;
         }

         .btn-ui.secondary {
             background-color: white;
             color: #dc133b;
             border: 1px solid #dc133b;
         }

         .btn-ui.secondary:hover {
             background-color: rgba(67, 97, 238, 0.1);
         }

         .btn-ui:disabled {
             opacity: 0.6;
             cursor: not-allowed;
         }

         .toast {
             position: fixed;
             bottom: 20px;
             left: 50%;
             transform: translateX(-50%);
             background-color: #212529;
             color: white;
             padding: 1rem 2rem;
             border-radius: 8px;
             box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
             opacity: 0;
             transition: all 0.3s ease;
             z-index: 1000;
         }

         .toast.show {
             opacity: 1;
         }

         @media (max-width: 768px) {
             .resizer-container {
                 padding: 1.5rem;
             }

             .resize-options {
                 grid-template-columns: 1fr;
             }

             .action-buttons {
                 flex-direction: column;
             }

             .btn {
                 width: 100%;
             }
         }
     </style>
 @endpush
 @section('content')
     @include('layouts.title')

     <div class="section-title mt-3">
         <h1>Image Resizer - Resize Your Images Online for Free - Adjust Image Dimensions Easily!</h1>
         <p>Need to change the size of your images quickly? Our free online Image Resizer tool allows you to easily adjust
             the width and height of your photos to meet specific requirements for social media, websites, printing, and
             more!</p>
     </div>
     @include('components.ads.default_tools_ads')

     <div class="container">
         <div class="row">
             <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                 <h1>Free Online Image Resizer Tool</h1>
                 <p>This tool allows you to upload your images and resize them to your desired dimensions instantly. Easily
                     change the width and height in pixels or by percentage without losing quality.</p>

                 <h5>Key Benefits:</h5>
                 <ul>
                     <li>Easily adjust image width and height</li>
                     <li>Resize by specific pixel dimensions or percentage</li>
                     <li>Maintains aspect ratio to prevent distortion (optional)</li>
                     <li>Ideal for social media, web, and print requirements</li>
                     <li>No software installation required</li>
                     <li>100% free to use</li>
                 </ul>

                 <h5>Example Usage:</h5>
                 <ul>
                     <li>If a user uploads an image:</li>
                     <ul>
                         <li><strong>Input:</strong>
                             <p>Upload: portrait.jpg</p>
                         </li>
                         <li><strong>Actions:</strong>
                             <ul>
                                 <li>Enter Width: 600px</li>
                                 <li>Leave Height auto</li>
                             </ul>
                         </li>
                         <li><strong>Output:</strong>
                             <p>Download: portrait_resized.jpg (width: 600px, height adjusted proportionally)</p>
                         </li>
                     </ul>
                 </ul>

                 <p>Our Image Resizer Tool is essential for anyone who needs to quickly and easily adjust the dimensions of
                     their images for various online and offline purposes.</p>
             </div>
             <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                 <img src="{{ asset('assets/image/freetool/ImageTools/ImageResizerTool/banner.jpg') }}"
                     alt="Image Resizer Tool Banner" class="img-fluid">
             </div>
         </div>
     </div>
     @include('components.ads.default_tools_ads')
     <!-- Start Steps Area -->
     <section class="featured-services-area ptb-100 pt-0">
         <div class="container">
             <div class="section-title">
                 <h3>How to Use the Image Resizer Tool</h3>
             </div>
             <div class="row">
                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-1 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/upload.png') }}" />
                         </div>
                         <h5>1. Upload Your Image </h5>
                         <p>Drag & drop any image file into the area.OR click "🖼️ Browse Files" to select from your device
                         </p>
                     </div>
                 </div>

                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-1 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/setting.png') }}" />
                         </div>
                         <h5>2. Adjust Settings</h5>
                         <p>Set your desired width/height (in pixels).Toggle aspect ratio lock (🔒 recommended).Adjust
                             quality slider (1-100).Choose output format (JPEG/PNG/WebP).</p>
                     </div>
                 </div>

                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-2 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/convert.png') }}" />
                         </div>
                         <h5>3. Convert</h5>
                         <p>Click "🔄 Resize Image" to process.Check "New Dimensions" for the output size.</p>
                     </div>
                 </div>

                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-2 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/downloads.png') }}" />
                         </div>
                         <h5>4. Download</h5>
                         <p>Click "⬇️ Download" to save your resized image.Use "🗑️ Reset" to start over.</p>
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
                         <h1 class="tool-title">Image Resizer</h1>
                         <p class="tool-subtitle">Resize your images quickly and easily</p>
                     </div>

                     <div class="resizer-container">
                         <div class="upload-section">
                             <div class="drop-area" id="dropArea">
                                 <i class="fas fa-cloud-upload-alt"></i>
                                 <h3>Drag & Drop Your Image Here</h3>
                                 <p>or</p>
                                 <button id="browseBtn" class="btn-ui btn-danger">🖼️ Browse Files</button>
                                 <input type="file" id="fileInput" accept="image/*" style="display: none;">
                             </div>
                         </div>

                         <div class="controls-section">
                             <div class="preview-container">
                                 <div class="image-container">
                                     <img id="previewImage" src="" alt="Preview">
                                     <div class="no-image">
                                         <i class="fas fa-image"></i>
                                         <p>No image selected</p>
                                     </div>
                                 </div>
                                 <div class="image-info">
                                     <p><span>Original Size:</span> <span id="originalSize">-</span></p>
                                     <p><span>Dimensions:</span> <span id="originalDimensions">-</span></p>
                                     <p><span>New Dimensions:</span> <span id="newDimensions">-</span></p>
                                 </div>
                             </div>

                             <div class="resize-options">
                                 <div class="option-group">
                                     <label for="widthInput">Width (px):</label>
                                     <input type="number" id="widthInput" placeholder="Width">
                                 </div>

                                 <div class="option-group">
                                     <label for="heightInput">Height (px):</label>
                                     <input type="number" id="heightInput" placeholder="Height">
                                 </div>

                                 <div class="option-group">
                                     <label for="aspectRatio">Maintain Aspect Ratio:</label>
                                     <input type="checkbox" id="aspectRatio" checked>
                                 </div>

                                 <div class="option-group">
                                     <label for="qualityInput">Quality (1-100):</label>
                                     <input type="range" id="qualityInput" min="1" max="100" value="90">
                                     <span id="qualityValue">90</span>
                                 </div>

                                 <div class="option-group">
                                     <label for="formatSelect">Output Format:</label>
                                     <select id="formatSelect">
                                         <option value="auto">Same as input</option>
                                         <option value="jpeg">JPEG</option>
                                         <option value="png">PNG</option>
                                         <option value="webp">WebP</option>
                                     </select>
                                 </div>
                             </div>


                             <div class="action-buttons">
                                 <button id="resizeBtn" class="btn-ui primary" disabled>🔄 Resize Image</button>
                                 <button id="downloadBtn" class="btn-ui secondary" disabled>⬇️ Download</button>
                                 <button id="resetBtn" class="btn-ui">🗑️ Reset</button>
                             </div>
                         </div>
                     </div>

                     <div class="toast" id="toast"></div>

                 </div>
             </div>
         </div>
     </div>

     @include('components.ads.default_tools_ads')
     <section class="why-choose-area my-5">
         <div class="container">
             <div class="section-title">
                 <span class="sub-title">Image Resizer Tool FAQ</span>
                 <h2>Frequently Asked Questions</h2>
             </div>
             <div class="services-details-overview mt-2">
                 <div class="services-details-image wow animate__ animate__fadeInUp animated"
                     style="visibility: visible; animation-name: fadeInUp;">
                     <img src="{{ asset('assets/image/freetool/ImageTools/ImageResizerTool/faq.webp') }}"
                         alt="Image Resizer Tool FAQ">
                 </div>

                 <div class="services-details-desc">
                     <h2>Frequently Asked Questions About Image Resizer</h2>
                     <p>Below are some common questions about resizing your images online. These answers will help
                         you understand how to use the tool and get the best results for your needs.</p>

                     <div class="services-details-accordion">
                         <ul class="accordion">
                             <li class="accordion-item">
                                 <a class="accordion-title active" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     What image formats can I resize?
                                 </a>
                                 <p class="accordion-content show">Our Image Resizer tool supports a wide variety of
                                     common image formats, including JPG, JPEG, PNG, GIF, and more. Feel free to upload
                                     your images in any of these formats.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     How do I resize an image?
                                 </a>
                                 <p class="accordion-content">Simply upload your image using the provided upload area.
                                     Then, you can specify the desired new width and height, either in pixels or as a
                                     percentage of the original size. Click the resize button to process your image.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Can I resize by percentage?
                                 </a>
                                 <p class="accordion-content">Yes, our tool allows you to resize your image by entering a
                                     percentage. For example, entering "50%" for both width and height will reduce the
                                     image to half its original size.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     What if I only specify one dimension (width or height)?
                                 </a>
                                 <p class="accordion-content">If you only provide a value for either the width or the
                                     height, the tool will automatically calculate the other dimension to maintain the
                                     original aspect ratio, preventing distortion.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Will resizing reduce the quality of my image?
                                 </a>
                                 <p class="accordion-content">Reducing the size of an image generally maintains good
                                     quality. However, significantly increasing the size of an image can sometimes lead
                                     to pixelation or a loss of sharpness. We recommend only increasing the size moderately
                                     if necessary.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Is there a limit to the file size I can upload for resizing?
                                 </a>
                                 <p class="accordion-content">While we don't have a strict limit, very large images might
                                     take longer to process. For optimal performance, we recommend keeping your image files
                                     under a reasonable size (e.g., up to 20MB).</p>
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
     @include('image-tools::image-resizer.schema-js')

     <script>
         document.addEventListener('DOMContentLoaded', function() {
             // DOM Elements
             const dropArea = document.getElementById('dropArea');
             const browseBtn = document.getElementById('browseBtn');
             const fileInput = document.getElementById('fileInput');
             const previewImage = document.getElementById('previewImage');
             const noImage = document.querySelector('.no-image');
             const originalSize = document.getElementById('originalSize');
             const originalDimensions = document.getElementById('originalDimensions');
             const newDimensions = document.getElementById('newDimensions');
             const widthInput = document.getElementById('widthInput');
             const heightInput = document.getElementById('heightInput');
             const aspectRatioCheckbox = document.getElementById('aspectRatio');
             const qualityInput = document.getElementById('qualityInput');
             const qualityValue = document.getElementById('qualityValue');
             const formatSelect = document.getElementById('formatSelect');
             const resizeBtn = document.getElementById('resizeBtn');
             const downloadBtn = document.getElementById('downloadBtn');
             const resetBtn = document.getElementById('resetBtn');
             const toast = document.getElementById('toast');

             // Variables
             let originalImage = null;
             let originalWidth = 0;
             let originalHeight = 0;
             let resizedImageUrl = null;

             // Event Listeners
             browseBtn.addEventListener('click', () => fileInput.click());
             fileInput.addEventListener('change', handleFileSelect);
             dropArea.addEventListener('dragover', handleDragOver);
             dropArea.addEventListener('dragleave', handleDragLeave);
             dropArea.addEventListener('drop', handleDrop);
             widthInput.addEventListener('input', handleDimensionChange);
             heightInput.addEventListener('input', handleDimensionChange);
             aspectRatioCheckbox.addEventListener('change', handleAspectRatioChange);
             qualityInput.addEventListener('input', updateQualityValue);
             resizeBtn.addEventListener('click', resizeImage);
             downloadBtn.addEventListener('click', downloadImage);
             resetBtn.addEventListener('click', resetTool);

             // Functions
             function handleFileSelect(e) {
                 const file = e.target.files[0];
                 if (file && file.type.match('image.*')) {
                     processImageFile(file);
                 } else {
                     showToast('Please select a valid image file');
                 }
             }

             function handleDragOver(e) {
                 e.preventDefault();
                 e.stopPropagation();
                 dropArea.style.borderColor = '#dc133b';
                 dropArea.style.backgroundColor = 'rgba(67, 97, 238, 0.1)';
             }

             function handleDragLeave(e) {
                 e.preventDefault();
                 e.stopPropagation();
                 dropArea.style.borderColor = '#ccc';
                 dropArea.style.backgroundColor = 'transparent';
             }

             function handleDrop(e) {
                 e.preventDefault();
                 e.stopPropagation();
                 handleDragLeave(e);

                 const file = e.dataTransfer.files[0];
                 if (file && file.type.match('image.*')) {
                     processImageFile(file);
                 } else {
                     showToast('Please drop a valid image file');
                 }
             }

             function processImageFile(file) {
                 const reader = new FileReader();

                 reader.onload = function(event) {
                     originalImage = new Image();
                     originalImage.onload = function() {
                         // Display the image
                         previewImage.src = event.target.result;
                         previewImage.style.display = 'block';
                         noImage.style.display = 'none';

                         // Store original dimensions
                         originalWidth = originalImage.width;
                         originalHeight = originalImage.height;

                         // Update UI with image info
                         originalSize.textContent = formatFileSize(file.size);
                         originalDimensions.textContent = `${originalWidth} × ${originalHeight}`;
                         newDimensions.textContent = `${originalWidth} × ${originalHeight}`;

                         // Set initial resize dimensions
                         widthInput.value = originalWidth;
                         heightInput.value = originalHeight;

                         // Enable buttons
                         resizeBtn.disabled = false;
                         downloadBtn.disabled = true;
                     };
                     originalImage.src = event.target.result;
                 };

                 reader.readAsDataURL(file);
             }

             function handleDimensionChange(e) {
                 if (!originalImage) return;

                 const isWidthChanged = e.target === widthInput;
                 const isHeightChanged = e.target === heightInput;

                 if (aspectRatioCheckbox.checked) {
                     if (isWidthChanged) {
                         const ratio = originalHeight / originalWidth;
                         heightInput.value = Math.round(widthInput.value * ratio);
                     } else if (isHeightChanged) {
                         const ratio = originalWidth / originalHeight;
                         widthInput.value = Math.round(heightInput.value * ratio);
                     }
                 }

                 updateNewDimensions();
             }

             function handleAspectRatioChange() {
                 if (aspectRatioCheckbox.checked && originalImage) {
                     const ratio = originalHeight / originalWidth;
                     heightInput.value = Math.round(widthInput.value * ratio);
                     updateNewDimensions();
                 }
             }

             function updateNewDimensions() {
                 if (originalImage) {
                     newDimensions.textContent = `${widthInput.value} × ${heightInput.value}`;
                 }
             }

             function updateQualityValue() {
                 qualityValue.textContent = qualityInput.value;
             }

             function resizeImage() {
                 if (!originalImage) return;

                 const width = parseInt(widthInput.value);
                 const height = parseInt(heightInput.value);
                 const quality = parseInt(qualityInput.value) / 100;
                 const format = formatSelect.value === 'auto' ?
                     getFileExtension(fileInput.files[0].name) :
                     formatSelect.value;

                 // Create canvas for resizing
                 const canvas = document.createElement('canvas');
                 canvas.width = width;
                 canvas.height = height;
                 const ctx = canvas.getContext('2d');

                 // Draw image on canvas with new dimensions
                 ctx.drawImage(originalImage, 0, 0, width, height);

                 // Convert to blob with specified quality and format
                 canvas.toBlob((blob) => {
                     resizedImageUrl = URL.createObjectURL(blob);
                     downloadBtn.disabled = false;
                     showToast('Image resized successfully!');
                 }, `image/${format}`, quality);
             }

             function downloadImage() {
                 if (!resizedImageUrl) return;

                 const a = document.createElement('a');
                 a.href = resizedImageUrl;
                 a.download = `resized-image.${getFileExtension(formatSelect.value === 'auto'
            ? fileInput.files[0].name
            : formatSelect.value)}`;
                 document.body.appendChild(a);
                 a.click();
                 document.body.removeChild(a);
             }

             function resetTool() {
                 // Reset image
                 previewImage.src = '';
                 previewImage.style.display = 'none';
                 noImage.style.display = 'flex';
                 originalImage = null;

                 // Reset info displays
                 originalSize.textContent = '-';
                 originalDimensions.textContent = '-';
                 newDimensions.textContent = '-';

                 // Reset inputs
                 widthInput.value = '';
                 heightInput.value = '';
                 qualityInput.value = '90';
                 qualityValue.textContent = '90';
                 formatSelect.value = 'auto';
                 aspectRatioCheckbox.checked = true;

                 // Reset buttons
                 resizeBtn.disabled = true;
                 downloadBtn.disabled = true;

                 // Clean up URL if exists
                 if (resizedImageUrl) {
                     URL.revokeObjectURL(resizedImageUrl);
                     resizedImageUrl = null;
                 }

                 // Reset file input
                 fileInput.value = '';
             }

             function showToast(message) {
                 toast.textContent = message;
                 toast.classList.add('show');

                 setTimeout(() => {
                     toast.classList.remove('show');
                 }, 3000);
             }

             function formatFileSize(bytes) {
                 if (bytes === 0) return '0 Bytes';

                 const k = 1024;
                 const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                 const i = Math.floor(Math.log(bytes) / Math.log(k));

                 return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
             }

             function getFileExtension(filename) {
                 return filename.split('.').pop().toLowerCase();
             }
         });
     </script>
 @endpush

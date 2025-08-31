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
         .upload-area {
             border: 2px dashed #ccc;
             border-radius: 8px;
             padding: 40px;
             text-align: center;
             margin-bottom: 30px;
             cursor: pointer;
             transition: all 0.3s;
         }

         .upload-area:hover {
             border-color: #dc133b;
             background-color: rgba(67, 97, 238, 0.05);
         }

         .upload-area.active {
             border-color: #f04c4c;
             background-color: rgba(76, 201, 240, 0.05);
         }

         .upload-icon {
             font-size: 48px;
             color: #dc133b;
             margin-bottom: 15px;
         }

         .settings {
             margin-bottom: 30px;
             padding: 20px;
             background-color: #f8f9fa;
             border-radius: 8px;
         }

         .setting-group {
             margin-bottom: 15px;
         }

         .tool-label {
             display: block;
             margin-bottom: 5px;
             font-weight: 600;
         }

         input[type="range"] {
             width: 100%;
             margin-bottom: 10px;
         }

         .quality-value {
             text-align: center;
             font-weight: bold;
         }

         .tool-btn {
             background-color: #dc133b;
             color: white;
             border: none;
             padding: 12px 20px;
             border-radius: 5px;
             cursor: pointer;
             font-size: 16px;
             font-weight: 600;
             transition: background-color 0.3s;
             width: 100%;
         }

         .tool-btn:hover {
             background-color: #3f37c9;
         }

         .tool-btn:disabled {
             background-color: #ccc;
             cursor: not-allowed;
         }

         .preview {
             display: flex;
             flex-wrap: wrap;
             gap: 20px;
             margin-top: 30px;
         }

         .image-card {
             flex: 1 1 300px;
             border: 1px solid #eee;
             border-radius: 8px;
             overflow: hidden;
             box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
         }

         .image-card img {
             width: 100%;
             height: auto;
             display: block;
         }

         .image-info {
             padding: 15px;
             background-color: white;
         }

         .image-info h3 {
             margin-bottom: 10px;
             color: #212529;
         }

         .image-info p {
             margin-bottom: 5px;
             font-size: 14px;
             color: #666;
         }

         .progress-container {
             width: 100%;
             background-color: #e9ecef;
             border-radius: 5px;
             margin: 20px 0;
             display: none;
         }

         .progress-bar {
             height: 10px;
             border-radius: 5px;
             background-color: #dc133b;
             width: 0%;
             transition: width 0.3s;
         }

         .status {
             text-align: center;
             margin: 10px 0;
             font-weight: 600;
             color: #dc133b;
         }

         .file-info {
             margin-top: 15px;
             padding: 10px;
             background-color: #e9ecef;
             border-radius: 5px;
             font-size: 14px;
         }

         @media (max-width: 600px) {
             .container {
                 padding: 15px;
             }

             .upload-area {
                 padding: 20px;
             }
         }
     </style>
 @endpush
 @section('content')
     @include('layouts.title')

     <div class="section-title mt-3">
         <h1>WebP Converter - Convert Your Images to and from WebP Online for Free - Optimize Image Formats Easily!</h1>
         <p>Need to convert your images to or from WebP quickly? Our free online WebP Converter tool allows you to easily
             optimize your photos for web use, improving loading times and saving bandwidth!</p>
     </div>
     @include('components.ads.default_tools_ads')

     <div class="container">
         <div class="row">
             <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                 <h1>Free Online WebP Converter Tool</h1>
                 <p>This tool allows you to upload your images and convert them to or from the WebP format instantly. Easily
                     improve website performance with optimized image formats.</p>

                 <h5>Key Benefits:</h5>
                 <ul>
                     <li>Convert various image formats to WebP</li>
                     <li>Convert WebP images back to common formats (JPG, PNG)</li>
                     <li>Optimizes image size without significant quality loss</li>
                     <li>Ideal for web performance and faster loading times</li>
                     <li>No software installation required</li>
                     <li>100% free to use</li>
                 </ul>

                 <h5>Example Usage:</h5>
                 <ul>
                     <li>If a user uploads an image:</li>
                     <ul>
                         <li><strong>Input:</strong>
                             <p>Upload: original.jpg</p>
                         </li>
                         <li><strong>Actions:</strong>
                             <ul>
                                 <li>Select Output Format: WebP</li>
                             </ul>
                         </li>
                         <li><strong>Output:</strong>
                             <p>Download: original.webp (optimized for web)</p>
                         </li>
                     </ul>
                 </ul>

                 <p>Our WebP Converter Tool is essential for anyone who needs to quickly and easily optimize their images
                     for
                     web applications and improve site speed.</p>
             </div>
             <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                 <img src="{{ asset('assets/image/freetool/ImageTools/webp-converter/banner.jpg') }}"
                     alt="WebP Converter Tool Banner" class="img-fluid">
             </div>
         </div>
     </div>
     @include('components.ads.default_tools_ads')
     <!-- Start Steps Area -->
     <section class="featured-services-area ptb-100 pt-0">
         <div class="container">
             <div class="section-title">
                 <h3>How to Use the WebP Converter Tool</h3>
             </div>
             <div class="row">
                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-1 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/upload.png') }}" />
                         </div>
                         <h5>1. Upload Images </h5>
                         <p>Drag & drop image files into the blue area or click to browse your files. The tool accepts JPG,
                             PNG, and other common image formats.
                         </p>
                     </div>
                 </div>

                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-1 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/setting.png') }}" />
                         </div>
                         <h5>2. Adjust Quality (Optional)</h5>
                         <p>Use the slider to set your preferred quality level (1-100%). Higher values mean better quality
                             but larger file sizes. Default is 80%.</p>
                     </div>
                 </div>

                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-2 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/convert.png') }}" />
                         </div>
                         <h5>3. Convert to WebP</h5>
                         <p>Click the "Convert to WebP" button. Watch the progress bar as your images are processed.
                             Multiple files will convert one after another.</p>
                     </div>
                 </div>

                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-2 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/downloads.png') }}" />
                         </div>
                         <h5>4. Download Results</h5>
                         <p>After conversion, click the download button (⬇️) below each image to save the WebP version. Each
                             download contains the optimized WebP file.</p>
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
                         <h1 class="tool-title">WebP Converter</h1>
                         <p class="tool-subtitle">Convert your images to WebP quickly and easily</p>
                     </div>

                     <div class="upload-area" id="uploadArea">
                         <div class="upload-icon">📁</div>
                         <h2>Drag & Drop Images Here</h2>
                         <p>or click to browse files</p>
                         <input type="file" id="fileInput" accept="image/*" multiple style="display: none;">
                     </div>

                     <div class="settings">
                         <div class="setting-group">
                             <label class="tool-label"for="quality">Quality: <span id="qualityValue">80</span>%</label>
                             <input type="range" id="quality" min="1" max="100" value="80">
                         </div>
                     </div>

                     <div class="progress-container" id="progressContainer">
                         <div class="progress-bar" id="progressBar"></div>
                     </div>

                     <p class="status" id="status">Ready to convert</p>

                     <button class="tool-btn" id="convertBtn" disabled>🔄 Convert to WebP</button>

                     <div class="preview" id="previewContainer"></div>

                 </div>
             </div>
         </div>
     </div>

     @include('components.ads.default_tools_ads')
     <section class="why-choose-area my-5">
         <div class="container">
             <div class="section-title">
                 <span class="sub-title">WebP Converter Tool FAQ</span>
                 <h2>Frequently Asked Questions</h2>
             </div>
             <div class="services-details-overview mt-2">
                 <div class="services-details-image wow animate__ animate__fadeInUp animated"
                     style="visibility: visible; animation-name: fadeInUp;">
                     <img src="{{ asset('assets/image/freetool/ImageTools/webp-converter/faq.webp') }}"
                         alt="WebP Converter Tool FAQ">
                 </div>

                 <div class="services-details-desc">
                     <h2>Frequently Asked Questions About WebP Conversion</h2>
                     <p>Below are some common questions about converting your images to and from WebP online. These answers
                         will help
                         you understand how to use the tool and get the best results for your needs.</p>

                     <div class="services-details-accordion">
                         <ul class="accordion">
                             <li class="accordion-item">
                                 <a class="accordion-title active" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     What image formats can I convert?
                                 </a>
                                 <p class="accordion-content show">Our WebP Converter tool supports a wide variety of
                                     common image formats for input, including JPG, JPEG, PNG, GIF. You can convert these to
                                     WebP, or convert WebP back to JPG and PNG.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     How do I convert an image to WebP?
                                 </a>
                                 <p class="accordion-content">Simply upload your image using the provided upload area.
                                     Then, select "WebP" as your desired output format. Click the convert button to process
                                     your image.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Can I convert WebP images back to JPG or PNG?
                                 </a>
                                 <p class="accordion-content">Yes, our tool allows you to upload WebP images and convert
                                     them back to more common formats like JPG or PNG, making them compatible with older
                                     browsers or software.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Will converting to WebP reduce the quality of my image?
                                 </a>
                                 <p class="accordion-content">WebP format is designed for superior compression while
                                     maintaining high visual quality. You'll generally see a significant reduction in file
                                     size with minimal to no noticeable quality loss, especially for web use.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Is there a limit to the file size I can upload for conversion?
                                 </a>
                                 <p class="accordion-content">While we don't have a strict limit, very large images might
                                     take longer to process. For optimal performance, we recommend keeping your image files
                                     under a reasonable size (e.g., up to 20MB).</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Why should I use WebP format?
                                 </a>
                                 <p class="accordion-content">WebP offers superior compression compared to JPG and PNG,
                                     resulting in smaller file sizes and faster website loading times. This improves user
                                     experience and can also positively impact SEO.</p>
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
             const uploadArea = document.getElementById('uploadArea');
             const fileInput = document.getElementById('fileInput');
             const convertBtn = document.getElementById('convertBtn');
             const previewContainer = document.getElementById('previewContainer');
             const qualityInput = document.getElementById('quality');
             const qualityValue = document.getElementById('qualityValue');
             const progressContainer = document.getElementById('progressContainer');
             const progressBar = document.getElementById('progressBar');
             const statusText = document.getElementById('status');

             // Variables
             let files = [];

             // Event Listeners
             uploadArea.addEventListener('click', () => fileInput.click());
             uploadArea.addEventListener('dragover', handleDragOver);
             uploadArea.addEventListener('dragleave', handleDragLeave);
             uploadArea.addEventListener('drop', handleDrop);
             fileInput.addEventListener('change', handleFileSelect);
             convertBtn.addEventListener('click', convertToWebP);
             qualityInput.addEventListener('input', updateQualityValue);

             // Functions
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
                     handleFiles(droppedFiles);
                 }
             }

             function handleFileSelect(e) {
                 const selectedFiles = e.target.files;
                 if (selectedFiles.length > 0) {
                     handleFiles(selectedFiles);
                 }
             }

             function handleFiles(newFiles) {
                 files = Array.from(newFiles).filter(file => file.type.startsWith('image/'));

                 if (files.length === 0) {
                     statusText.textContent = 'No valid image files selected';
                     statusText.style.color = '#f72585';
                     convertBtn.disabled = true;
                     return;
                 }

                 //  statusText.textContent = `${files.length} image(s) ready for conversion`;
                 statusText.textContent = `image ready for conversion`;
                 statusText.style.color = '#dc133b';
                 convertBtn.disabled = false;

                 // Clear previous previews
                 previewContainer.innerHTML = '';

                 // Create preview cards
                 files.forEach((file, index) => {
                     const reader = new FileReader();
                     reader.onload = function(e) {
                         createPreviewCard(file, e.target.result, index);
                     };
                     reader.readAsDataURL(file);
                 });
             }

             function createPreviewCard(file, dataUrl, index) {
                 const card = document.createElement('div');
                 card.className = 'image-card';
                 card.innerHTML = `
            <img src="${dataUrl}" alt="${file.name}">
            <div class="image-info">
                <h3>${file.name}</h3>
                <p>Type: ${file.type}</p>
                <p>Size: ${formatFileSize(file.size)}</p>
                <div class="file-info" id="fileInfo-${index}"></div>
            </div>
        `;
                 previewContainer.appendChild(card);
             }

             function updateQualityValue() {
                 qualityValue.textContent = qualityInput.value;
             }

             async function convertToWebP() {
                 if (files.length === 0) return;

                 convertBtn.disabled = true;
                 progressContainer.style.display = 'block';
                 statusText.textContent = 'Converting...';

                 const quality = parseInt(qualityInput.value) / 100;

                 try {
                     for (let i = 0; i < files.length; i++) {
                         const file = files[i];
                         const fileInfoElement = document.getElementById(`fileInfo-${i}`);

                         // Update progress
                         const progress = ((i) / files.length) * 100;
                         progressBar.style.width = `${progress}%`;
                         statusText.textContent = `Converting ${i+1} of ${files.length}: ${file.name}`;

                         // Convert the image
                         const webpBlob = await convertImageToWebP(file, quality);
                         const webpUrl = URL.createObjectURL(webpBlob);

                         // Update file info
                         fileInfoElement.innerHTML = `
                    <p>WebP Size: ${formatFileSize(webpBlob.size)}</p>
                    <p>Reduction: ${calculateReduction(file.size, webpBlob.size)}</p>
                    <a href="${webpUrl}" download="${getFileNameWithoutExtension(file.name)}.webp" class="btn btn-danger">⬇️ Download WebP</a>
                `;
                     }

                     // Complete progress
                     progressBar.style.width = '100%';
                     statusText.textContent = 'Conversion complete!';
                     statusText.style.color = '#4cc9f0';

                 } catch (error) {
                     console.error('Conversion error:', error);
                     statusText.textContent = 'Error during conversion';
                     statusText.style.color = '#f72585';
                 } finally {
                     convertBtn.disabled = false;
                 }
             }

             function convertImageToWebP(file, quality) {
                 return new Promise((resolve, reject) => {
                     const img = new Image();
                     const reader = new FileReader();

                     reader.onload = function(e) {
                         img.src = e.target.result;
                     };

                     reader.onerror = reject;
                     reader.readAsDataURL(file);

                     img.onload = function() {
                         const canvas = document.createElement('canvas');
                         canvas.width = img.naturalWidth;
                         canvas.height = img.naturalHeight;

                         const ctx = canvas.getContext('2d');
                         ctx.drawImage(img, 0, 0);

                         canvas.toBlob((blob) => {
                             if (blob) {
                                 resolve(blob);
                             } else {
                                 reject(new Error('Canvas to Blob conversion failed'));
                             }
                         }, 'image/webp', quality);
                     };

                     img.onerror = reject;
                 });
             }

             // Helper functions
             function formatFileSize(bytes) {
                 if (bytes === 0) return '0 Bytes';
                 const k = 1024;
                 const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                 const i = Math.floor(Math.log(bytes) / Math.log(k));
                 return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
             }

             function calculateReduction(originalSize, newSize) {
                 const reduction = ((originalSize - newSize) / originalSize) * 100;
                 return reduction.toFixed(2) + '%';
             }

             function getFileNameWithoutExtension(filename) {
                 return filename.replace(/\.[^/.]+$/, "");
             }
         });
     </script>
 @endpush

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

         .preview-img {
             max-width: 100%;
             height: auto;
             border-radius: 10px;
             margin-top: 10px;
         }

         .slider-value {
             font-weight: bold;
         }

         .custom-file-wrapper {
             font-family: 'Segoe UI', sans-serif;
         }

         .custom-file-input {
             position: relative;
             border: 2px dashed #ccc;
             border-radius: 8px;
             padding: 12px 16px;
             background-color: #f8f9fa;
             transition: border-color 0.3s ease;
             cursor: pointer;
         }

         .custom-file-input:hover {
             border-color: #007bff;
         }

         .custom-file-input input[type="file"] {
             opacity: 0;
             width: 100%;
             height: 100%;
             position: absolute;
             top: 0;
             left: 0;
             cursor: pointer;
         }

         .custom-file-input .placeholder-text {
             color: #6c757d;
             font-size: 0.95rem;
             pointer-events: none;
         }

         .custom-file-wrapper .form-label {
             font-weight: 500;
             margin-bottom: 6px;
             display: block;
         }

         .priview-con {
             display: flex;
             flex-direction: row;
             justify-content: center;
         }

         #previewWrapper {
             display: flex;
             flex-direction: column;
             justify-content: flex-start;
             align-items: center;
         }

         #previewImage {
             height: 500px;
             margin: 10px;
         }

         #resultWrapper {
             display: flex;
             flex-direction: column;
             align-items: flex-start;
         }

         .div-dwonload-con {
             display: flex;
             align-items: flex-end;
         }

         #compressedImage {
             height: 500px;
             margin: 10px;
         }
     </style>
 @endpush
 @section('content')
     @include('layouts.title')

     <div class="section-title mt-3">
         <h1>Image Compressor - Reduce Image Size Online for Free - Optimize Photos Easily!</h1>
         <p>Need to reduce the file size of your images quickly? Our free online Image Compressor tool allows you to easily
             optimize your photos for web use, improving loading times and saving storage space!</p>
     </div>
     @include('components.ads.default_tools_ads')

     <div class="container">
         <div class="row">
             <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                 <h1>Free Online Image Compressor Tool</h1>
                 <p>This tool allows you to upload your images and compress them instantly. Easily
                     improve website performance and save bandwidth with optimized image sizes.</p>

                 <h5>Key Benefits:</h5>
                 <ul>
                     <li>Reduce file size of various image formats (JPG, PNG, GIF, WebP)</li>
                     <li>Optimize images without significant quality loss</li>
                     <li>Ideal for web performance and faster loading times</li>
                     <li>Save storage space on your devices and servers</li>
                     <li>No software installation required</li>
                     <li>100% free to use</li>
                 </ul>

                 <h5>Example Usage:</h5>
                 <ul>
                     <li>If a user uploads an image:</li>
                     <ul>
                         <li><strong>Input:</strong>
                             <p>Upload: original.jpg (Size: 5MB)</p>
                         </li>
                         <li><strong>Actions:</strong>
                             <ul>
                                 <li>Select Compression Level: High</li>
                             </ul>
                         </li>
                         <li><strong>Output:</strong>
                             <p>Download: compressed.jpg (Size: 1.2MB - optimized for web)</p>
                         </li>
                     </ul>
                 </ul>

                 <p>Our Image Compressor Tool is essential for anyone who needs to quickly and easily optimize their images
                     for
                     web applications and improve site speed and storage efficiency.</p>
             </div>
             <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                 <img src="{{ asset('assets/image/freetool/ImageTools/image-compressor/banner.webp') }}"
                     alt="Image Compressor Banner" class="img-fluid">
             </div>
         </div>
     </div>

     @include('components.ads.default_tools_ads')
     <!-- Start Steps Area -->
     <section class="featured-services-area ptb-100 pt-0">
         <div class="container">
             <div class="section-title">
                 <h3>How to Use the Image Compressor Tool</h3>
             </div>
             <div class="row">
                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-1 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/upload.png') }}" />
                         </div>
                         <h5>1. Choose an Image </h5>
                         <p>Click "Choose an Image" and upload the image you want to compress. A preview will appear.</p>
                     </div>
                 </div>

                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-1 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/setting.png') }}" />
                         </div>
                         <h5>2. Adjust Quality (Optional)</h5>
                         <p>Use the slider to set the compression quality (lower = smaller size).</p>
                     </div>
                 </div>

                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-2 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/convert.png') }}" />
                         </div>
                         <h5>3. Select Format</h5>
                         <p>Choose the desired output format – WEBP, JPEG, or PNG.</p>
                     </div>
                 </div>

                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-2 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/downloads.png') }}" />
                         </div>
                         <h5>4. Compress & Download</h5>
                         <p>Click the "🔄 Compress Image" button, then ⬇️ Download your compressed image.</p>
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
                         <h1 class="tool-title">🗜️ Image Compressor</h1>
                         <p class="tool-subtitle">Convert your image to compressor image quickly and easily</p>
                     </div>

                     <!-- Upload -->
                     <div class="mb-3 custom-file-wrapper">
                         <label for="imageInput" class="form-label">Choose an Image</label>
                         <div class="custom-file-input">
                             <input type="file" id="imageInput" accept="image/*">
                             <span class="placeholder-text">No file chosen</span>
                         </div>
                     </div>

                     <!-- Quality -->
                     <div class="mb-3">
                         <label for="qualityRange" class="form-label">Quality (<span class="slider-value"
                                 id="qualityValue">70</span>%)</label>
                         <input type="range" class="form-range" id="qualityRange" min="10" max="100"
                             value="70">
                     </div>

                     <!-- Format -->
                     <div class="mb-3">
                         <label for="formatSelect" class="form-label">Output Format</label>
                         <select class="form-select" id="formatSelect">
                             <option value="image/webp">WEBP</option>
                             <option value="image/jpeg">JPEG</option>
                             <option value="image/png">PNG</option>
                         </select>
                     </div>

                     <div class="mb-3">
                         <button id="compressBtn" class="btn btn-danger" disabled>🔄 Compress Image</button>
                     </div>
                     <div class="priview-con">
                         <!-- Preview -->
                         <div id="previewWrapper" class="text-center d-none">
                             <p>Original Image:</p>
                             <img id="previewImage" class="preview-img" alt="Preview">
                         </div>
                         <!-- Result -->
                         <div id="resultWrapper" class="text-center d-none">
                             <div class="div-dwonload-con">
                                 <div>
                                     <p>Compressed Image:</p>
                                 </div>
                                 <div>
                                     <a id="downloadLink" class="btn btn-success ms-3" download="compressed-image">⬇️
                                         Download</a>
                                 </div>
                             </div>
                             <img id="compressedImage" class="preview-img" alt="Compressed">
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
                 <span class="sub-title">Image Compressor Tool FAQ</span>
                 <h2>Frequently Asked Questions</h2>
             </div>
             <div class="services-details-overview mt-2">
                 <div class="services-details-image wow animate__ animate__fadeInUp animated"
                     style="visibility: visible; animation-name: fadeInUp;">
                     <img src="{{ asset('assets/image/freetool/ImageTools/image-compressor/faq.png') }}"
                         alt="Image Compressor FAQ">
                 </div>

                 <div class="services-details-desc">
                     <h2>Frequently Asked Questions About Image Compression</h2>
                     <p>Below are some common questions about compressing your images online. These answers
                         will help you understand how to use the tool and get the best results for your needs.</p>
                     <div class="services-details-accordion">
                         <ul class="accordion">
                             <li class="accordion-item">
                                 <a class="accordion-title active" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     What image formats can I compress?
                                 </a>
                                 <p class="accordion-content show">Our Image Compressor tool supports a wide variety of
                                     common image formats for input, including JPG, JPEG, PNG, GIF, and WebP. You can
                                     compress
                                     these formats to reduce their file size.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     How do I compress an image?
                                 </a>
                                 <p class="accordion-content">Simply upload your image using the provided upload area.
                                     The tool will automatically process and compress your image. You can then download the
                                     optimized version.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Will compressing images reduce their quality?
                                 </a>
                                 <p class="accordion-content">Our compressor uses smart optimization techniques to reduce
                                     file size while maintaining the best possible visual quality. You'll generally see a
                                     significant reduction in file size with minimal to no noticeable quality loss,
                                     especially
                                     for web use.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Is there a limit to the file size I can upload for compression?
                                 </a>
                                 <p class="accordion-content">While we don't have a strict limit, very large images might
                                     take longer to process. For optimal performance, we recommend keeping your image files
                                     under a reasonable size (e.g., up to 20MB).</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Why should I compress my images?
                                 </a>
                                 <p class="accordion-content">Compressing images leads to smaller file sizes, resulting in
                                     faster website loading times, improved user experience, and better SEO. It also helps
                                     save storage space on your devices and servers.</p>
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
     @include('image-tools::image-compressor.schema-js')

     <script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.1/dist/browser-image-compression.js"></script>
     <script>
         const imageInputupload = document.getElementById('imageInput');
         const placeholderText = document.querySelector('.placeholder-text');

         imageInputupload.addEventListener('change', () => {
             if (imageInputupload.files.length > 0) {
                 placeholderText.textContent = imageInputupload.files[0].name;
             } else {
                 placeholderText.textContent = 'No file chosen';
             }
         });

         const imageInput = document.getElementById('imageInput');
         const qualityRange = document.getElementById('qualityRange');
         const qualityValue = document.getElementById('qualityValue');
         const formatSelect = document.getElementById('formatSelect');
         const previewImage = document.getElementById('previewImage');
         const compressedImage = document.getElementById('compressedImage');
         const compressBtn = document.getElementById('compressBtn');
         const previewWrapper = document.getElementById('previewWrapper');
         const resultWrapper = document.getElementById('resultWrapper');
         const downloadLink = document.getElementById('downloadLink');

         let originalFile = null;

         qualityRange.addEventListener('input', () => {
             qualityValue.textContent = qualityRange.value;
         });

         imageInput.addEventListener('change', (e) => {
             const file = e.target.files[0];
             if (file) {
                 originalFile = file;
                 const reader = new FileReader();
                 reader.onload = function(event) {
                     previewImage.src = event.target.result;
                     previewWrapper.classList.remove('d-none');
                     compressBtn.disabled = false;
                     resultWrapper.classList.add('d-none');
                 };
                 reader.readAsDataURL(file);
             }
         });

         compressBtn.addEventListener('click', async () => {
             if (!originalFile) return;

             const format = formatSelect.value;
             const quality = Number(qualityRange.value) / 100;

             const options = {
                 maxSizeMB: 2,
                 maxWidthOrHeight: 1920,
                 useWebWorker: true,
                 initialQuality: quality,
                 fileType: format
             };

             try {
                 const compressedFile = await imageCompression(originalFile, options);
                 const blobUrl = URL.createObjectURL(compressedFile);

                 compressedImage.src = blobUrl;
                 downloadLink.href = blobUrl;
                 downloadLink.download = `compressed-${Date.now()}.${format.split('/')[1]}`;

                 resultWrapper.classList.remove('d-none');
             } catch (err) {
                 alert("Compression error: " + err.message);
             }
         });
     </script>
 @endpush

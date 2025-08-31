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

         .file-list {
             margin: 20px 0;
             border: 1px solid #ddd;
             border-radius: 5px;
             padding: 15px;
         }

         .file-item {
             display: flex;
             justify-content: space-between;
             padding: 8px 0;
             border-bottom: 1px solid #eee;
         }

         .file-item:last-child {
             border-bottom: none;
         }

         .controls {
             display: flex;
             justify-content: center;
             gap: 15px;
             margin: 20px 0;
         }

         .button-tool {
             background-color: #dc133b;
             color: white;
             border: none;
             padding: 10px 20px;
             border-radius: 5px;
             cursor: pointer;
             font-size: 16px;
             transition: background-color 0.3s;
         }

         .button-tool:hover {
             background-color: #95a5a6;
         }

         .button-tool:disabled {
             background-color: #95a5a6;
             cursor: not-allowed;
         }

         .remove-btn {
             background-color: #e74c3c;
             padding: 2px 8px;
             font-size: 12px;
         }

         .remove-btn:hover {
             background-color: #c0392b;
         }

         #file-input {
             display: none;
         }

         .progress {
             margin: 20px 0;
             text-align: center;
             display: none;
         }

         .progress-bar {
             height: 20px;
             background-color: #ecf0f1;
             border-radius: 10px;
             overflow: hidden;
             margin-top: 10px;
         }

         .progress-fill {
             height: 100%;
             background-color: #2ecc71;
             width: 0%;
             transition: width 0.3s;
         }
     </style>
 @endpush
 @section('content')
     @include('layouts.title')

     <div class="section-title mt-3">
         <h1>Merge PDFs - Combine PDF Files into One Document Online</h1>
         <p>Need to merge your PDFs quickly? Our free online tool lets you combine any number of PDF files into a single
             document in seconds — no registration needed!</p>
     </div>

     @include('components.ads.default_tools_ads')

     <div class="container">
         <div class="row">
             <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                 <h1>Free Online Merge PDFs Tool</h1>
                 <p>This tool lets you upload multiple PDF files and combine them into a single PDF document in the order
                     you specify.</p>

                 <h5>Key Benefits:</h5>
                 <ul>
                     <li>Combine multiple PDFs into one document</li>
                     <li>Maintain original quality and formatting</li>
                     <li>Rearrange pages before merging</li>
                     <li>No sign-up or software installation required</li>
                     <li>100% free and secure</li>
                 </ul>

                 <h5>Example Usage:</h5>
                 <ul>
                     <li><strong>Input:</strong>
                         <p>Upload: document1.pdf, report.pdf, images.pdf</p>
                     </li>
                     <li><strong>Action:</strong>
                         <p>Click “Merge”</p>
                     </li>
                     <li><strong>Output:</strong>
                         <p>Download: merged_document.pdf (all files combined)</p>
                     </li>
                 </ul>

                 <p>Perfect for students, professionals, or anyone needing a quick and reliable way to combine various PDF
                     documents.</p>
             </div>
             <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                 <img src="{{ asset('assets/image/freetool/PDFTools/MergePdfs/banner.jpg') }}" alt="Merge Pdfs Banner"
                     class="img-fluid">
             </div>
         </div>
     </div>
     @include('components.ads.default_tools_ads')

     <!-- Start Steps Area -->
     <section class="featured-services-area ptb-100 pt-0">
         <div class="container">
             <div class="section-title">
                 <h3>How to Use the Tool</h3>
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
                         <h1 class="tool-title">Merge PDFs</h1>
                         <p class="tool-subtitle">Combine your PDF files quickly and easily</p>
                     </div>

                     <div class="upload-area" id="drop-area">
                         <i class="fas fa-cloud-upload-alt"></i>
                         <p>Drag & drop PDF files here or</p>
                         <button class="button-tool" id="select-files"><i class="fas fa-file-pdf"></i> Select Files</button>
                         <input type="file" id="file-input" multiple accept=".pdf">
                     </div>

                     <div class="file-list" id="file-list">
                         <p>No files selected</p>
                     </div>

                     <div class="controls">
                         <button class="button-tool" id="merge-btn" disabled>⬇️ Merge PDFs Download</button>
                         <button class="button-tool" id="clear-btn" disabled>🗑️ Clear All</button>
                     </div>

                     <div class="progress" id="progress">
                         <p>Merging files...</p>
                         <div class="progress-bar">
                             <div class="progress-fill" id="progress-fill"></div>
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
                 <span class="sub-title">Merge PDFs FAQ</span>
                 <h2>Frequently Asked Questions</h2>
             </div>
             <div class="services-details-overview mt-2">
                 <div class="services-details-image wow animate__ animate__fadeInUp animated"
                     style="visibility: visible; animation-name: fadeInUp;">
                     <img src="{{ asset('assets/image/freetool/PDFTools/MergePdfs/faq.png') }}" alt="Merge Pdfs Tool FAQ">
                 </div>

                 <div class="services-details-desc">
                     <h2>FAQs About PDF Merging</h2>
                     <p>Common questions and answers to help you understand and get the most out of our Merge PDFs tool.
                     </p>

                     <div class="services-details-accordion">
                         <ul class="accordion">
                             <li class="accordion-item">
                                 <a class="accordion-title active" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Is the Merge PDFs tool free?
                                 </a>
                                 <p class="accordion-content show">Yes, the tool is completely free and doesn’t require
                                     sign-up.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     How many PDFs can I merge at once?
                                 </a>
                                 <p class="accordion-content">You can merge multiple PDF files, typically up to a certain
                                     limit which varies based on server capacity.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Can I reorder the PDF pages before merging?
                                 </a>
                                 <p class="accordion-content">Yes, our tool usually allows you to drag and drop to reorder
                                     your PDF files before initiating the merge.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Are my files stored or shared?
                                 </a>
                                 <p class="accordion-content">No. All merging operations are handled securely and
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
     @include('pdf-tools::merge-pdfs.schema-js')

     <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf-lib/1.16.0/pdf-lib.min.js"></script>
     <script>
         document.addEventListener('DOMContentLoaded', function() {
             const fileInput = document.getElementById('file-input');
             const selectFilesBtn = document.getElementById('select-files');
             const mergeBtn = document.getElementById('merge-btn');
             const clearBtn = document.getElementById('clear-btn');
             const fileList = document.getElementById('file-list');
             const dropArea = document.getElementById('drop-area');
             const progress = document.getElementById('progress');
             const progressFill = document.getElementById('progress-fill');

             let files = [];

             // Event listeners
             selectFilesBtn.addEventListener('click', () => fileInput.click());
             fileInput.addEventListener('change', handleFileSelect);
             mergeBtn.addEventListener('click', mergePDFs);
             clearBtn.addEventListener('click', clearFiles);

             // Drag and drop events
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
                 dropArea.style.backgroundColor = '#e1f0fa';
             }

             function unhighlight() {
                 dropArea.style.backgroundColor = '#f8fafc';
             }

             dropArea.addEventListener('drop', handleDrop, false);

             function handleDrop(e) {
                 const dt = e.dataTransfer;
                 const newFiles = [...dt.files].filter(file => file.type === 'application/pdf');

                 if (newFiles.length > 0) {
                     files = [...files, ...newFiles];
                     updateFileList();
                     updateButtons();
                 } else {
                     alert('Please drop PDF files only.');
                 }
             }

             function handleFileSelect(e) {
                 const newFiles = [...e.target.files].filter(file => file.type === 'application/pdf');

                 if (newFiles.length > 0) {
                     files = [...files, ...newFiles];
                     updateFileList();
                     updateButtons();
                 } else {
                     alert('Please select PDF files only.');
                 }

                 // Reset file input to allow selecting the same file again if needed
                 e.target.value = '';
             }

             function updateFileList() {
                 if (files.length === 0) {
                     fileList.innerHTML = '<p>No files selected</p>';
                     return;
                 }

                 fileList.innerHTML = '';
                 files.forEach((file, index) => {
                     const fileItem = document.createElement('div');
                     fileItem.className = 'file-item';

                     const fileInfo = document.createElement('span');
                     fileInfo.textContent = `${index + 1}. ${file.name} (${formatFileSize(file.size)})`;

                     const removeBtn = document.createElement('button');
                     removeBtn.className = 'remove-btn button-tool';
                     removeBtn.textContent = '✖ Remove';
                     removeBtn.addEventListener('click', () => removeFile(index));

                     fileItem.appendChild(fileInfo);
                     fileItem.appendChild(removeBtn);
                     fileList.appendChild(fileItem);
                 });
             }

             function removeFile(index) {
                 files.splice(index, 1);
                 updateFileList();
                 updateButtons();
             }

             function clearFiles() {
                 files = [];
                 updateFileList();
                 updateButtons();
             }

             function updateButtons() {
                 mergeBtn.disabled = files.length < 2;
                 clearBtn.disabled = files.length === 0;
             }

             async function mergePDFs() {
                 if (files.length < 2) return;

                 try {
                     // Show progress
                     progress.style.display = 'block';
                     progressFill.style.width = '0%';

                     const {
                         PDFDocument
                     } = PDFLib;
                     const mergedPdf = await PDFDocument.create();

                     // Process each file with progress updates
                     for (let i = 0; i < files.length; i++) {
                         const file = files[i];

                         // Update progress
                         progressFill.style.width = `${(i / files.length) * 100}%`;

                         const arrayBuffer = await readFileAsArrayBuffer(file);
                         const pdfDoc = await PDFDocument.load(arrayBuffer);

                         const pages = await mergedPdf.copyPages(pdfDoc, pdfDoc.getPageIndices());
                         pages.forEach(page => mergedPdf.addPage(page));
                     }

                     // Final progress update
                     progressFill.style.width = '100%';

                     const mergedPdfBytes = await mergedPdf.save();

                     // Create download link
                     const blob = new Blob([mergedPdfBytes], {
                         type: 'application/pdf'
                     });
                     const url = URL.createObjectURL(blob);
                     const a = document.createElement('a');
                     a.href = url;
                     a.download = 'merged.pdf';
                     document.body.appendChild(a);
                     a.click();

                     // Clean up
                     setTimeout(() => {
                         document.body.removeChild(a);
                         URL.revokeObjectURL(url);
                         progress.style.display = 'none';
                     }, 100);

                 } catch (error) {
                     console.error('Error merging PDFs:', error);
                     alert('An error occurred while merging PDFs. Please try again.');
                     progress.style.display = 'none';
                 }
             }

             function readFileAsArrayBuffer(file) {
                 return new Promise((resolve, reject) => {
                     const reader = new FileReader();
                     reader.onload = () => resolve(reader.result);
                     reader.onerror = reject;
                     reader.readAsArrayBuffer(file);
                 });
             }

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

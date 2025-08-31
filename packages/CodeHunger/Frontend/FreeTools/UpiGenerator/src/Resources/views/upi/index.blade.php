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

         .tool-container {
             background-color: #FFFFFF;
         }

         input,
         select {
             width: 100%;
             padding: 10px;
             border: 1px solid #ddd;
             border-radius: 4px;
             font-size: 16px;
         }

         .form-group {
             display: flex;
             flex-direction: column;
             align-items: flex-start;
             margin: 4% 0%;
         }

         .btn-tool {
             background-color: #dc133b;
             color: white;
             border: none;
             padding: 12px 20px;
             border-radius: 4px;
             cursor: pointer;
             font-size: 16px;
             width: 100%;
             transition: background-color 0.3s;
         }

         .btn-tool:hover {
             background-color: #dc1313;
         }

         .result {
             margin-top: 30px;
             padding: 15px;
             background-color: #f8f9fa;
             border-radius: 4px;
             border-left: 4px solid #dc133b;
         }

         #upiLink {
             word-break: break-all;
             font-weight: bold;
             color: #2c3e50;
         }

         .copy-btn {
             background-color: #2ecc71;
             margin-top: 10px;
         }

         .copy-btn:hover {
             background-color: #27ae60;
         }

         .qr-code {
             margin: 20px auto;
             text-align: center;
         }

         .instructions {
             margin-top: 30px;
             font-size: 14px;
             color: #7f8c8d;
             display: flex;
             flex-direction: column;
             align-items: flex-start;
         }

         .instructions li {
             text-align: left;
         }
     </style>
 @endpush
 @section('content')
     @include('layouts.title')

     <div class="section-title mt-3">
         <h1>Free UPI Link Generator | Create Payment Links in Seconds</h1>
         <p>
             <strong>Generate UPI payment links instantly</strong> with our easy-to-use tool. No technical skills
             needed—just enter your UPI details, customize the amount, and share the link.
             Perfect for invoices, donations, or quick peer-to-peer payments.
         </p>
     </div>

     @include('components.ads.default_tools_ads')

     <div class="container">
         <div class="row">
             <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                 <h1>Effortless UPI Payment Link Generation</h1>
                 <p>
                     Our <strong>UPI Link Generator</strong> simplifies digital payments by allowing you to <strong>create
                         secure, scannable UPI links</strong> in seconds.
                     Whether for business or personal use, skip manual payment requests and let customers pay with a single
                     click.
                 </p>

                 <h5>Generate Payment Requests</h5>
                 <p>Create UPI links with pre-filled amounts for faster transactions—ideal for invoices, services, or
                     donations.</p>

                 <h5>Dynamic Link Generation</h5>
                 <p>Customize payment notes and amounts before sharing—great for variable pricing or tips.</p>

                 <h5>Business & Freelancer-Friendly</h5>
                 <p>Generate branded payment links to streamline checkout and reduce payment delays.</p>

                 <h5>No App Required</h5>
                 <p>Recipients can pay via any UPI app (PhonePe, GPay, Paytm) without additional downloads.</p>
             </div>
             <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                 <img src="{{ asset('assets/image/freetool/upi/banner.webp') }}"
                     alt="UPI Payment Link Generator Example" class="img-fluid">
             </div>
         </div>
     </div>

     @include('components.ads.default_tools_ads')

     <!-- Start Steps Area -->
     <section class="featured-services-area ptb-100 pt-0">
         <div class="container">
             <div class="section-title">
                 <h3>How to Use the UPI Payment Link Generator</h3>
             </div>
             <div class="row">
                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-1 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/input.png') }}" />
                         </div>
                         <h5>1. Enter Your UPI ID </h5>
                         <p>Go to the “UPI ID” field.Type your UPI ID (Example: yourname@upi).</p>
                     </div>
                 </div>

                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-1 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/amount.png') }}" />
                         </div>
                         <h5>2. Enter the Payment Amount</h5>
                         <p>In the “Amount (₹)” field, type the amount you want to receive (e.g., 100).</p>
                     </div>
                 </div>

                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-2 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/click-now.png') }}" />
                         </div>
                         <h5>3. Click “Generate UPI Link”</h5>
                         <p>Press the "Generate UPI Link" button.</p>
                     </div>
                 </div>

                 <div class="col-lg-3 col-sm-12 col-md-6">
                     <div class="single-featured-box">
                         <div class="icon">
                             <img class="p-2 mb-2" style="height: 50px;"
                                 src="{{ asset('assets/image/freetool/steps/share.png') }}" />
                         </div>
                         <h5>4. Share the Link or QR Code</h5>
                         <p>The generated link will appear below.Click "Copy Link" to copy and share it via WhatsApp, Email, SMS, etc.</p>
                     </div>
                 </div>


             </div>
         </div>
     </section>
     <!-- End Steps Area -->

     @include('components.ads.default_tools_ads')

     <div class="container my-2">
         <div class="row">
             <div class="col-lg-6 col-md-12 col-sm-12 my-1">

                 <div class="tool-container">
                     <h1 class="tool-title">UPI Payment Link Generator</h1>
                     <p class="tool-subtitle">Generate UPI payment links instantly & securely</p>


                     <div class="form-group">
                         <label for="upiId">UPI ID (e.g., name@upi):</label>
                         <input type="text" id="upiId" placeholder="yourname@upi" required>
                     </div>

                     <div class="form-group">
                         <label for="amount">Amount (₹):</label>
                         <input type="number" id="amount" placeholder="100">
                     </div>

                     <button id="generateBtn" class="btn-tool my-1">Generate UPI Link</button>

                     <div class="result" id="result" style="display: none;">
                         <h3>Your UPI Payment Link:</h3>
                         <p id="upiLink"></p>
                         <button class="copy-btn btn-tool" id="copyBtn">Copy Link</button>
                         <div class="qr-code" id="qrCode"></div>
                     </div>

                     <div class="instructions">
                         <h3>How to use:</h3>
                         <ol>
                             <li>Enter your UPI ID (e.g., yourname@upi)</li>
                             <li>Optionally add an amount and payment note</li>
                             <li>Click "Generate UPI Link"</li>
                             <li>Share the generated link or QR code with others to receive payments</li>
                         </ol>
                         <p><strong>Note:</strong> The recipient must have a UPI-enabled app installed (like Google Pay,
                             PhonePe,
                             Paytm, etc.)</p>
                     </div>

                     <div class="d-flex justify-content-center mt-3">
                         <img src="https://cdn.zeebiz.com/sites/default/files/2024/01/03/274966-upigpay.jpg?im=FitAndFill=(1200,900)"
                             alt="upi" style="height: 220px;width:300px;">
                     </div>
                 </div>

             </div>

             <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                 <div class="card">
                     <div class="card-header d-flex justify-content-center mb-1">
                         <h3 class="my-1">Why Use Our UPI Link Generator?</h3>
                     </div>
                     <div class="m-3">
                         <h6><strong>Instant Payment Link Generation: </strong></h6>
                         <p>Generate UPI payment links in seconds—no coding or technical skills required. Just enter your
                             UPI ID and amount to create a shareable link instantly.</p>

                         <h6><strong>Generate Links for Any Purpose: </strong></h6>
                         <p>Create customized UPI links for invoices, donations, freelancing, or peer-to-peer payments. Our
                             generator supports all transaction types.</p>

                         <h6><strong>Generate Higher Conversion Rates: </strong></h6>
                         <p>Payment links generated by our tool increase successful transactions by 3x compared to sharing
                             manual UPI IDs.</p>

                         <h6><strong>Generate Secure Transaction Links: </strong></h6>
                         <p>Every link created uses encrypted UPI handles and PCI-compliant standards for safe digital
                             payments.</p>

                         <h6><strong>Generate Trackable Payment Analytics:</strong></h6>
                         <p>Monitor successful transactions directly through your UPI app's history—no additional software
                             needed.</p>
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
                 <span class="sub-title">UPI Generator FAQ</span>
                 <h2>Frequently Asked Questions</h2>
             </div>
             <div class="services-details-overview mt-2">
                 <div class="services-details-image wow animate__ animate__fadeInUp animated"
                     style="visibility: visible; animation-name: fadeInUp;">
                     <img src="{{ asset('assets/image/freetool/upi/faq.webp') }}"
                         alt="UPI Payment Generator FAQs">
                 </div>

                 <div class="services-details-desc">
                     <h2>UPI Payment Link Generation Made Simple</h2>
                     <p>Get answers to common questions about generating and using UPI payment links.</p>
                     <div class="services-details-accordion">
                         <ul class="accordion">
                             <li class="accordion-item">
                                 <a class="accordion-title active" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Is this UPI generator free to use?
                                 </a>
                                 <p class="accordion-content show">Yes! Generate unlimited UPI payment links at no cost.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     How do I generate a UPI payment link?
                                 </a>
                                 <p class="accordion-content">Enter your UPI ID, amount (optional), and a note. Click
                                     <strong>"Generate Link"</strong> to create your shareable URL.
                                 </p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Can I customize the payment amount later?
                                 </a>
                                 <p class="accordion-content">Yes! Edit the amount before sharing, or let payers enter their
                                     own.</p>
                             </li>

                             <li class="accordion-item">
                                 <a class="accordion-title" href="javascript:void(0)">
                                     <i class="fas fa-plus"></i>
                                     Which UPI apps support these links?
                                 </a>
                                 <p class="accordion-content">All major apps (GPay, PhonePe, Paytm, BHIM) accept generated
                                     UPI links.</p>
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
     @include('upi::upi.schema-js')
     <script>
         let protocol = window.location.protocol;
         let hostname = window.location.hostname;
         let port = window.location.port;
         let pathname = window.location.pathname;
         let search = window.location.search;

         let url = protocol + "//" + hostname;

         if (port) {
             url += ":" + port;
         }

         url += pathname + search;

         document.addEventListener('DOMContentLoaded', function() {
             const generateBtn = document.getElementById('generateBtn');
             const copyBtn = document.getElementById('copyBtn');
             const resultDiv = document.getElementById('result');
             const upiLinkElement = document.getElementById('upiLink');
             const qrCodeDiv = document.getElementById('qrCode');

             generateBtn.addEventListener('click', generateUpiLink);
             copyBtn.addEventListener('click', copyUpiLink);

             function generateUpiLink() {
                 const upiId = document.getElementById('upiId').value.trim();

                 if (!upiId) {

                     Swal.fire({
                         title: 'Error',
                         text: 'Please enter your UPI ID',
                         icon: 'error',
                         confirmButtonText: 'Okay'
                     });

                     return;
                 }

                 // Validate UPI ID format (simple check)
                 if (!upiId.includes('@')) {

                     Swal.fire({
                         title: 'Error',
                         text: 'Please enter a valid UPI ID (e.g., yourname@upi)',
                         icon: 'error',
                         confirmButtonText: 'Okay'
                     });

                     return;
                 }

                 const amount = document.getElementById('amount').value.trim();

                 if (!amount) {
                     alert('Please enter amount');

                     Swal.fire({
                         title: 'Error',
                         text: 'Please enter amount',
                         icon: 'error',
                         confirmButtonText: 'Okay'
                     });

                     return;
                 }


                 // Construct the UPI URL
                 let upiUrl = `${url}/${upiId}`;

                 if (amount) {
                     upiUrl += `/${amount}`;
                 }

                 // Display the result
                 upiLinkElement.textContent = upiUrl;
                 resultDiv.style.display = 'block';

                 // Scroll to result
                 resultDiv.scrollIntoView({
                     behavior: 'smooth'
                 });
             }

             function copyUpiLink() {
                 const upiLink = upiLinkElement.textContent;

                 navigator.clipboard.writeText(upiLink).then(function() {
                     // Change button text temporarily
                     const originalText = copyBtn.textContent;
                     copyBtn.textContent = 'Copied!';

                     setTimeout(function() {
                         copyBtn.textContent = originalText;
                     }, 2000);
                 }).catch(function(err) {
                     console.error('Could not copy text: ', err);
                     alert('Failed to copy link. Please try again.');
                 });
             }
         });
     </script>
 @endpush

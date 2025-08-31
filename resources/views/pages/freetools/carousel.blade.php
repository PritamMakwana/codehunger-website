@push('styles')
    <style>
        .owl-prev i {
            background-image: url("{{ asset('assets/image/freetool/owlcarousel2/left-arrow-1.png') }}");
            display: inline-block;
            width: 30px;
            height: 25px;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }

        .owl-prev i:before {
            display: none;
        }

        .owl-next i {
            background-image: url("{{ asset('assets/image/freetool/owlcarousel2/right-arrow-1.png') }}");
            display: inline-block;
            width: 30px;
            height: 25px;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }

        .owl-next i:before {
            display: none;
        }
    </style>
@endpush

<!-- Start Tools Carousel Area -->
<section class="team-area ptb-100">
    <div class="container">
        <div class="section-title">
            <span class="sub-title">Other Tools</span>
            <h2>Other HelpFul Tools</h2>
        </div>

        @if ($adService->isEnabled())
            <div class="mb-5">
                {!! $adService->display('default_ads') !!}
            </div>
        @endif


        <div class="team-slider owl-carousel owl-theme">
            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Robots.txt Generator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/Robots.txt-Generator.jpg') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('robots-generator') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>QR Code Generator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/qr-code.jpg') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('qrcode-generator') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>UPI Link Generator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/upi/banner.webp') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('upi-generator') }}">See now →</a>
                </div>
            </div>
            <div class="single-team-box">
                <h4 class="lead mt-2"><b>GST Calculator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/gst-Calculator.jpg') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('gst-calculator') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Barcode Generator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/barcode.webp') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('barcode-generator') }}">See now →</a>
                </div>

            </div>
            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Youtube Video Seo</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/youtube-seo/banner.webp') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('get-youtube-video-seo') }}">See now →</a>
                </div>
            </div>
            <div class="single-team-box">
                <h4 class="lead mt-2"><b>PayPal Fee Calculator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/paypal.jpg') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('paypal-page') }}">See now →</a>
                </div>
            </div>
            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Upwork Fee Calculator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/upwork.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('upwork-page') }}">See now →</a>
                </div>
            </div>
            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Stripe Fee Calculator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/stripe.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('stripe-page') }}">See now →</a>
                </div>
            </div>
            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Invoice Generator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/Invoice Generator Banner.avif') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('invoice-generator-page') }}">See now →</a>
                </div>
            </div>
            <div class="single-team-box">
                <h4 class="lead mt-2"><b>PHP Online Compiler</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/php-compiler/php-banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('php-online-compiler-page') }}">See now →</a>
                </div>
            </div>
            <div class="single-team-box">
                <h4 class="lead mt-2"><b>CSS Online Compiler</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/css-compiler/tools-photo-css.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('free.css.online.compiler.page') }}">See now →</a>
                </div>
            </div>
            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Online JavaScript Compiler</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/javascript-compiler/Banner-javascript.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('free.javascript.online.compiler.page') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>AI Text Summarizer</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/AI-Text-Summarizer/banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.ai-text-summarizer') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>AI Blog Title Generator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/AI-Blog-Title-Generator/banner.webp') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.ai-blog-title-generator') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>AI Code Explainer</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/AICodeExplainer/faq.avif') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.ai-code-explainer') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>AI Cover Letter Generator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/AICoverLetterGenerator/banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.ai-cover-letter-generator') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>AI Tweet Generator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/AITweetGenerator/banner.webp') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.ai-tweet-generator') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Website Design Cost Calculator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/AiTools/websiteAi/banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.website-design-cost-calculator') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Android App Cost Estimator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/AiTools/appAi/banner.svg') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.android-app-cost-estimator') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Digital Marketing Cost Estimator</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/AiTools/digitalMarketingAi/banner.webp') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.digital-marketing-cost-estimator') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Image to Base64 Converter Tool</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/ImageTools/ImagetoBase64ConverterTool/banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.image-to-base64-converter') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>PNG to JPG Converter Tool</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/ImageTools/PNGtoJPGConverterTool/banner.svg') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.png-to-jpg-converter') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Image Resizer Tool</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/ImageTools/ImageResizerTool/banner.jpg') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.image-resizer') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>WebP Converter</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/ImageTools/webp-converter/banner.jpg') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.webp-converter') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Image Compressor</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/ImageTools/image-compressor/faq.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.image-compressor') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Merge Pdfs</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/PDFTools/MergePdfs/banner.jpg') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.merge-pdfs') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Rotate PDF</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/PDFTools/Rotate-PDF/banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.rotate-pdf') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Grammar Checker</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/WritingTools/grammar-checker/banner.jpg') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.grammar-checker') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Paraphrasing Tool</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/WritingTools/ParaphrasingTool/banner.jpg') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.paraphrasing-tool') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Word Counter</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/WritingTools/WordCounter/banner.jpg') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.word-counter') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Readability Checker</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/WritingTools/ReadabilityChecker/banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.readability-checker') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Plagiarism Checker</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/WritingTools/plagiarism-checker/banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.plagiarism-checker') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Color Picker Tool</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/ColorTools/banner.webp') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.color-picker') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Gradient Generator Tool</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/ColorTools/gradient-generator/banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.gradient-generator') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Color Palette Generator</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/ColorTools/color-palette-generator/banner.webp') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.color-palette-generator') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Contrast Checker Tool</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/ColorTools/contrast-checker/banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.contrast-checker') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Hex to RGB Converter Tool</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/ColorTools/hex-to-rgb-converter/banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.hex-to-rgb-converter') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Broken Link Checker Tool</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/website-audit/broken-link-checker/banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.broken-link-checker') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Page Speed Tester Tool</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/website-audit/page-speed-tester/banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.page-speed-tester') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Mobile Friendly Test Tool</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/website-audit/mobile-friendly-test/banner.webp') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.mobile-friendly-test') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Meta Tag Analyzer Tool</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/website-audit/meta-tag-analyzer/banner.jpg') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.meta-tag-analyzer-tool') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Sitemap Validator Tool</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/website-audit/sitemap-validator/banner.webp') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.sitemap-validator') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Case Converter Tool</b></h4>
                <img class="mb-2" src="{{ asset('assets/image/freetool/text-tools/case-converter/banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.case-converter') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Remove Duplicate Lines Tool</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/text-tools/remove-duplicate-lines/banner.jpg') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.remove-duplicate-lines') }}">See now →</a>
                </div>
            </div>

            <div class="single-team-box">
                <h4 class="lead mt-2"><b>Text Reverser Tool</b></h4>
                <img class="mb-2"
                    src="{{ asset('assets/image/freetool/text-tools/text-reverser/banner.png') }}"
                    style="height: 200px;width:100%;" />
                <div class="card-footer card-custom-footer">
                    <a href="{{ route('freetool.text-reverser') }}">See now →</a>
                </div>
            </div>


        </div>
    </div>

    <div class="shape-img2"><img src="{{ asset('assets/image/freetool/owlcarousel2/2.svg') }}" alt="image"></div>
    <div class="shape-img3"><img src="{{ asset('assets/image/freetool/owlcarousel2/3.svg') }}" alt="image"></div>
    <div class="shape-img4"><img src="{{ asset('assets/image/freetool/owlcarousel2/4.png') }}" alt="image"></div>
    <div class="shape-img5"><img src="{{ asset('assets/image/freetool/owlcarousel2/5.png') }}" alt="image"></div>
    <div class="shape-img6"><img src="{{ asset('assets/image/freetool/owlcarousel2/6.png') }}" alt="image"></div>
    <div class="shape-img9"><img src="{{ asset('assets/image/freetool/owlcarousel2/9.png') }}" alt="image"></div>
    <div class="shape-img10"><img src="{{ asset('assets/image/freetool/owlcarousel2/10.png') }}" alt="image">
    </div>
</section>
{{-- End Tools Carousel Area --}}

@include('components.ads.ad_blocker_detection')

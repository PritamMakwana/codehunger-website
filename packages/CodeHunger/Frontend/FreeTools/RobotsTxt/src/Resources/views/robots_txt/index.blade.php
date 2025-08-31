@extends('layouts.app')
@inject('adService', 'App\Services\AdService')

@push('styles')
    <style>
        .name-m {
            margin-right: 3rem;
            margin-left: 13rem;
        }

        .box-m {
            margin-right: 1rem;
            margin-left: 10rem;
            width: 150px !important;
        }

        .card {
            border: 1px solid #e3e6f0;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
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
    </style>
@endpush

@section('content')
    @include('layouts.title')

    <div class="container">

        <div class="section-title my-2">
            <h1>Free Robots.txt Generator: Optimize Your Website's SEO and Crawl Efficiency</h1>
            <p> Generate a customized robots.txt file for your website to improve SEO and control search engine crawling.
                Use our free robots.txt generator to easily create and manage your file, ensuring search engines only index
                the pages you want. Boost your site's performance and visibility with this essential SEO tool.</p>
        </div>

        @if ($adService->isEnabled())
            <div class="my-3">
                {!! $adService->display('default_ads') !!}
            </div>
        @endif

        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                    <h1>Free Robots.txt Generator Tool</h1>
                    <p>This tool generates a robots.txt file for your website. The robots.txt file is
                        used to manage and restrict the behavior of search engine crawlers and robots accessing your
                        site.</p>

                    <h5>Website Owners</h5>
                    <p> Ensure your site is indexed correctly and protect sensitive content from being accessed by bots.</p>

                    <h5>SEO Professionals</h5>
                    <p>Fine-tune the crawl behavior of search engines to optimize your site’s search performance.</p>

                    <h5>Web Developers</h5>
                    <p> Easily manage bot access during development or testing phases.</p>
                </div>
                <div class="col-lg-6 col-sm-12 col-md-12 d-flex justify-content-end my-2">
                    <img src="{{ asset('assets/image/freetool/robots/guide-to-robots.txt.svg') }}"
                        alt="robots txt generator Image">
                </div>
            </div>
        </div>

        @if ($adService->isEnabled())
            <div class="my-3">
                {!! $adService->display('default_ads') !!}
            </div>
        @endif

        <h1 class="card-header d-flex justify-content-center mx-2 my-3">Robots.txt Generator Tool</h1>
        <h5 class="d-flex justify-content-center mx-2 my-3 ">See below the step for more details <a href="#instructions"
                class="text-primary"><u> click here</u></a></h5>
        <div class="row">
            <div class="col-md-6">
                <div class="p-3">
                    <h5><img style="height: 30px;margin-right: 10px;"
                            src="{{ asset('assets/image/freetool/robots/false.png') }}" id="sitemap-status-image" />
                        1.Add Sitemap (Optional):</h5>
                    <p>- This step is optional. If you want to include a sitemap, you can add it here(XML Sitemap Link).</p>
                </div>
                <div class="p-3">
                    <h5><img style="height: 30px;margin-right: 10px;"
                            src="{{ asset('assets/image/freetool/robots/right.png') }}" />
                        2.Select User-Agent and Configure
                        Directories:</h5>
                    <p>- Choose the user-agent (which defines the web crawlers or bots you want to target).</p>
                    <p>- Specify the file or directory locations you want to allow or disallow.</p>
                    <p>- You have the option to add more directories as needed.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3">
                    <h5><img style="height: 30px;margin-right: 10px;"
                            src="{{ asset('assets/image/freetool/robots/false.png') }}" id="update-verify-image" />
                        3.Update and Verify:</h5>
                    <p>- Click on the “Update” button:</p>
                    <p>- Verify that the changes are reflected in the robots.txt file, which should now show the updated
                        settings.</p>
                </div>
                <div class="p-3">
                    <h5><img style="height: 30px;margin-right: 10px;"
                            src="{{ asset('assets/image/freetool/robots/false.png') }}" id="download-robots-image" />
                        4.Download robots.txt:</h5>
                    <p>- Click on the download button to save the updated robots.txt file to your computer.</p>
                </div>
            </div>
        </div>

        <div class="card my-3 py-3 mx-2">

            <div class="d-flex flex-row justify-content-between align-items-center">
                <div class="d-flex flex-row name-m m-5">
                    <label class="me-2">XML Sitemap Link:- </label>
                    <input id="sitemap-link" name="sitemap" value="" class="rule-input form-control"
                        onchange="updateSitemapImage()">
                </div>
                <div class="d-flex flex-row m-3">
                    <input id="add-directive" type="button" class="btn btn-sm btn-success" value="Add Directive">
                </div>

            </div>

            <div class="d-flex flex-row">
                <div class="d-flex flex-column name-m">
                    <label>A/D</label>
                </div>

                <div class="d-flex flex-column name-m">
                    <label>User agent</label>
                </div>

                <div class="d-flex flex-column name-m">
                    <label>Directory or File</label>
                </div>
            </div>

            <div id="directives">
                <div class="d-flex flex-row directive-row">
                    <div class="d-flex flex-column box-m ">
                        <select class="ad-select form-control">
                            <option value="Allow" selected="selected">Allow</option>
                            <option value="Disallow">Disallow</option>
                        </select>
                    </div>

                    <div class="d-flex flex-column box-m ">
                        <select class="user-agent-select form-control">
                            <option value="*" selected="selected">*</option>
                            <option value="NinjaBot">NinjaBot</option>
                            <option value="GoogleBot">GoogleBot</option>
                            <option value="GoogleBot-Mobile">GoogleBot-Mobile</option>
                            <option value="GoogleBot-Image">GoogleBot-Image</option>
                            <option value="Mediapartners-Google">Mediapartners-Google</option>
                            <option value="Adsbot-Google">Adsbot-Google</option>
                            <option value="Bingbot">Bingbot</option>
                            <option value="Slurp">Slurp</option>
                            <option value="Teoma">Teoma</option>
                            <option value="twiceler">twiceler</option>
                            <option value="Gigabot">Gigabot</option>
                            <option value="Scrubby">Scrubby</option>
                            <option value="Robozilla">Robozilla</option>
                            <option value="ia_archiver">ia_archiver</option>
                            <option value="baiduspider">baiduspider</option>
                            <option value="naverbot">naverbot</option>
                            <option value="yeti">yeti</option>
                            <option value="yahoo-mmcrawler">yahoo-mmcrawler</option>
                            <option value="psbot">psbot</option>
                            <option value="asterias">asterias</option>
                            <option value="yahoo-blogs/v3.9">yahoo-blogs/v3.9</option>
                            <option value="Specify">Specify</option>
                        </select>
                    </div>

                    <div class="d-flex flex-column box-m ">
                        <input name="rule" value="/" class="rule-input form-control ">
                    </div>

                    <div class="d-flex flex-column box-m">
                        <input class="my-1 remove-directive btn btn-sm btn-danger" type="button" value="Remove Directive">
                    </div>
                </div>
            </div>
        </div>

        <div class="card my-3 mx-2">
            <div class="d-flex flex-column justify-content-center m-5">
                <h3>Your Robots.txt File</h3>
                <div class="d-flex flex-row">
                    <input id="update-file" type="button" class="my-1 p-1 w-25 d-end btn btn-sm btn-warning"
                        value="Update File">
                    <input id="reset-form" type="button" class=" my-1 mx-2 p-1 w-25 d-end btn btn-sm btn-info "
                        value="Reset">
                </div>
                <div id="instructions"></div>
                <textarea readonly id="robotsContent" rows="10" class="w-100"></textarea>
                <input class="my-1 p-1 w-25 d-end btn btn-sm btn-dark" type="button" value="Download"
                    onclick="downloadFile()">
            </div>
        </div>


        @if ($adService->isEnabled())
            <div class="my-3">
                {!! $adService->display('default_ads') !!}
            </div>
        @endif
        <div class="card my-3 py-3 px-2">
            <center>
                <h1>Instructions</h1>
            </center>
            <ol>
                <li><strong>Enter XML Sitemap Link:</strong><br>
                    In the field labeled "XML Sitemap Link," enter the URL of your sitemap. For example,
                    <em>https://www.google.in/sitemap.xml</em>.
                </li>
                <li><strong>Add Directives:</strong></li>
                <ol>
                    <li><strong>Action (A/D):</strong><br>
                        Choose whether to <em>Allow</em> or <em>Disallow</em> access to specific directories or files.
                    </li>
                    <li><strong>User Agent:</strong><br>
                        Enter the name of the web crawler (e.g., <em>Googlebot-Image</em>).
                    </li>
                    <li><strong>Directory or File:</strong><br>
                        Specify the path of the directory or file to which the directive applies (e.g., <em>/</em>).
                    </li>
                </ol>
                <li><strong>Add More Directives:</strong><br>
                    Click on the <em>Add Directive</em> button to add more rules as needed.
                </li>
                <li><strong>Remove Directives:</strong><br>
                    Use the <em>Remove Directive</em> buttons to delete any unwanted rules.
                </li>

                <li><strong>Update File:</strong><br>
                    Click on the <em>Update File</em> button to generate the robots.txt content based on the entered
                    details.
                </li>
                <li><strong>Preview and Edit:</strong><br>
                    Review the generated robots.txt content in the text area. Make any necessary edits directly in the text
                    box.
                </li>
                <li><strong>Download the File:</strong><br>
                    Once satisfied with the content, click the <em>Download</em> button to save the robots.txt file to your
                    local machine.
                </li>
            </ol>
        </div>

    </div>



    <section class="why-choose-area my-5">
        <div class="container">
            @if ($adService->isEnabled())
                <div class="my-3">
                    {!! $adService->display('default_ads') !!}
                </div>
            @endif
            <div class="section-title">
                <span class="sub-title">Robots.txt Generator FAQ</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/robots/robots-faq.svg') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Some Quick Reply To Your Questions</h2>
                    <p>Below we have added some questions which comes inside the mind before starting any website
                        development project, as they are also mostly asked question by client, for the self help we have
                        added the answer to those questions</p>

                    <div class="services-details-accordion">
                        <ul class="accordion">

                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What is a robots.txt file and why do I need one?
                                </a>

                                <p class="accordion-content show"> A robots.txt file is a text file that guides search
                                    engine crawlers on which parts of your website to index or avoid. It is essential for
                                    managing your site's SEO, as it ensures that only the pages you want to appear in search
                                    results are indexed, improving your site's visibility and crawl efficiency.
                                </p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title " href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How do I create a robots.txt file for my website?
                                </a>

                                <p class="accordion-content ">You can create a robots.txt file by using a robots.txt
                                    generator tool. Simply specify which parts of your website you want search engines to
                                    crawl or ignore, and the tool will generate a customized robots.txt file that you can
                                    upload to your site's root directory.
                                </p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can a robots.txt file improve my website's SEO?
                                </a>

                                <p class="accordion-content">Yes, a well-configured robots.txt file can improve your
                                    website's SEO by preventing search engines from indexing unnecessary or duplicate pages.
                                    This helps focus the crawl budget on important content, ensuring that key pages are
                                    indexed and ranked higher in search results.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What should I include in my robots.txt file?
                                </a>

                                <p class="accordion-content">Your robots.txt file should include rules that specify which
                                    parts of your website should be crawled by search engines and which should not. For
                                    example, you might want to block certain directories, admin pages, or duplicate content
                                    while allowing access to your most important pages.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How can I check if my robots.txt file is working correctly?
                                </a>
                                <p class="accordion-content">You can check if your robots.txt file is working correctly by
                                    using online tools like Google's Robots.txt Tester. This tool allows you to see how
                                    search engines interpret your file and ensures that your instructions are being followed
                                    correctly, helping to prevent any SEO issues.
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>


    @include('pages.freetools.carousel')


    @push('scripts')
        @include('robots-txt::robots_txt.schema-js')

        <script>
            $(document).ready(function() {

                //add directive
                $('#add-directive').click(function() {
                    var newDirective = `<div class="d-flex flex-row directive-row">
                <div class="d-flex flex-column box-m ">
                    <select class="ad-select form-control">
                        <option value="Allow" selected="selected">Allow</option>
                        <option value="Disallow">Disallow</option>
                    </select>
                </div>

                <div class="d-flex flex-column box-m">
                    <select class="user-agent-select form-control">
                    <option value="*" selected="selected">*</option>
                    <option value="NinjaBot">NinjaBot</option>
                    <option value="GoogleBot">GoogleBot</option>
                    <option value="GoogleBot-Mobile">GoogleBot-Mobile</option>
                    <option value="GoogleBot-Image">GoogleBot-Image</option>
                    <option value="Mediapartners-Google">Mediapartners-Google</option>
                    <option value="Adsbot-Google">Adsbot-Google</option>
                    <option value="Bingbot">Bingbot</option>
                    <option value="Slurp">Slurp</option>
                    <option value="Teoma">Teoma</option>
                    <option value="twiceler">twiceler</option>
                    <option value="Gigabot">Gigabot</option>
                    <option value="Scrubby">Scrubby</option>
                    <option value="Robozilla">Robozilla</option>
                    <option value="ia_archiver">ia_archiver</option>
                    <option value="baiduspider">baiduspider</option>
                    <option value="naverbot">naverbot</option>
                    <option value="yeti">yeti</option>
                    <option value="yahoo-mmcrawler">yahoo-mmcrawler</option>
                    <option value="psbot">psbot</option>
                    <option value="asterias">asterias</option>
                    <option value="yahoo-blogs/v3.9">yahoo-blogs/v3.9</option>
                    <option value="Specify">Specify</option>
                    </select>
                </div>

                <div class="d-flex flex-column box-m ">
                    <input name="rule" value="/" class="rule-input form-control">
                </div>

                <div class="d-flex flex-column box-m">
                    <input class="my-1 remove-directive btn-sm btn btn-danger" type="button" value="Remove Directive">
                </div>
            </div>`;

                    $('#directives').append(newDirective);
                });

                //remove directive
                $(document).on('click', '.remove-directive', function() {
                    $(this).closest('.directive-row').remove();
                });

                //update file
                $('#update-file').click(function() {
                    var content = '';
                    var sitemapLink = $('#sitemap-link').val();

                    if (sitemapLink) {
                        content += 'Sitemap: ' + sitemapLink + '\n\n';
                    }

                    $('#directives .directive-row').each(function() {
                        var ad = $(this).find('.ad-select').val();
                        var userAgent = $(this).find('.user-agent-select').val();
                        var rule = $(this).find('.rule-input').val();
                        content += 'User-agent: ' + userAgent + '\n';
                        content += ad + ': ' + rule + '\n\n';
                    });

                    $('#robotsContent').val(content);

                    const updateVerifyImage = document.getElementById('update-verify-image');
                    updateVerifyImage.src = "{{ asset('assets/image/freetool/robots/right.png') }}";

                });


                //reset
                $('#reset-form').click(function() {
                    $('#sitemap-link').val('');

                    $('#directives').html(`<div class="d-flex flex-row directive-row">
                <div class="d-flex flex-column box-m">
                    <select class="ad-select form-control">
                        <option value="Allow" selected="selected">Allow</option>
                        <option value="Disallow">Disallow</option>
                    </select>
                </div>

                <div class="d-flex flex-column box-m">
                    <select class="user-agent-select form-control">
                    <option value="*" selected="selected">*</option>
                    <option value="NinjaBot">NinjaBot</option>
                    <option value="GoogleBot">GoogleBot</option>
                    <option value="GoogleBot-Mobile">GoogleBot-Mobile</option>
                    <option value="GoogleBot-Image">GoogleBot-Image</option>
                    <option value="Mediapartners-Google">Mediapartners-Google</option>
                    <option value="Adsbot-Google">Adsbot-Google</option>
                    <option value="Bingbot">Bingbot</option>
                    <option value="Slurp">Slurp</option>
                    <option value="Teoma">Teoma</option>
                    <option value="twiceler">twiceler</option>
                    <option value="Gigabot">Gigabot</option>
                    <option value="Scrubby">Scrubby</option>
                    <option value="Robozilla">Robozilla</option>
                    <option value="ia_archiver">ia_archiver</option>
                    <option value="baiduspider">baiduspider</option>
                    <option value="naverbot">naverbot</option>
                    <option value="yeti">yeti</option>
                    <option value="yahoo-mmcrawler">yahoo-mmcrawler</option>
                    <option value="psbot">psbot</option>
                    <option value="asterias">asterias</option>
                    <option value="yahoo-blogs/v3.9">yahoo-blogs/v3.9</option>
                    <option value="Specify">Specify</option>
                    </select>
                </div>

                <div class="d-flex flex-column box-m">
                    <input name="rule" value="/" class="rule-input form-control">
                </div>

                <div class="d-flex flex-column box-m">
                    <input class="my-1 remove-directive btn btn-sm btn-danger" type="button" value="Remove Directive">
                </div>
            </div>`);

                    $('#robotsContent').val('');
                });


            });

            //download
            function downloadFile() {
                const content = document.getElementById('robotsContent').value;
                const blob = new Blob([content], {
                    type: 'text/plain'
                });
                const link = document.createElement('a');
                link.download = 'robots.txt';
                link.href = window.URL.createObjectURL(blob);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

                const DownloadRobotsImage = document.getElementById('download-robots-image');
                DownloadRobotsImage.src = "{{ asset('assets/image/freetool/robots/right.png') }}";
            }

            function updateSitemapImage() {
                const sitemapLinkInput = document.getElementById('sitemap-link');
                const sitemapStatusImage = document.getElementById('sitemap-status-image');

                if (sitemapLinkInput.value.trim() === '') {
                    sitemapStatusImage.src = "{{ asset('assets/image/freetool/robots/false.png') }}";
                } else {
                    sitemapStatusImage.src = "{{ asset('assets/image/freetool/robots/right.png') }}";
                }
            }
        </script>
    @endpush
@endsection

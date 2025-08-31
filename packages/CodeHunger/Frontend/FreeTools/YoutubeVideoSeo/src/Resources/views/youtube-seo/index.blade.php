@extends('layouts.app')
@inject('adService', 'App\Services\AdService')

@push('styles')
    <style>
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

        /* steps */
        .single-featured-box {
            height: 85%;
        }

        /* end steps */

        .card-one {
            border: 1px solid #e3e6f0;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .card-header-one {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }
    </style>
@endpush
@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>YouTube SEO Tool: Optimize Videos for Higher Rankings & More Views</h1>
        <p>Our free YouTube SEO checker helps creators maximize visibility with keyword optimization, tag suggestions, and
            ranking analysis. Use these professional SEO tools to improve click-through rates and beat the algorithm.</p>
    </div>

    @include('components.ads.default_tools_ads')

    <div class="mb-5">

        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                    <h1>Complete YouTube SEO Toolkit</h1>
                    <p>This all-in-one SEO optimizer provides everything creators need to improve video performance. Our SEO
                        tools analyze your content and competition to recommend data-driven optimizations.</p>

                    <h5>Keyword SEO Checker</h5>
                    <p>Discover high-traffic, low-competition keywords to target in your titles and descriptions.</p>

                    <h5>Tag Optimization Tool</h5>
                    <p>Generate relevant tags that help YouTube understand and rank your content.</p>

                    <h5>Competitor SEO Analyzer</h5>
                    <p>See what tags and keywords top-ranking videos are using in your niche.</p>

                    <h5>Metadata SEO Optimizer</h5>
                    <p>Get suggestions for optimizing titles, descriptions and transcripts.</p>

                    <h5>Performance Tracker</h5>
                    <p>Monitor how SEO changes affect your impressions and click-through rates.</p>
                </div>
                <div class="col-lg-6 col-sm-12 col-md-12 d-flex justify-content-end my-2">
                    <img src="{{ asset('assets/image/freetool/youtube-seo/banner.webp') }}" alt="YouTube SEO Tools">
                </div>
            </div>
        </div>

        @include('components.ads.default_tools_ads')
        <!-- Start Steps Area -->
        <section class="featured-services-area ptb-100 pt-0">
            <div class="container">
                <div class="section-title">
                    <h2>How to make a Youtube Seo Optimizer</h2>
                </div>

                <div class="row">
                    <div class="col-lg-4 col-sm-6 col-md-6">
                        <div class="single-featured-box">
                            <div class="icon">
                                <img class="p-1 mb-2" style="height: 50px;"
                                    src="{{ asset('assets/image/freetool/steps/input.png') }}" />
                            </div>
                            <h3>1. Enter YouTube Video Link</h3>
                            <p>In the provided input field, enter the URL of the YouTube video you want to analyze. Ensure
                                that the URL is valid. An error message will appear if the URL is not valid.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-md-6">
                        <div class="single-featured-box">
                            <div class="icon color-facd60">
                                <img class="p-1 mb-2" style="height: 50px;"
                                    src="{{ asset('assets/image/freetool/steps/view-3.png') }}" />
                            </div>

                            <h3>2. View SEO Details</h3>
                            <p>Click on the "Show Details" button. The tool will process the video link and display
                                actionable insights regarding titles, tags, and descriptions to enhance your video's SEO.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-md-6 offset-lg-0 offset-md-3 offset-sm-3">
                        <div class="single-featured-box">
                            <div class="icon color-1ac0c6">
                                <img class="p-2 mb-2" style="height: 50px;"
                                    src="{{ asset('assets/image/freetool/Qr code/downloads.png') }}" />
                            </div>
                            <h3>3.Download Audio or Thumbnail</h3>
                            <p>If needed, use the options to download the audio of the video or retrieve the thumbnail
                                image. Follow the instructions on the respective sections for a seamless experience.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Steps Area -->
    </div>

    @include('components.ads.default_tools_ads')

    <div class="container my-2">
        <!-- Loading -->
        <div class="modal fade show" id="LoadSpinner" tabindex="-1" role="dialog" aria-labelledby="emailModalLabel"
            aria-hidden="true" style="background: #00000026;display: none;">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="d-flex align-items-center">
                            <strong>Loading...</strong>
                            <div class="spinner-border ms-auto" role="status" aria-hidden="true"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--End  Loading -->

        <!-- Youtube Video Link Enter -->
        <div class="card-one p-5">
            <div class="card-body-one">
                <h1 class="d-flex justify-content-center my-3">Youtube SEO</h1>
                <form method="GET" action="{{ route('youtube-seo-download-details') }}" id="youtube-form">
                    <div class="mb-3">
                        <label class="m-2">Enter Youtube Video Link:-</label>
                        <input type="text" class="form-control @error('url') is-invalid @enderror" name="url"
                            value="{{ old('url') }}" />
                        @error('url')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-warning w-100">Show Details</button>
                </form>
            </div>
        </div>
        <!--End Youtube Video Link Enter -->

    </div>

    @include('components.ads.default_tools_ads')

    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">YouTube SEO FAQ</span>
                <h2>YouTube SEO Tools Questions Answered</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/youtube-seo/faq.jpg') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>YouTube SEO Optimization Guide</h2>
                    <p>Get the most from our SEO tools with answers to common optimization questions.</p>
                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How does this SEO checker improve my rankings?
                                </a>
                                <p class="accordion-content show">Our tool analyzes your video against YouTube's ranking
                                    factors and top competitors, suggesting specific optimizations to improve search
                                    visibility and suggested video placement.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What SEO tools are included?
                                </a>
                                <p class="accordion-content">The toolkit includes keyword research, tag generator,
                                    competitor analyzer, metadata optimizer, and performance tracker - everything needed for
                                    complete YouTube SEO.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I check my existing video's SEO score?
                                </a>
                                <p class="accordion-content">Yes! Paste any YouTube URL to get an instant SEO audit with
                                    actionable improvement suggestions.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How often should I use these SEO tools?
                                </a>
                                <p class="accordion-content">For best results, run our SEO checker when uploading new videos
                                    and re-analyze older content monthly to maintain rankings.</p>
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
    @include('youtubevideoseo::youtube-seo.schema-js')
    <script>
        document.getElementById('youtube-form').addEventListener('submit', function() {
            document.getElementById('LoadSpinner').style.display = 'block';
            document.body.style.background = '#eee';
            document.body.style.cursor = 'not-allowed';
        });
    </script>
@endpush

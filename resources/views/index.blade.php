@extends('layouts.app')

@push('seo')
    @include('index-partial.schema-js')
@endpush

@section('content')
    <!-- Start Main Banner Area -->
    @include('index-partial.banner')
    <!-- End Main Banner Area -->

     <!-- Start Free tool -->
    @include('index-partial.free-tool')
    <!-- End Free tool -->

    <!-- Start Services Area -->
    @include('index-partial.service')
    <!-- End Services Area -->

    <!-- Start Case Studies Area -->
    @include('index-partial.case-studies')
    <!-- End Case Studies Area -->

    <!-- Start Overview Area -->
    @include('index-partial.overview')
    <!-- End Overview Area -->

    <!-- Project area -->
    {{-- @include('repeat-partial.our-works') --}}
    @include('index-partial.project')
    <!-- End project area -->

    <!-- our expert team --->
    {{-- @include('index-partial.team') --}}
    <!--our expert team end --->

    <!-- Start Feedback Area -->
    @include('index-partial.feedback')
    <!--end feedback area-->


    <!-- Start Fun Facts Area -->
    @include('index-partial.fun-fact')

    <!-- End Fun Facts Area -->
    <!-- Start Feedback Area google-->
    {{-- @include('index-partial.google') --}}
    <!-- End Feedback Area -->
    <!-- Pricing Area -->
    @include('repeat-partial.pricing')
    <!-- End Pricing Area -->
    <section class="subscribe-area bg-F4F7FC">
        <div class="subscribe-inner-area lets-work jarallax" data-jarallax='{"speed": 0.3}'>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <span class="sub-title">READY TO DO THIS</span>
                        <h2>Let's get to work!</h2>
                    </div>
                    <div class="col-lg-6">
                        <div class="contact-btn">
                            @include('repeat-partial.contact-us-button')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Lets work Area -->
    <!-- Start Partner Area -->
    @include('index-partial.client')
    <!-- End Partner Area -->

    <!-- Start Latest Blogs Area -->
    @include('index-partial.blog')
    <!-- End Latest Blogs Area -->


    @include('popups.leads-popup')
@endsection

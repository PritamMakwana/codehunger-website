@extends('layouts.app')
@section('content')
@include('layouts.title')

{{-- <section class="contact-area ptb-100">
    <div class="container">
        <div class="section-title">
            <span class="sub-title">Contact Us</span>
            <h2>Drop us Message for any Query</h2>
            <p>If you are here, which means you are really wanted to acquire one of our services, Don't hesitate to
                contact us, We always provide free consultation.</p>
        </div>

        <div class="row align-items-center">
            <div class="col-lg-4 col-md-4">
                <div class="contact-image">
                    <img src="{{url('assets/image/contact.png')}}" alt="image">
                </div>
            </div>

            <div class="col-lg-8 col-md-8">
                <div class="contact-form">
                    <form id="contactForm" novalidate="true">
                        <meta name="_token" content="{{ csrf_token() }}">
                        <div class="row">
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="text" name="name" id="name" class="form-control" required=""
                                        data-error="Please enter your name" placeholder="Name">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="email" name="email" id="email" class="form-control" required=""
                                        data-error="Please enter your email" placeholder="Email">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="text" name="phone_number" id="phone_number" required=""
                                        data-error="Please enter your number" class="form-control" placeholder="Phone">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <select class="form-control" required="" id="msg_subject" data-error="Please choose one subject">
                                        <option value="" selected>Choose One Subject</option>
                                        <option value="enquiry">Enquiry</option>
                                        <option value="join-codehunger">Join CodeHunger</option>
                                    </select>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="form-group">
                                    <textarea name="message" class="form-control" id="message" cols="30" rows="5"
                                        required="" data-error="Write your message"
                                        placeholder="Your Message"></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <button type="submit" class="default-btn disabled"
                                    style="pointer-events: all; cursor: pointer;">Send Message <span></span></button>
                                <div id="msgSubmit" class="h3 text-center hidden"></div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section> --}}

@include('pages.services.website-development.partial.why-choose-us')
@include('pages.services.website-development.partial.webdevelopment-services')
@include('repeat-partial.our-works')
<div class="section-title negative-mt-6">
    <div class="more-work">
        <a rel="nofollow" href="{{url('our-works')}}" class="default-btn">
            View More Project <span></span>
        </a>
    </div>
</div>
@include('pages.services.website-development.partial.website-development-process')
@include('pages.services.website-development.partial.website-development-faq')

@push('scripts')
@include('pages.services.website-development.schema-js')
@endpush
@endsection
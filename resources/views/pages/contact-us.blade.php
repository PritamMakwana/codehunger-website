@extends('layouts.app')
@section('content')
@include('layouts.title')
<section class="contact-area ptb-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="contact-info-box">
                    <div class="icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>

                    <h3>Email Here</h3>
                    <p><a href="mailto:hungerforcode@gmail.com">hungerforcode@gmail.com</a></p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="contact-info-box">
                    <div class="icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>

                    <h3>Location Here</h3>
                    <p><a href="https://shorturl.at/OSV29" target="_blank">Rai Jai Krishna Road, Gurhatta Patna City</a>
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6 offset-lg-0 offset-md-3 offset-sm-3">
                <div class="contact-info-box">
                    <div class="icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>

                    <h3>Call Here</h3>
                    <p><a href="tel:+919470759951">+91 9470759951</a></p>
                </div>
            </div>
        </div>

        <div class="section-title">
            <span class="sub-title">Contact Us</span>
            <h2>Drop us Message for any Query</h2>
            <p>If you are here, which means you are really wanted to acquire one of our services, Don't hesitate to
                contact us, We always provide free consultation.</p>
        </div>

        <div class="row align-items-center">
            <div class="col-lg-4 col-md-4">
                <div class="contact-image">
                    <img src="assets/image/contact.png" alt="image">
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
                                        <option value="Enquiry">Enquiry</option>
                                        <option value="Join-Codehunger">Join CodeHunger</option>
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
</section>
@endsection

@extends('layouts.app')
@section('content')
@include('layouts.title')

<section class="why-choose-area ptb-100">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-12">
                <div class="why-choose-content">
                    <span class="sub-title">Why Choose Us</span>
                    <h2>For your website development/designing project</h2>
                    <p>Well if you search the internet, there are lot many people who is providing the same services, that's why we have clarified the points below , why to choose us over others</p>

                    <div class="features-text">
                        <h4><i class="fa fa-check" aria-hidden="true"></i> Hour base development</h4>
                        <p>We work on the hour basis, and our rate is only <b>$5 per hour</b>, you only have to pay for the hours which have worked</p>
                    </div>
                    <div class="features-text">
                        <h4><i class="fa fa-check" aria-hidden="true"></i> No charges for bug</h4>
                        <p>If we have create some feature in your website, and bug is coming out then that bug will be fixed for free.</p>
                    </div>
                    <div class="features-text">
                        <h4><i class="fa fa-check" aria-hidden="true"></i> No Maintaince Charge</h4>
                        <p>Yes it's true we doesn't charge anything for maintaince, we only send you the bill when we work on your project</p>
                    </div>
                    <div class="features-text">
                        <h4><i class="fa fa-check" aria-hidden="true"></i> Signed NDA</h4>
                        <p>We always signed NDA(Non-Disclosure Agreement) for all our projects, so that you must be relaxed that your confidential data won't shared with anyone.</p>
                    </div>
                    <div class="features-text">
                        <h4><i class="fa fa-check" aria-hidden="true"></i> Project Safety Assurance</h4>
                        <p>Our company is registered under <b>Minister of Corporate Affairs with CIN:U72501BR2021PTC050333</b>, so definetly we never flew away with your project, on the side we always use version control(git, bitbucket) for the project backup</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="why-choose-image">
                    <img src="{{url('assets/image/why-choose-img1.png')}}" alt="image">
                </div>
            </div>
        </div>
    </div>
</section>


<section class="features-area ptb-100 pt-0">
    <div class="container">
        <div class="section-title">
            <span class="sub-title">Our Features</span>
            <h2>We always try to understand customers expectation</h2>
        </div>

        <div class="tab features-list-tab">
            <ul class="tabs active">
                <li class="current"><a href="#" class="bg-fa7070">
                    <i class="fa fa-trophy"></i>
                    <span>User Experience</span>
                </a></li>
                
                <li class=""><a href="#" class="bg-00aeff">
                    <i class="fa fa-trophy"></i>
                    <span>Product Design</span>
                </a></li>
                
                <li class=""><a href="#" class="bg-c679e3">
                    <i class="fa fa-trophy"></i>
                    <span>Digital Marketing</span>
                </a></li>
                
                <li class=""><a href="#" class="bg-eb6b3d">
                    <i class="fa fa-trophy"></i>
                    <span>Branding</span>
                </a></li>
                
                <li class=""><a href="#">
                    <i class="fa fa-trophy"></i>
                    <span>Development</span>
                </a></li>
                
                <li class=""><a href="#" class="bg-f78acb">
                    <i class="fa fa-trophy"></i>
                    <span>Marketing</span>
                </a></li>
            </ul>

            <div class="tab_content">
                <div class="tabs_item" style="">
                    <div class="features-overview">
                        <div class="overview-content">
                            <div class="content">
                                <span class="sub-title">Define Your Choices</span>
                                <h2>User Experience</h2>
                                <p>We believe brand interaction is key in communication. Real innovations and a positive customer experience are the heart of successful communication. No fake products and services. The customer is king, their lives and needs are the inspiration.</p>

                                <ul class="features-list">
                                    <li><span><i class="fa fa-check"></i> Open Source</span></li>
                                    <li><span><i class="fa fa-check"></i> Optimal Choice</span></li>
                                    <li><span><i class="fa fa-check"></i> High Security</span></li>
                                    <li><span><i class="fa fa-check"></i> Great Advices</span></li>
                                    <li><span><i class="fa fa-check"></i> Creative Layout</span></li>
                                    <li><span><i class="fa fa-check"></i> Super Responsive</span></li>
                                </ul>
                            </div>
                        </div>

                        <div class="overview-image">
                            <div class="image">
                                <img src="{{url('assets/image/feature-image/1.png')}}" alt="image">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabs_item" style="display: none;">
                    <div class="features-overview">
                        <div class="overview-image">
                            <div class="image">
                                <img src="{{url('assets/image/feature-image/2.png')}}" alt="image">
                            </div>
                        </div>

                        <div class="overview-content">
                            <div class="content">
                                <span class="sub-title">Define Your Choices</span>
                                <h2>Product Design</h2>
                                <p>We believe brand interaction is key in communication. Real innovations and a positive customer experience are the heart of successful communication. No fake products and services. The customer is king, their lives and needs are the inspiration.</p>

                                <ul class="features-list">
                                    <li><span><i class="fa fa-check"></i> Open Source</span></li>
                                    <li><span><i class="fa fa-check"></i> Optimal Choice</span></li>
                                    <li><span><i class="fa fa-check"></i> High Security</span></li>
                                    <li><span><i class="fa fa-check"></i> Great Advices</span></li>
                                    <li><span><i class="fa fa-check"></i> Creative Layout</span></li>
                                    <li><span><i class="fa fa-check"></i> Super Responsive</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabs_item" style="display: none;">
                    <div class="features-overview">
                        <div class="overview-content">
                            <div class="content">
                                <span class="sub-title">Define Your Choices</span>
                                <h2>Digital Marketing</h2>
                                <p>We believe brand interaction is key in communication. Real innovations and a positive customer experience are the heart of successful communication. No fake products and services. The customer is king, their lives and needs are the inspiration.</p>

                                <ul class="features-list">
                                    <li><span><i class="fa fa-check"></i> Open Source</span></li>
                                    <li><span><i class="fa fa-check"></i> Optimal Choice</span></li>
                                    <li><span><i class="fa fa-check"></i> High Security</span></li>
                                    <li><span><i class="fa fa-check"></i> Great Advices</span></li>
                                    <li><span><i class="fa fa-check"></i> Creative Layout</span></li>
                                    <li><span><i class="fa fa-check"></i> Super Responsive</span></li>
                                </ul>
                            </div>
                        </div>

                        <div class="overview-image">
                            <div class="image">
                                <img src="{{url('assets/image/feature-image/3.png')}}" alt="image">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="tabs_item" style="display: none;">
                    <div class="features-overview">
                        <div class="overview-image">
                            <div class="image">
                                <img src="{{url('assets/image/feature-image/4.png')}}" alt="image">
                            </div>
                        </div>
                        
                        <div class="overview-content">
                            <div class="content">
                                <span class="sub-title">Define Your Choices</span>
                                <h2>Branding</h2>
                                <p>We believe brand interaction is key in communication. Real innovations and a positive customer experience are the heart of successful communication. No fake products and services. The customer is king, their lives and needs are the inspiration.</p>

                                <ul class="features-list">
                                    <li><span><i class="fa fa-check"></i> Open Source</span></li>
                                    <li><span><i class="fa fa-check"></i> Optimal Choice</span></li>
                                    <li><span><i class="fa fa-check"></i> High Security</span></li>
                                    <li><span><i class="fa fa-check"></i> Great Advices</span></li>
                                    <li><span><i class="fa fa-check"></i> Creative Layout</span></li>
                                    <li><span><i class="fa fa-check"></i> Super Responsive</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="tabs_item" style="display: none;">
                    <div class="features-overview">
                        <div class="overview-content">
                            <div class="content">
                                <span class="sub-title">Define Your Choices</span>
                                <h2>Development</h2>
                                <p>We believe brand interaction is key in communication. Real innovations and a positive customer experience are the heart of successful communication. No fake products and services. The customer is king, their lives and needs are the inspiration.</p>

                                <ul class="features-list">
                                    <li><span><i class="fa fa-check"></i> Open Source</span></li>
                                    <li><span><i class="fa fa-check"></i> Optimal Choice</span></li>
                                    <li><span><i class="fa fa-check"></i> High Security</span></li>
                                    <li><span><i class="fa fa-check"></i> Great Advices</span></li>
                                    <li><span><i class="fa fa-check"></i> Creative Layout</span></li>
                                    <li><span><i class="fa fa-check"></i> Super Responsive</span></li>
                                </ul>
                            </div>
                        </div>

                        <div class="overview-image">
                            <div class="image">
                                <img src="{{url('assets/image/feature-image/5.png')}}" alt="image">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="tabs_item" style="display: none;">
                    <div class="features-overview">
                        <div class="overview-image">
                            <div class="image">
                                <img src="{{url('assets/image/feature-image/6.png')}}" alt="image">
                            </div>
                        </div>

                        <div class="overview-content">
                            <div class="content">
                                <span class="sub-title">Define Your Choices</span>
                                <h2>Marketing</h2>
                                <p>We believe brand interaction is key in communication. Real innovations and a positive customer experience are the heart of successful communication. No fake products and services. The customer is king, their lives and needs are the inspiration.</p>

                                <ul class="features-list">
                                    <li><span><i class="fa fa-check"></i> Open Source</span></li>
                                    <li><span><i class="fa fa-check"></i> Optimal Choice</span></li>
                                    <li><span><i class="fa fa-check"></i> High Security</span></li>
                                    <li><span><i class="fa fa-check"></i> Great Advices</span></li>
                                    <li><span><i class="fa fa-check"></i> Creative Layout</span></li>
                                    <li><span><i class="fa fa-check"></i> Super Responsive</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="shape-img7"><img src="{{url('assets/image/7.png')}}" alt="image"></div>
    <div class="shape-img2"><img src="{{url('assets/image/2.svg')}}" alt="image"></div>
    <div class="shape-img3"><img src="{{url('assets/image/3.svg')}}" alt="image"></div>
    <div class="shape-img4"><img src="{{url('assets/image/4.png')}}" alt="image"></div>
</section>




<section class="why-choose-area">
    <div class="container">
        <div class="services-details-overview mt-2">
            <div class="services-details-image wow animate__ animate__fadeInUp animated" style="visibility: visible; animation-name: fadeInUp;">
                <img src="{{url('assets/image/why-choose-img1.png')}}" alt="image">
            </div>
        
            <div class="services-details-desc">
                <h2>Some Quick Reply To Your Questions</h2>
                <p>Below we have added some questions which comes inside the mind before starting any website development project, as they are also mostly asked question by client, for the self help we have added the answer to those questions</p>
        
                <div class="services-details-accordion">
                    <ul class="accordion">
                        <li class="accordion-item">
                            <a class="accordion-title active" href="javascript:void(0)">
                                <i class="fas fa-plus"></i>
                                Which language you use for website development?
                            </a>
        
                            <p class="accordion-content show">For the website development in terms for the frontend we can proceed with Vue.js Or Html for the backend we use PHP based <b>framework Laravel.</b>In nowadays laravel is best framework ever exists in terms of website development, application built with laravel is fast and highly secured.</p>
                        </li>
                        
                        <li class="accordion-item">
                            <a class="accordion-title" href="javascript:void(0)">
                                <i class="fas fa-plus"></i>
                                Which stack do you use for the development of entire web application?
                            </a>
        
                            <p class="accordion-content">We use LAMP stack, I know people's are crazy towards mern stack, but we don't really suggest to create application with mern, because mern is way to costier, Major reason behind choosing LAMP stack is that it is totally open sources, large communtiy support, already 1000 of large application has been built using <b>LAMP(LINUX, APACHE, MYSQL, PHP).</b></p>
                        </li>
        
                        <li class="accordion-item">
                            <a class="accordion-title" href="javascript:void(0)">
                                <i class="fas fa-plus"></i>
                                On what basis my project price been calculated?
                            </a>
        
                            <p class="accordion-content">Project price is calculated on the basis of the feature provided by you, we create the project budget <b>@$5/per hour only.</b> once the project is being started will send you the daily basis from our time tracker system, on the other side you also have the access of codehunger portal, from where you can check all the work details.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>



@endsection
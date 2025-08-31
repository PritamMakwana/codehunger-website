@extends('layouts.app')
@section('content')
@include('layouts.title')
<section class="about-area ptb-100">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-12">
                <div class="about-image">
                    <img src="assets/image/about-img1.png" alt="image">
                </div>
            </div>

            <div class="col-lg-6 col-md-12">
                <div class="about-content">
                    <h2>Why Join CodeHunger?</h2>
                    <p>We believe in “growing up the talent rather than buying one”.We Love to contribute and build talents in the industry since 2020.Our work flow is totally based on waterflow model.</p>

                    <ul class="features-list">
                        <li><span><i class="fas fa-check"></i> Flexible Working Hours</span></li>
                        <li><span><i class="fas fa-check"></i> 5 days a week</span></li>
                        <li><span><i class="fas fa-check"></i> Paid Leave</span></li>
                        <li><span><i class="fas fa-check"></i> Work from home facility</span></li>
                        <li><span><i class="fas fa-check"></i> Work Life Balance</span></li>
                        <li><span><i class="fas fa-check"></i> Work on latest technology</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row align-items-center mt-5">
            <div class="col-lg-6 col-md-12">
                <div class="about-content">
                    <h2>Endless Learning Opportunities</h2>
                    <p>Learning should be a continuous part of life. Building talent involves endless learning opportunities. CodeHunger is active in adopting various ways to enhance the skills of the employees.</p>
                    <p>Meetups, regular training sessions, and career counselling is the backbone of our training procedure. Learning and teaching are the co- existential relationship of the team regardless of the designation.
                    </p>
                    <p>We believe in getting better every day as learning is the pillar of our existence.</p>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="about-image">
                    <img src="assets/image/endless-learning.png" alt="image">
                </div>
            </div>
        </div>
        
        <section class="subscribe-area pb-100 mt-5">
            <div class="container">
                <div class="subscribe-inner-area jarallax" data-jarallax='{"speed": 0.3}'>
                    <div class="subscribe-content">
                        <span class="sub-title">Did Above things excite you?</span>
                        <h2>You are only a step away to join CodeHunger</h2>
                        <div class="contact-btn">
                            <a href="{{url('contact-us')}}" class="default-btn">
                                Join CodeHunger 
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
    </div>

    <div class="shape-img3"><img src="assets/image/3.svg" alt="image"></div>
    <div class="shape-img2"><img src="assets/image/2.svg" alt="image"></div>
</section>

@endsection
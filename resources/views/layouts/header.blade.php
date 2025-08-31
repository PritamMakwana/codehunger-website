<!----loader------->
{{-- <div class="preloader">
    <div class="loader">
        <div class="shadow"></div>
        <div class="box"></div>
    </div>
</div> --}}


<!----header------->
<div class="navbar-area">
    <div class="aronix-responsive-nav">
        <div class="container">
            <div class="aronix-responsive-menu">
                <div class="logo">
                    <a rel="nofollow" href="/">
                        <img src="{{ asset('assets/image/logo.png') }}" alt="logo">
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="aronix-nav">
        <div class="container">
            <nav class="navbar navbar-expand-md navbar-light">
                <a class="navbar-brand" rel="nofollow" href="/">
                    <img src="{{ asset('assets/image/logo.png') }}" alt="logo">
                </a>
                <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a href="#"
                                class="nav-link
                                {{ Illuminate\Support\Str::contains(url()->current(), 'about-Us') ? ' active' : '' }}
                                {{ Illuminate\Support\Str::contains(url()->current(), 'careers') ? ' active' : '' }}
                                {{ Illuminate\Support\Str::contains(url()->current(), 'contact-us') ? ' active' : '' }}">
                                Company <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="{{ url('/') }}" class="nav-link ">
                                        Home
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('about-us') }}" class="nav-link ">
                                        About Us
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('careers') }}"
                                        class="nav-link
                                        ">
                                        Careers
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('contact-us') }}" class="nav-link ">Contact</a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="#"
                                class="nav-link
                                {{ Illuminate\Support\Str::contains(url()->current(), 'our-products') ? ' active' : '' }}
                                {{ Illuminate\Support\Str::contains(url()->current(), 'free-tools') ? ' active' : '' }}">
                                Products <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="dropdown-menu">

                                <li class="nav-item">
                                    <a href="{{ route('our-products') }}" class="nav-link">
                                        Our Products
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('free-tools') }}" class="nav-link">
                                        Free Tool
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="#"
                                class="nav-link
                                {{ Illuminate\Support\Str::contains(url()->current(), 'services') ? ' active' : '' }}
                                {{ Illuminate\Support\Str::contains(url()->current(), 'hire') ? ' active' : '' }}">
                                Services <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="#"
                                        class="nav-link {{ Illuminate\Support\Str::contains(url()->current(), 'services') ? ' active' : '' }}">
                                        Services <i class="fas fa-chevron-down"></i>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li class="nav-item">
                                            <a href="{{ route('services.website-development') }}"
                                                class="nav-link">Website
                                                Development/Designing</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('services.android-app-development') }}"
                                                class="nav-link">Android/IOS app Development</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('services.computer-application-development') }}"
                                                class="nav-link">Computer Application Development</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('services.digital-marketing') }}"
                                                class="nav-link">Digital
                                                Marketing</a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a href="#"
                                        class="nav-link {{ Illuminate\Support\Str::contains(url()->current(), 'hire') ? ' active' : '' }}">
                                        Hire Us <i class="fas fa-chevron-down"></i>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li class="nav-item">
                                            <a href="{{ route('hire.php.developer') }}" class="nav-link">PHP
                                                Developer</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('hire.fullstack.developer') }}" class="nav-link">Full
                                                Stack
                                                Developer</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('hire.laravel.developer') }}" class="nav-link">Laravel
                                                Developer</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('hire.android.developer') }}" class="nav-link">Android
                                                Developer</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('hire.flutter.developer') }}" class="nav-link">Flutter
                                                Developer</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('hire.vuejs.developer') }}" class="nav-link">Vue Js</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('hire.reactnative.developer') }}" class="nav-link">React
                                                Native</a>
                                        </li>
                                        {{-- <li class="nav-item">
                                            <a href="{{route('hire.digital.marketer')}}" class="nav-link">Digital Marketer</a>
                                        </li> --}}
                                    </ul>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('pricing') }}"
                                class="nav-link {{ Illuminate\Support\Str::contains(url()->current(), 'pricing') ? ' active' : '' }}">
                                Pricing
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="#"
                                class="nav-link
                             {{ Illuminate\Support\Str::contains(url()->current(), 'our-blogs') ? ' active' : '' }}
                             {{ Illuminate\Support\Str::contains(url()->current(), 'our-works') ? ' active' : '' }}">
                                Resources <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="{{ route('our-blogs') }}" class="nav-link">
                                        Blogs
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('our-works') }}" class="nav-link">
                                        Our Works
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <button type="button" data-bs-toggle="modal" data-bs-target="#start-project-modal"
                                class="btn btn-danger btn-sm
                                ">Start
                                a <span class="blink">Project</span></button>
                        </li>

                    </ul>
                    <div class="others-options">
                        <div class="burger-menu">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div>
<div class="sidebar-modal">
    <div class="sidebar-modal-inner">
        <div class="sidebar-about-area">
            <div class="title">
                <h2>About Us</h2>
                <p>We, at CodeHunger (a web solutions and mobile app development company), understand the importance and
                    results of having aptly developed websites with great web design and user experience. Our web
                    development is optimized for search engines to get more website traffic or you can say SEO friendly,
                    for social media and digital marketing.</p>
            </div>
        </div>
        <div class="sidebar-instagram-feed">
            <h2>Contact Us</h2>
            <p>Our Company is located at the heart of bihar patna city, Our Company Address is Rai Jai Krishna Road,
                Gurhatta Patna City, Near Shiv Mandir - 800008</p>
            {{-- <h2>Project Thumbnail</h2>
            <ul>
                <li><a rel="nofollow" href="single-blog.html" target="_blank"><img src="{{ asset('assets/image/prj1.jpg') }}" alt="image"></a></li>
                <li><a rel="nofollow" href="single-blog.html" target="_blank"><img src="{{ asset('assets/image/prj1.jpg') }}" alt="image"></a></li>
                <li><a rel="nofollow" href="single-blog.html" target="_blank"><img src="{{ asset('assets/image/prj1.jpg') }}" alt="image"></a></li>
                <li><a rel="nofollow" href="single-blog.html" target="_blank"><img src="{{ asset('assets/image/prj1.jpg') }}" alt="image"></a></li>
            </ul> --}}
        </div>
        <div class="sidebar-contact-area">
            <div class="contact-info">
                <div class="contact-info-content">
                    <h2>
                        Call Us <a rel="nofollow" href="tel:+919470759951">+91 9470759951</a>
                        <span>OR</span>
                        Mail Us <a rel="nofollow" href="mailto:hungerforcode@gmail.com"
                            style="color: #dc133b;">hungerforcode@gmail.com</a>
                    </h2>
                    <ul class="social">
                        <li><a rel="nofollow" href="https://twitter.com/codehunger2"><i
                                    class="fab fa-twitter"></i></a></li>
                        <li><a rel="nofollow" href="https://www.facebook.com/codehunger"><i
                                    class="fab fa-facebook-f"></i></a></li>
                        <li><a rel="nofollow" href="https://www.instagram.com/code_hunger/?hl=en"><i
                                    class="fab fa-instagram"></i></a></li>
                        <li><a rel="nofollow" href="https://in.linkedin.com/in/code-hunger-7060b1203"
                                rel="nofollow"><i class="fab fa-linkedin"></i></a></li>
                        <li><a rel="nofollow" href="https://youtube.com/codehunger"><i
                                    class="fab fa-youtube"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <span class="close-btn sidebar-modal-close-btn"><i class="fa fa-times" aria-hidden="true"></i></span>
    </div>
</div>

@push('scripts')
    <script>
        function blink_text() {
            $('.blink').fadeOut(500);
            $('.blink').fadeIn(500);
        }
        $(function() {
            setInterval(blink_text, 1200);
        });
    </script>
@endpush

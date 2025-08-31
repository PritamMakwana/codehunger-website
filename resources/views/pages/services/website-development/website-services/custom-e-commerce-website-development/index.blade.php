@extends('layouts.app')
@section('content')
    @include('layouts.title')

    <!-- section 1 -->
    <section class="why-choose-area ptb-100">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12">
                    <div class="why-choose-content">
                        <span class="sub-title">Custom E‑commerce Website Development</span>
                        <h2>Empowering Your Online Store with Tailor‑Made Solutions</h2>

                        <p>In today’s digital marketplace, a one‑size‑fits‑all E‑commerce platform just won’t cut it.
                            Businesses need websites that deliver seamless shopping experiences, reflect unique brand
                            identity, and scale with growth. Our Custom E‑commerce Website Development service is designed
                            to transform your vision into a powerful, user-centric online store that drives conversions and
                            customer satisfaction.</p>
                        <h3>Why Choose Custom Over Template</h3>

                        <div class="features-text">
                            <h4><i class="fa fa-check" aria-hidden="true"></i>Unique Brand Identity</h4>
                            <p>Templates often feel generic. A custom site ensures your colors, fonts, imagery, and voice
                                are truly yours.</p>
                        </div>
                        <div class="features-text">
                            <h4><i class="fa fa-check" aria-hidden="true"></i>Optimized User Experience</h4>
                            <p>Every brand has unique audiences. We design intuitive navigation, smart flows, and journeys
                                tailored to your customers.</p>
                        </div>
                        <div class="features-text">
                            <h4><i class="fa fa-check" aria-hidden="true"></i>Performance & Scalability</h4>
                            <p>Custom code is lean and efficient, ensuring fast loading and smoother experiences even as
                                your traffic grows.</p>
                        </div>
                        <div class="features-text">
                            <h4><i class="fa fa-check" aria-hidden="true"></i>Security & Compliance</h4>
                            <p>We build secure systems with encrypted payment, PCI compliance, and proactive guardrails
                                against threats.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <div class="why-choose-image">
                        <img src="{{ asset('assets/image/web-development/website-services/custom-e‑commerce-website-development/sec-1.jpg') }}"
                            alt="image">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- section 2 -->
    <section class="overview-area ptb-100">
        <div class="container">
            <div class="section-title">
                <h2> Our Development Process</h2>
                <p>Below we are just showing, what kinds of website we are developing, how it is useful for your businees
                </p>
            </div>

            <div class="overview-box it-overview">
                <div class="overview-content">
                    <div class="content">
                        <h2>Discovery & Planning</h2>
                        <ul>
                            <li>Business Goals</li>
                            <li>Target Audience & Personas</li>
                            <li>Competitor Research</li>
                            <li>Feature Roadmap & Tech Stack</li>
                        </ul>
                    </div>
                </div>
                <div class="overview-image">
                    <div class="assets/image">
                        <img src="{{ asset('assets/image/web-development/website-services/custom-e‑commerce-website-development/Discovery_Planning.png') }}"
                            alt="assets/image" alt="image">
                    </div>
                </div>
            </div>

            <div class="overview-box it-overview">
                <div class="overview-image">
                    <div class="assets/image">
                        <img src="{{ asset('assets/image/web-development/website-services/custom-e‑commerce-website-development/UX_UI_Design.jpeg
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        ') }}"
                            alt="assets/image" alt="image">
                    </div>
                </div>
                <div class="overview-content">
                    <div class="content">
                        <h2>UX/UI Design</h2>
                        <p>High‑fidelity mockups blending aesthetics with usability:</p>
                        <ul>
                            <li>Homepage, Category, Product, Cart, Checkout pages</li>
                            <li>Mobile‑first design, responsive layout</li>
                            <li>Accessibility and cross‑browser testing</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="overview-box it-overview">
                <div class="overview-content">
                    <div class="content">
                        <h2>Development & Coding</h2>
                        <p>Implemented using:</p>
                        <ul>
                            <li><b>Front‑end:</b> HTML5, CSS3, JS, React or Vue (optional SPA features)</li>
                            <li><b>Back‑end:</b> Node.js, Laravel, or Django (based on your needs)</li>
                            <li><b>Database:</b> MySQL, PostgreSQL, or MongoDB</li>
                            <li><b>E‑commerce Engine:</b> Custom-built or headless CMS</li>
                        </ul>
                    </div>
                </div>
                <div class="overview-image">
                    <div class="assets/image">
                        <img src="{{ asset('assets/image/web-development/website-services/custom-e‑commerce-website-development/Development_Coding.jpg') }}"
                            alt="assets/image" alt="image">
                    </div>
                </div>
            </div>

            <div class="overview-box it-overview">
                <div class="overview-image">
                    <div class="assets/image">
                        <img src="{{ asset('assets/image/web-development/website-services/custom-e‑commerce-website-development/Testing_Quality_Assurance.webp') }}"
                            alt="assets/image" alt="image">
                    </div>
                </div>
                <div class="overview-content">
                    <div class="content">
                        <h2>Testing & Quality Assurance</h2>
                        <p>Thorough QA includes:</p>
                        <ul>
                            <li>Unit, integration, UI and usability testing</li>
                            <li>Performance audits (PageSpeed, Lighthouse)</li>
                            <li>Security testing: OWASP checklists</li>
                            <li>Cross-device compatibility</li>
                        </ul>
                    </div>
                </div>
            </div>


            <div class="overview-box it-overview">
                <div class="overview-content">
                    <div class="content">
                        <h2>Launch & Ongoing Support</h2>
                        <p>We manage:</p>
                        <ul>
                            <li>Production deployment (CI/CD pipelines)</li>
                            <li>Domain and hosting configuration</li>
                            <li>Performance monitoring and backups</li>
                            <li>Site improvements based on analytics and user feedback</li>
                        </ul>
                    </div>
                </div>
                <div class="overview-image">
                    <div class="assets/image">
                        <img src="{{ asset('assets/image/web-development/website-services/custom-e‑commerce-website-development/Launch_Ongoing_Support.png') }}"
                            alt="assets/image" alt="image">
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- section 3 -->
    <section class="overview-area ptb-100">
        <div class="container">
            <div class="section-title">
                <h2>Core Features of Our E‑commerce Solutions</h2>
            </div>

            <div class="overview-box it-overview">
                <div class="overview-content">
                    <div class="content">
                        <h6>1.Custom Product Catalog & Variations</h6>
                        <ul>
                            <li>Business Goals</li>
                            <li>Target Audience & Personas</li>
                            <li>Competitor Research</li>
                            <li>Feature Roadmap & Tech Stack</li>
                        </ul>
                        <h6>2.Intuitive Cart & Checkout</h6>
                        <ul>
                            <li>Smart cart with upsells and cross-sells</li>
                            <li>One‑page or multi‑step checkout options</li>
                            <li>Guest checkout, saved carts</li>
                        </ul>
                        <h6>3.Payment & Shipping Integration</h6>
                        <ul>
                            <li>Gateways: Stripe, PayPal, Razorpay, etc.</li>
                            <li>Real-time shipping quotes (DHL, FedEx, India Post)</li>
                            <li>Automated tax and regulatory compliance</li>
                        </ul>
                        <h6>4. User Accounts & Management</h6>
                        <ul>
                            <li>Order history, wishlists, address book, notifications</li>
                            <li>Admin portal for product, order, customer management</li>
                        </ul>
                        <h6>5. Marketing & SEO Tools</h6>
                        <ul>
                            <li>SEO-friendly URLs, metadata, sitemaps</li>
                            <li>Promo codes, discounts, multi-channel campaigns</li>
                        </ul>
                        <h6>6. Analytics & Reporting</h6>
                        <ul>
                            <li>Integrated with Google Analytics, heatmaps</li>
                            <li>Customized dashboards for sales, conversion, user behavior</li>
                        </ul>
                        <h6>7. Mobile‑first & PWA Ready</h6>
                        <ul>
                            <li>Fast, responsive mobile design</li>
                            <li>Progressive Web App (offline support, push notifications)</li>
                        </ul>
                        <h6>8. Headless CMS / API‑Driven Architecture</h6>
                        <ul>
                            <li>Decoupled front and back end for flexibility</li>
                            <li>Omnichannel—sell via web, mobile app, kiosk, IoT</li>
                        </ul>
                    </div>
                </div>
                <div class="overview-image">
                    <div class="assets/image">
                        <img src="{{ asset('assets/image/web-development/website-services/custom-e‑commerce-website-development/sec-3.webp') }}"
                            alt="assets/image" alt="image">
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- section 4 -->
    <section class="overview-area ptb-100">
        <div class="container">
            <div class="section-title">
                <h2>Tech Stack — Your Vision, Our Expertise</h2>
            </div>

            <div class="overview-box it-overview">
                <div class="overview-image">
                    <div class="assets/image">
                        <img src="{{ asset('assets/image/web-development/website-services/custom-e‑commerce-website-development/sec-4.png') }}"
                            alt="assets/image" alt="image">
                    </div>
                </div>
                <div class="overview-content">
                    <div class="content">
                        <p>We work with versatile combinations tailored to your needs:</p>
                        <ul>
                            <li><b>Front‑end:</b> React, Vue.js, Angular, vanilla JS</li>
                            <li><b>Back‑end:</b> Node.js, Express, Laravel, Django</li>
                            <li><b>Database:</b> MySQL, PostgreSQL, MongoDB</li>
                            <li><b>Headless CMS:</b> Strapi, Contentful, Sanity</li>
                            <li><b>Hosting/CDN:</b> AWS, Google Cloud, DigitalOcean, Netlify</li>
                            <li><b>Payments:</b> Stripe, PayPal, Razorpay, CCAvenue, Paytm</li>
                            <li><b>Shipping:</b> ShipRocket, EasyPost, India Post API</li>
                            <li><b>DevOps:</b> Docker, Kubernetes, CI/CD with GitHub Actions</li>
                        </ul>

                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- section 5 -->
    <section class="overview-area ptb-100">
        <div class="container">
            <div class="section-title">
                <h2>Benefits You’ll Gain</h2>
            </div>

            <div class="overview-box it-overview">
                <div class="overview-content">
                    <div class="content">
                        <ul>
                            <li>Brand distinction</b> stand out in a saturated market</li>
                            <li>Performance gains</b> fast load times, SEO boost, reduced bounce rate</li>
                            <li>Highly optimized UX</b> structure that sells, not just functions</li>
                            <li>Flexible architecture</b> easy to modify, scale, or integrate</li>
                            <li>Enhanced trust</b> customization signals commitment to customers</li>
                            <li>Ongoing growth</b> metrics‑driven improvements over time</li>
                        </ul>
                        <p><b>Did you know?</b></p>
                        <p>Sites built with tailored UX see <b>up to 35% higher conversion rates</b> compared to
                            off‑the‑shelf templates.</p>
                    </div>
                </div>
                <div class="overview-image">
                    <div class="assets/image">
                        <img src="{{ asset('assets/image/web-development/website-services/custom-e‑commerce-website-development/sec-5.png') }}"
                            alt="assets/image" alt="image">
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- section 6 -->
    <section class="overview-area ptb-100">
        <div class="container">
            <div class="section-title">
                <h2>Case Studies</h2>
            </div>
            <div class="container">
                <div class="row">

                    <div class="col-lg-4 col-md-6">
                        <div class="single-blog-post">
                            <div class="post-image">
                                <a target="_blank"
                                    href="https://www.codehunger.in/blog/restauranthubbe-from-mollie-integration-to-full-fledged-platform"><img
                                        src="{{ asset('assets/image/web-development/website-services/custom-e‑commerce-website-development/case-1.png') }}"
                                        alt="image"></a>
                            </div>

                            <div class="post-content">
                                <h3><a target="_blank"
                                        href="https://www.codehunger.in/blog/restauranthubbe-from-mollie-integration-to-full-fledged-platform">RestaurantHub.be
                                        – From Mollie Integration to Full-Fledged
                                        Platform</a>
                                </h3>
                                <p>
                                    RestaurantHub.be is a Belgium-based food ordering platform that began with a simple
                                    request: integrate the Mollie payment gateway. The client discovered us through our
                                    YouTube tutorial on Mollie integration in Laravel and reached out via our blog.70%
                                    traffic increase in just 2 months after SEO updates.
                                </p>

                                <a target="_blank"
                                    href="https://www.codehunger.in/blog/restauranthubbe-from-mollie-integration-to-full-fledged-platform"
                                    class="default-btn mt-3">
                                    Read More
                                    <span style="top: 26.85px; left: 90.4px;"></span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="single-blog-post">
                            <div class="post-image">
                                <a target="_blank"
                                    href="https://www.codehunger.in/blog/switchstore-a-one-stop-recharge-ecommerce-app"><img
                                        src="{{ asset('assets/image/web-development/website-services/custom-e‑commerce-website-development/case-2.png') }}"
                                        alt="image"></a>
                            </div>

                            <div class="post-content">
                                <h3><a target="_blank"
                                        href="https://www.codehunger.in/blog/switchstore-a-one-stop-recharge-ecommerce-app">SwitchStore
                                        – A One-Stop Recharge & eCommerce App</a>
                                </h3>
                                <p>
                                    In the digital era where convenience drives innovation, SwitchStore emerged with a clear
                                    mission – to deliver everyday digital services with added value. Designed as a
                                    dual-purpose Android application, SwitchStore allows users to perform mobile, DTH, and
                                    electricity recharges while shopping for electronic products within the same ecosystem.
                                </p>

                                <a target="_blank"
                                    href="https://www.codehunger.in/blog/switchstore-a-one-stop-recharge-ecommerce-app"
                                    class="default-btn mt-3">
                                    Read More
                                    <span style="top: 26.85px; left: 90.4px;"></span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="single-blog-post">
                            <div class="post-image">
                                <a target="_blank"
                                    href="https://www.codehunger.in/blog/case-study-apexpashminacom-empowering-global-fashion-exports-from-nepal-introduction"><img
                                        src="{{ asset('assets/image/web-development/website-services/custom-e‑commerce-website-development/case-3.png') }}"
                                        alt="image"></a>
                            </div>

                            <div class="post-content">
                                <h3><a target="_blank"
                                        href="https://www.codehunger.in/blog/case-study-apexpashminacom-empowering-global-fashion-exports-from-nepal-introduction">Case
                                        Study: ApexPashmina.com – Empowering Global Fashion Exports from Nepal
                                        Introduction</a>
                                </h3>
                                <p>
                                    Apex Pashmina is a premium clothing export company based in Nepal, specializing in the
                                    manufacture and distribution of luxurious pashmina garments. Their primary markets are
                                    in Europe and North America, where they export finely crafted scarves, shawls, and
                                    apparel made from authentic Himalayan cashmere.
                                </p>

                                <a target="_blank"
                                    href="https://www.codehunger.in/blog/case-study-apexpashminacom-empowering-global-fashion-exports-from-nepal-introduction"
                                    class="default-btn mt-3">
                                    Read More
                                    <span style="top: 26.85px; left: 90.4px;"></span>
                                </a>
                            </div>
                        </div>
                    </div>


                </div>
            </div>

        </div>
    </section>

    <!-- section 7 -->
    <section class="overview-area ptb-100">
        <div class="container">
            <div class="section-title">
                <h2>Why Partner With Our Team</h2>
            </div>

            <div class="overview-box it-overview">

                <div class="overview-content">
                    <div class="content">
                        <ul>
                            <h6>Collaborative Partnership</h6>
                            <p>We treat your project like it’s our own, keeping you
                                involved and informed.</p>

                            <h6>Design‑first Approach</h6>
                            <p>Our UI experts prioritize aesthetics and usability from day
                                one.</p>

                            <h6>Performance Obsession</h6>
                            <p>We code for speed, scalability, and sustainability.</p>

                            <h6>Security & GDPR Experts</h6>
                            <p>Handling sensitive data with best practices.</p>

                            <h6>Post‑launch Support</h6>
                            <p>Ongoing monitoring and feature rollouts.</p>
                        </ul>
                    </div>
                </div>
                <div class="overview-image">
                    <div class="assets/image">
                        <img src="{{ asset('assets/image/web-development/website-services/custom-e‑commerce-website-development/sec-7.jpg') }}"
                            alt="assets/image" alt="image">
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- section 8 -->
    <section class="overview-area ptb-100">
        <div class="container">
            <div class="section-title">
                <h2>How to Get Started</h2>
            </div>

            <div class="overview-box it-overview">
                <div class="overview-image">
                    <div class="assets/image">
                        <img src="{{ asset('assets/image/web-development/website-services/custom-e‑commerce-website-development/sec-8.webp') }}"
                            alt="assets/image" alt="image">
                    </div>
                </div>
                <div class="overview-content">
                    <div class="content">
                        <h6>1. Request a Free Consultation</h6>
                        <p>Share your goals, timeline, and budget.</p>
                        <h6>2. Proposal & Roadmap</h6>
                        <p>We deliver a detailed roadmap with milestones and costs.</p>
                        <h6>3. Project Kick‑off</h6>
                        <p>Formalize scope, assign resources, and start discovery.</p>
                        <h6>4. Design & Development Phases</h6>
                        <p>Iterative cycles with your feedback.</p>
                        <h6>5. Launch & Scale</h6>
                        <p>Site goes live, backed by continuous monitoring and improvement.</p>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- Call to Action Section -->
    <section class="cta-area ptb-60">
        <div class="container">
            <div class="cta-box text-center mb-5">
                <h2 class="cta-title">Ready to Launch Your Custom E‑commerce Store?</h2>
                <p class="cta-desc">Drop us a message or book a free consultation. Let’s build a shopping experience as
                    unique as your brand.</p>
                <div class="rm-btn">
                    <a rel="nofollow" href="mailto:hungerforcode@gmail.com" class="default-btn">
                        Get Quote Now
                        <span style="top: 26.85px; left: 90.4px;"></span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- faq -->
    <section class="why-choose-area mb-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Questions Asked By Most Customer</span>
                <h2>Frequently Asked Questions</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ url('assets/image/why-choose-img1.png') }}" alt="image">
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
                                    How long does building a custom E‑commerce site take?
                                </a>
                                <p class="accordion-content show">Typically 12–20 weeks. Complexity, integrations, and
                                    feature depth influence timeline. We'll provide a tailored estimate.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What’s the cost range?
                                </a>
                                <p class="accordion-content">Custom development commonly starts around $25,000 and scales
                                    up with features, integrations, and support. We’ll share a transparent quote aligned
                                    with your budget.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can you migrate from Shopify or WooCommerce?
                                </a>
                                <p class="accordion-content">Absolutely. We’ll transfer product data, customers, orders,
                                    and redirect your URLs to preserve SEO equity.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Will the site work globally?
                                </a>
                                <p class="accordion-content">Yes. We build localization, multi‑currency, tax rules, and
                                    international shipping into full‑scale solutions.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How do we handle ongoing support and updates?
                                </a>
                                <p class="accordion-content">After launch, choose from hourly support plans or a dedicated
                                    retainer, covering maintenance, security, and new features.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Which E‑commerce platform do you build on?
                                </a>
                                <p class="accordion-content">We build from scratch or customize existing stacks. If you
                                    prefer Magento, Shopify Plus, BigCommerce, or WooCommerce, we’ll adapt solutions to fit.
                                </p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Are SEO features included?
                                </a>
                                <p class="accordion-content">Yes—clean URLs, metadata, sitemaps, schema markup, performance
                                    tuning, and even content consulting are part of our deliverables.</p>
                            </li>
                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What security measures do you implement?
                                </a>
                                <p class="accordion-content">We implement secure code, SSL, input sanitization,
                                    vulnerability testing, firewall integration, and optional WAF/monitoring tools.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>




    @push('scripts')
        @include('pages.services.website-development.website-services.custom-e-commerce-website-development.schema-js')
    @endpush
@endsection

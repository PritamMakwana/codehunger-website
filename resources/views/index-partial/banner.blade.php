<div class="it-banner mt-50">
    <div class="d-table">
        <div class="d-table-cell">
            <div class="container mt-50">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="banner-content">
                            <h1>Leading Website and Mobile App Development Company in India, USA, and UK
                            </h1>
                            <p>Partner with a top-rated website and mobile app development company serving India, the USA, and the UK. We deliver custom websites, innovative mobile apps, and digital solutions tailored to grow your business globally.</p>
                           
                            <div class="banner-btn">
                                {{-- @if (detectCountry() != 'India')
                                <a rel="nofollow"
                                    href="mailto:hungerforcode@gmail.com?subject=Intrested in develop website with you!"
                                    class="default-btn me-3">
                                    Email hungerforcode@gmail.com
                                </a>
                                @else
                                <a rel="nofollow" href="tel:09470759951" class="default-btn me-3">
                                    Call +91 9470759951
                                </a>
                                @endif
                                <a rel="nofollow"
                                    href="https://wa.me/919470759951?text=Hello%2C%20I%20have%20a%20question%20about%20your%20service%2C%20Can%20you%20please%20help%20me%3F"
                                    class="default-btn me-3" target="_blank">
                                    <i class="fab fa-whatsapp" style="font-size: 19px;margin-right: 10px;"></i> Whatsapp
                                </a> --}}
                            </div>
                        </div>
                         <form>
                                <input type="email" class="form-control" placeholder="Enter your email address"
                                name="email" id="get-quote-email" required>
                                <input type="text" class="form-control mt-2" placeholder="Enter your mobile number (optional)"
                                    name="mobile" id="get-quote-mobile">
                                <button type="submit" class="get-free-quote-btn btn btn-danger mt-2">Get Free Quote</button>
                            </form>
                    </div>
                    <div class="col-lg-6">
                        <div class="it-banner-image owl-carousel owl-theme">
                            <div class="animate-image">
                                <img src="{{ url('assets/image/animate-img.webp') }}" alt="Website and Mobile App Development Animation">
                            </div>
                            <div class="animate-image">
                                <img src="{{ url('assets/image/animate-img2.webp') }}" alt="Custom Web Design and Development Animation">
                            </div>
                            <div class="animate-image">
                                <img src="{{ url('assets/image/animate-img3.webp') }}" alt="Mobile App Development Animated Graphic">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="shape-img2">
        <img src="{{ asset('assets/image/2.svg') }}" alt="Web and App Development Company Shape Graphic">
    </div>
    <div class="shape-img3">
        <img src="{{ asset('assets/image/3.svg') }}" alt="Custom Website Design Shape Element">
    </div>
    <div class="shape-img4">
        <img src="{{ asset('assets/image/4.png') }}" alt="Mobile App Development Shape Design">
    </div>
    <div class="shape-img5">
        <img src="{{ asset('assets/image/5.png') }}" alt="Innovative Digital Solutions Background Shape">
    </div>
    <div class="shape-img6">
        <img src="{{ asset('assets/image/6.png') }}" alt="Creative Web Development Banner Graphic">
    </div>
    <div class="shape-img7">
        <img src="{{ asset('assets/image/7.png') }}" alt="Responsive Website Layout Decorative Shape">
    </div>
    <div class="shape-img8">
        <img src="{{ asset('assets/image/8.png') }}" alt="Mobile App UI Design Decorative Element">
    </div>
    <div class="shape-img9">
        <img src="{{ asset('assets/image/9.png') }}" alt="Professional Website Development Shape">
    </div>
    <div class="shape-img10">
        <img src="{{ asset('assets/image/10.png') }}" alt="Custom Mobile App Development Shape">
    </div>
    <div class="shape-img11">
        <img src="{{ asset('assets/image/11.png') }}" alt="Website and App Development Background Design">
    </div>
    <div class="shape-img12">
        <img src="{{ asset('assets/image/12.png') }}" alt="Modern Website Design Decorative Graphic">
    </div>
    

    @push('scripts')
        <script>
            $(document).ready(function() {

                const originalButtonText = $('.get-free-quote-btn').text();
                $('.get-free-quote-btn').on('click', function(e) {
                    e.preventDefault();

                    const requirementData = {};

                    const email = $("#get-quote-email").val().trim();
                    const mobile = $("#get-quote-mobile").val().trim();
                    const $button = $(this);

                    if (!email) {
                        Swal.fire({
                            title: 'Error',
                            text: 'Please enter your email address.',
                            icon: 'error',
                            confirmButtonText: 'Okay'
                        });
                        return;
                    }

                    requirementData['email'] = email;
                    requirementData['mobile'] = mobile;
                    requirementData['requirement'] = "Subscribe to get free quote";

                    const csrfToken = $('meta[name="csrf-token"]').attr('content');
                    $button.text('Wait....').prop('disabled', true);
                    $.ajax({
                        type: 'POST',

                        url: '{{ route('get.free.quote') }}',
                        data: {
                            requirementData
                        },
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        success: function(response) {
                            // console.log(response);
                            Swal.fire({
                                title: 'Thank You! 😊',
                                text: 'Your request has been submitted successfully! We will reach you soon.',
                                icon: 'success',
                                timer: 5000,
                                showConfirmButton: false
                            });

                            $("#get-quote-email").val('');
                            $('.get-free-quote-btn').text(originalButtonText);
                        },
                        error: function(error) {
                            console.error('AJAX error:', error);

                            Swal.fire({
                                title: 'Oops! 😔',
                                text: 'Something went wrong. Please contact us for support.',
                                icon: 'error',
                                confirmButtonText: 'Okay'
                            });

                            $('.get-free-quote-btn').text(originalButtonText);
                        },
                        complete: function() {
                            $button.text('Get Free Quote').prop('disabled', false);
                        }
                    });

                })
            })
        </script>
    @endpush
</div>

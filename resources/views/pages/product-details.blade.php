@extends('layouts.app')
@section('content')
    @include('layouts.title')

    <!-- Start Product Details Area -->
    <section class="product-details-area ptb-100">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12">
                    <div class="product-details-image">
                        <img src="{{ asset('storage/' . $product->thumbnail) }}" class="thumbnail-img img-fluid w-100"
                            alt="{{ $product->name ?? 'thumbnail' }}">
                    </div>
                </div>

                <div class="col-lg-6 col-md-12">
                    <div class="product-details-desc">
                        <h3>{{ $product->name ?? '' }}</h3>

                        <div class="price">
                            <span class="new-price"> ₹ {{ $product->price ?? '' }}</span>
                        </div>


                        <div class="product-add-to-cart">
                            {{-- <a href="tel:+919470759951" target="_blank" class="default-btn"><i class="fas fa-phone-alt"></i>
                                Contact Us
                                <span></span></a> --}}
                            <a href="javascript:void(0)" class="default-btn" data-bs-toggle="modal"
                                data-bs-target="#product-contact-modal">
                                <i class="fas fa-phone-alt"></i> Contact Us <span></span>
                            </a>
                            <a href="{{ $product->demo_link }}" target="_blank" class="default-btn"><i
                                    class="fas fa-eye"></i>
                                View Demo
                                <span></span></a>
                        </div>
                    </div>
                </div>

                <!-- Screenshots -->
                <div class="row mt-4">
                    @foreach ($product->screenshots as $screenshot)
                        <div class="col-md-3   col-md-2  col-lg-1 mb-3">
                            <a href="{{ asset('storage/' . $screenshot->screenshot_path) }}"
                                data-lightbox="product-screenshots">
                                <img src="{{ asset('storage/' . $screenshot->screenshot_path) }}"
                                    class="img-fluid rounded shadow-sm" alt="Screenshot Thumbnail"
                                    style="width:150px;height:100px;">
                            </a>
                        </div>
                    @endforeach
                </div>


                <div class="col-lg-12 col-md-12">
                    <div class="tab products-details-tab">
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <ul class="tabs">
                                    <li><a href="#">
                                            <div class="dot"></div> Description
                                        </a></li>
                                </ul>
                            </div>

                            <div class="col-lg-12 col-md-12">
                                <div class="tab_content">
                                    <div class="tabs_item">
                                        <div class="products-details-tab-content">
                                            {!! $product->description !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="related-products">
            <div class="container">
                <div class="section-title">
                    <span class="sub-title">Our Shop</span>
                    <h2>Related Products</h2>
                </div>

                <div class="row">
                    @foreach ($relatedproducts as $relatedproduct)
                        <div class="col-lg-4 col-md-6 col-sm-6 ">
                            <div class="single-product-box">
                                <div class="product-image">
                                    <a href="#">
                                        <img src="{{ asset('storage/' . $relatedproduct->thumbnail) }}"
                                            class="thumbnail-img img-fluid w-100"
                                            alt="{{ $relatedproduct->name ?? 'thumbnail' }}">
                                    </a>
                                </div>

                                <div class="product-content">
                                    <h3><a
                                            href="{{ route('product-details', $relatedproduct->slug) }}">{{ $relatedproduct->name ?? '' }}</a>
                                    </h3>
                                    <div class="price">
                                        <span class="new"> ₹ {{ $relatedproduct->price ?? '' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach



                </div>
            </div>
        </div>
    </section>
    <!-- End Product Details Area -->

    @include('popups.product-contact-model')
@endsection



@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/lightbox2@2/dist/css/lightbox.min.css" rel="stylesheet">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/lightbox2@2/dist/js/lightbox.min.js"></script>
@endpush

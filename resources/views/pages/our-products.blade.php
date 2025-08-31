@extends('layouts.app')

@section('content')
@push('styles')
<style>
    .card-price {
        font-size: 1.25rem;
        font-weight: bold;
        margin-right: 10px;
    }

    .btn-group {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .btn-group .btn {
        white-space: nowrap;
    }

    .card-img-top {
        object-fit: cover;
        height: 300px;
    }

    @media (max-width: 768px) {
        .card-price {
            font-size: 1rem;
        }

        .card-img-top {
            height: 150px;
        }
    }

    @media (max-width: 576px) {
        .card-price {
            font-size: 0.875rem;
        }

        .card-img-top {
            height: 120px;
        }

        .btn-group {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-group .btn {
            width: 100%;
            margin: 0;
        }
    }
</style>
@endpush

@include('layouts.title')

<section class="about-area-two ptb-100">
    <div class="container">
        <div class="row">
            @foreach ($products as $product )
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card" style="height: 100%;">

                    <a href="{{ route('product-details', $product->slug) }}">

                        <img src="{{asset('storage/' .$product->thumbnail) }}" class="card-img-top" alt="Thumbnail">

                        <div class="card-body d-flex flex-column align-items-stretch">

                            <h5 class="card-title">{{ \Illuminate\Support\Str::limit(strip_tags($product->name),
                                30, '...') }}</h5>

                            <p class="card-text">{{ \Illuminate\Support\Str::limit(strip_tags($product->description),
                                80, '...') }}</p>

                            <div class="mt-auto d-flex justify-content-between align-items-center">

                                <p class="card-price mb-0">₹ {{ $product->price }}</p>

                                <div class="btn-group">

                                    <a href="{{ $product->demo_link }}" class="btn btn-danger btn-sm"
                                        target="_blank">View Demo</a>

                                    <a href="tel:+919470759951" class="btn btn-warning btn-sm">Contact Us</a>

                                </div>

                            </div>
                        </div>
                    </a>

                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection

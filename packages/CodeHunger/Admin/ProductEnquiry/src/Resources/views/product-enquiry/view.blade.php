@extends('theme::admin.include.admin')

@section('title', 'View Product Enquiry')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="d-flex justify-content-end align-items-center mb-4">
            <a href="{{ route('admin.product.enquiry.index') }}" class="btn btn-danger mb-3">Back</a>
        </div>


        <div class="card">
            <div class="card-header">
                <h5>Product Enquiry Details</h5>
            </div>
            <div class="card-body">
                <p><strong>Product:</strong> {{ $enquiry->product->name ?? 'N/A' }}</p>
                <p><strong>Name:</strong> {{ $enquiry->name ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $enquiry->email ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $enquiry->phone ?? 'N/A' }}</p>
                <p><strong>Date:</strong> {{ $enquiry->created_at->format('Y-m-d H:i') }}</p>
                <p><strong>Description:</strong></p>
                </p> {{ $enquiry->description ?? 'N/A' }}</p>

            </div>
        </div>
    </div>
@endsection

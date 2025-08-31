@extends('theme::admin.include.admin')

@section('title', 'View Plan Enquiry')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="d-flex justify-content-end align-items-center mb-4">
            <a href="{{ route('admin.plan.enquiry.index') }}" class="btn btn-danger mb-3">Back</a>
        </div>


        <div class="card">
            <div class="card-header">
                <h5>Plan Enquiry Details</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $enquiry->name ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $enquiry->email ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $enquiry->phone ?? 'N/A' }}</p>
                <p><strong>Subject:</strong> {{ $enquiry->subject ?? 'N/A' }}</p>
                <p><strong>Date:</strong> {{ $enquiry->created_at->format('Y-m-d H:i') }}</p>
                <p><strong>Enquiry/Requirement:</strong></p>
                </p> {{ $enquiry->enquiry ?? 'N/A' }}</p>

            </div>
        </div>
    </div>
@endsection

@extends('theme::admin.include.admin')

@section('title', 'Product Enquiries')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <h5 class="card-header">Product Enquiries</h5>

        <div class="card mb-4">
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-datatable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Description</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($productEnquiries as $enquiry)
                                <tr>
                                    <td>{{ $enquiry->id }}</td>
                                    <td>{{ $enquiry->product->name ?? 'N/A' }}</td>
                                    <td>{{ $enquiry->name }}</td>
                                    <td>{{ $enquiry->email }}</td>
                                    <td>{{ $enquiry->phone }}</td>
                                    <td>{{ Str::limit($enquiry->description, 30) }}</td>
                                    <td>{{ $enquiry->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        @haveaccess('admin.product.enquiry.show')
                                        <a href="{{ route('admin.product.enquiry.show', $enquiry->id) }}"
                                            class="btn btn-warning btn-sm"><i class='bx bx-show'></i></a>
                                        @endhaveaccess('admin.product.enquiry.show')
                                        @haveaccess('admin.product.enquiry.delete')
                                        <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $enquiry->id }}">
                                            <i class='bx bx-trash'></i>
                                        </button>

                                        <form id="delete-form-{{ $enquiry->id }}"
                                            action="{{ route('admin.product.enquiry.delete', $enquiry->id) }}"
                                            method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        @endhaveaccess('admin.product.enquiry.delete')
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script>
        // delete alert show
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.delete-btn').forEach(function(button) {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById(`delete-form-${id}`).submit();
                        }
                    });
                });
            });
        });
        // end delete alert show
    </script>
@endpush

@extends('theme::admin.include.admin')

@section('title', 'Blogs Comments')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-baseline ">
            <h5 class="card-header">Blogs Comments</h5>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-datatable">
                        <thead>
                            <tr class="text-nowrap">
                                <th>ID</th>
                                <th>Blog</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contect</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($blogComments as $comment)
                                <tr>
                                    <td scope="row">{{ $comment->id }}</td>
                                    <td>
                                        @if ($comment->blog)
                                            <a href="{{ route('admin.blogs.show', $comment->blog->id) }}"
                                                data-bs-toggle="tooltip" title="{{ $comment->blog->title }}">
                                                {{ Str::limit($comment->blog->title, 30) }}
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $comment->name ?? '-' }}</td>
                                    <td>{{ $comment->email ?? '-' }}</td>
                                    <td data-bs-toggle="tooltip" title="{{ $comment->content }}">
                                        {{ Str::limit($comment->content, 30, '...') }}
                                    </td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-warning text-dark',
                                                'approved' => 'bg-success text-white',
                                                'rejected' => 'bg-danger text-white',
                                            ];
                                        @endphp
                                        <span class="badge {{ $statusColors[$comment->status] ?? 'bg-secondary' }}">
                                            {{ ucfirst($comment->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $comment->created_at ? $comment->created_at->format('d-m-Y H:i A') : '-' }}</td>
                                    <td>
                                        <a href="{{ route('admin.blogs.comments.show', $comment->id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class='bx bx-show'></i>
                                        </a>
                                        <a href="{{ route('admin.blogs.comments.edit', $comment->id) }}"
                                            class="btn btn-success btn-sm">
                                            <i class='bx bxs-edit'></i>
                                        </a>
                                        <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $comment->id }}">
                                            <i class='bx bx-trash'></i>
                                        </button>
                                        <form id="delete-form-{{ $comment->id }}"
                                            action="{{ route('admin.blogs.comments.destroy', $comment->id) }}"
                                            method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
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
                    const blogId = this.getAttribute('data-id');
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
                            document.getElementById(`delete-form-${blogId}`).submit();
                        }
                    });
                });
            });
        });
        // end delete alert show
    </script>
@endpush

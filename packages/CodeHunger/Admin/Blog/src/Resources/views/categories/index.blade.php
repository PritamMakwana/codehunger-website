@extends('theme::admin.include.admin')

@section('title', 'Blog Categories')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-baseline">
            <h5 class="card-header">Blog Categories</h5>

            <div>
                @haveaccess('admin.blogs.categories.create')
                    <a href="{{ route('admin.blogs.categories.create') }}" class="btn btn-primary me-3">Add Category</a>
                @endhaveaccess
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-datatable">
                        <thead>
                            <tr class="text-nowrap">
                                <th>ID</th>
                                <th>Name</th>
                                <th>Assigned User</th>
                                <th>Created Date</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td>{{ $category->id }}</td>
                                    <td>{{ $category->name ?? '-' }}</td>
                                    <td>{{ $category->user ? $category->user->name : 'Unassigned' }}</td>
                                    <td>{{ $category->created_at ? $category->created_at->format('Y-m-d') : '-' }}</td>
                                    <td>
                                        @haveaccess('admin.blogs.categories.edit')
                                            <a href="{{ route('admin.blogs.categories.edit', $category->id) }}"
                                                class="btn btn-success btn-sm">Edit</a>
                                        @endhaveaccess
                                    </td>
                                    <td>
                                        @haveaccess('admin.blogs.categories.delete')
                                            <a href="{{ route('admin.blogs.categories.delete', $category->id) }}"
                                                onclick="return confirm('Are you sure you want to delete this category?')"
                                                class="btn btn-danger btn-sm">Delete</a>
                                        @endhaveaccess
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

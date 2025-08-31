@extends('theme::admin.include.admin')


@section('title', 'Admins')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-baseline ">
            <h5 class="card-header">Admins</h5>

            <div>
                @haveaccess('admin.admins.create')
                <a href="{{ route('admin.admins.create') }}" class="btn btn-primary me-3">Add Admin</a>
                @endhaveaccess
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-datatable table-datatable">
                        <thead>
                            <tr class="text-nowrap">
                                <th>ID</th>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Email</th>
                                <th>Create Date</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php($i = 0)
                            @foreach ($admins as $user)
                                <tr>
                                    <td scope="row">{{ $user->id }}</td>
                                    <td>{{ $user->name ?? '-' }}</td>
                                    <td>{{ $user->role ? $user->role->name : 'No Role Assigned' }}</td>
                                    <td>{{ $user->email ?? '-' }}</td>
                                    <td>{{ $user->created_at ? $user->created_at->format('Y-m-d') : '-' }}</td>
                                    <td>
                                        @haveaccess('admin.admins.edit')
                                            <a href="{{ route('admin.admins.edit', $user->id) }}"
                                                class="btn btn-success btn-sm">Edit</a>
                                        @endhaveaccess
                                    </td>
                                    <td>
                                        @haveaccess('admin.admins.delete')
                                            <a href="{{ route('admin.admins.delete', $user->id) }}"
                                                onclick="return confirm('Are you sure you want to delete this admin?')"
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

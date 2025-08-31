@extends('theme::admin.include.admin')

@section('title', 'Users')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-baseline ">
            <h5 class="card-header">Users</h5>

            <div>
                @haveaccess('admin.users.create')
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary me-3">Add User</a>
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
                                <th>Email</th>
                                <th>Role</th>
                                <th>Plan</th>
                                <th>Image</th>
                                <th>Created Date</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->name ?? '-' }}</td>
                                    <td>{{ $user->email ?? '-' }}</td>
                                    <td>{{ $user->role ? $user->role->name : 'No Role Assigned' }}</td>
                                    <td>{{ $user->plan ? $user->plan->name : 'No Plan Assigned' }}</td>
                                    <td>
                                        @if ($user->image)
                                            <img src="{{ asset('storage/' . $user->image) }}" alt="User Image"
                                                width="50" style="height: 50px;">
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $user->created_at ? $user->created_at->format('Y-m-d') : '-' }}</td>
                                    <td>
                                        @haveaccess('admin.users.edit')
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                                class="btn btn-success btn-sm">Edit</a>
                                        @endhaveaccess
                                    </td>
                                    <td>
                                        @haveaccess('admin.users.delete')
                                            <a href="{{ route('admin.users.delete', $user->id) }}"
                                                onclick="return confirm('Are you sure you want to delete this user?')"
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

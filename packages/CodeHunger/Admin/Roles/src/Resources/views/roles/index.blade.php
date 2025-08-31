@extends('theme::admin.include.admin')


@section('title', 'Roles')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-baseline ">
            <h5 class="card-header">Roles</h5>

            <div>
                @haveaccess('admin.roles.create')
                    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary me-3">Add Role</a>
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
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php($i = 0)
                            @foreach ($roles as $role)
                                <tr>
                                    <td scope="row">{{ $role->id }}</td>
                                    <td>{{ $role->name }}</td>
                                    <td>
                                        @haveaccess('admin.roles.edit')
                                            <a href="{{ route('admin.roles.edit', $role->id) }}"
                                                class="btn btn-success btn-sm">Edit</a>
                                        @endhaveaccess
                                    </td>
                                    <td>
                                        @haveaccess('admin.roles.delete')
                                            <a href="{{ route('admin.roles.delete', $role->id) }}"
                                                onclick="return confirm('Are you sure you want to delete this role?')"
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

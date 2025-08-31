@extends('theme::admin.include.admin')

@section('title', 'Role Permissions')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-baseline ">
            <h5 class="card-header">Role Permissions</h5>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-datatable table-datatable">
                        <thead>
                            <tr class="text-nowrap">
                                <th>ID</th>
                                <th>Name</th>
                                <th>Edit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php($i = 0)
                            @foreach ($roles as $role)
                                <tr>
                                    <td scope="row">{{ $role->id }}</td>
                                    <td>{{ $role->name }}</td>
                                    <td>
                                        @haveaccess('admin.role.permissions.edit')
                                            <a href="{{ route('admin.role.permissions.edit', $role->id) }}"
                                                class="btn btn-success btn-sm">Edit</a>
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

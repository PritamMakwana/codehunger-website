@extends('theme::admin.include.admin')


@section('title', 'Role Permissions | Edit')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.role.permissions.index') }}" class="btn btn-danger me-3">Back</a>
        </div>


        <div class="row">
            <!-- Basic Layout -->
            <div class="col-xxl">
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Role Permissions Edit</h5>
                    </div>


                    @if ($errors->any())
                        <ul class="alert alert-warning">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif


                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.role.permissions.update') }}">
                            @if (!checkAccess('admin.role.permissions.update'))
                                <p class="text-danger">Access Restricted: Your current permissions do not allow this action.
                                    Please consult with your administrator if you require access.</p>
                            @endif
                            @csrf
                            <input name="id" value="{{ $role['id'] }}" hidden>
                            <!-- name -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="basic-default-name">Role Name</label>
                                <div class="col-sm-10">
                                    <p><b>{{ $role->name }}</b></p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-check-label">Administrative Access:</label>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-check form-check-inline">
                                        <input id="allPermissions" onchange="checkAllPermissions();"
                                            class="form-check-input" type="checkbox" value="allPermissions">
                                        <span class="form-check-label">Select All</span>
                                    </label>
                                </div>
                            </div>
                            <hr>
                            @php
                                $permissions = [
                                    'Dashboard' => [
                                        'admin.dashboard' => 'Show',
                                    ],
                                    'Product' => [
                                        'admin.product' => 'List Show',
                                        'admin.product.add.page' => 'Add Page',
                                        'admin.product.add.data' => 'Save Data',
                                        'admin.product.edit.page' => 'Edit Page',
                                        'admin.product.update' => 'Update Data',
                                        'admin.product.delete' => 'Delete Data',
                                    ],
                                    'Role' => [
                                        'admin.roles.index' => 'List Show',
                                        'admin.roles.create' => 'Add Page',
                                        'admin.roles.store' => 'Save Data',
                                        'admin.roles.edit' => 'Edit Page',
                                        'admin.roles.update' => 'Update Data',
                                        'admin.roles.delete' => 'Delete Data',
                                    ],
                                    'Role Permissions' => [
                                        'admin.role.permissions.index' => 'List Show',
                                        'admin.role.permissions.edit' => 'Edit Page',
                                        'admin.role.permissions.update' => 'Update Data',
                                    ],
                                    'Plans' => [
                                        'admin.plans.index' => 'List Show',
                                        'admin.plans.create' => 'Add Page',
                                        'admin.plans.store' => 'Save Data',
                                        'admin.plans.edit' => 'Edit Page',
                                        'admin.plans.update' => 'Update Data',
                                        'admin.plans.view' => 'View Features Page',
                                        'admin.plans.delete' => 'Delete Data',
                                    ],
                                    'Plan Features' => [
                                        'admin.plans.features.create' => 'Add Page',
                                        'admin.plans.features.store' => 'Save Data',
                                        'admin.plans.features.edit' => 'Edit Page',
                                        'admin.plans.features.update' => 'Update Data',
                                        'admin.plans.features.delete' => 'Delete Data',
                                    ],
                                    'Admins' => [
                                        'admin.admins.index' => 'List Show',
                                        'admin.admins.create' => 'Add Page',
                                        'admin.admins.store' => 'Save Data',
                                        'admin.admins.edit' => 'Edit Page',
                                        'admin.admins.update' => 'Update Data',
                                        'admin.admins.delete' => 'Delete Data',
                                    ],
                                    'Users' => [
                                        'admin.users.index' => 'List Show',
                                        'admin.users.create' => 'Add Page',
                                        'admin.users.store' => 'Save Data',
                                        'admin.users.edit' => 'Edit Page',
                                        'admin.users.update' => 'Update Data',
                                        'admin.users.delete' => 'Delete Data',
                                    ],
                                    'Blog Categories' => [
                                        'admin.blogs.categories.index' => 'List Show',
                                        'admin.blogs.categories.create' => 'Add Page',
                                        'admin.blogs.categories.store' => 'Save Data',
                                        'admin.blogs.categories.edit' => 'Edit Page',
                                        'admin.blogs.categories.update' => 'Update Data',
                                        'admin.blogs.categories.delete' => 'Delete Data',
                                    ],
                                    'Blog' => [
                                        'admin.blogs.index' => 'List Show',
                                        'admin.blogs.create' => 'Add Page',
                                        'admin.blogs.store' => 'Save Data',
                                        'admin.blogs.show' => 'View Page',
                                        'admin.blogs.edit' => 'Edit Page',
                                        'admin.blogs.update' => 'Update Data',
                                        'admin.blogs.delete' => 'Delete Data',
                                    ],
                                ];
                            @endphp

                            @foreach ($permissions as $section => $perms)
                                <div class="row mb-2">
                                    <div class="col-md-4">
                                        <label class="form-check-label">{{ $section }}:</label>
                                    </div>
                                    <div class="col-md-8">
                                        @foreach ($perms as $perm => $label)
                                            <label class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="permission[]"
                                                    onclick="checkEvent();" value="{{ $perm }}"
                                                    {{ in_array($perm, $role_permissions) ? 'checked' : '' }}>
                                                <span class="form-check-label">{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                                <hr>
                            @endforeach

                            <div class="row justify-content-end">
                                <div class="col-sm-12">
                                    <button type="submit" name="save" class="btn btn-primary">Update
                                        Permissions</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        function checkAllPermissions() {
            if (document.getElementById('allPermissions').checked) {
                var checkboxes = document.querySelectorAll("input[type=checkbox]");
                checkboxes.forEach(function(checkbox) {
                    checkbox.checked = true;
                });
            } else {
                var checkboxes = document.querySelectorAll("input[type=checkbox]");
                checkboxes.forEach(function(checkbox) {
                    checkbox.checked = false;
                });
            }
        }

        function checkEvent() {
            var checkboxes = document.querySelectorAll("input[name='permission[]']");
            var allCheckbox = document.getElementById('allPermissions');
            var all = checkboxes.length;
            var checked = 0;
            checkboxes.forEach(function(checkbox) {
                if (checkbox.checked === true) {
                    checked++;
                }
            });
            if (all != checked) {
                allCheckbox.checked = false;
            } else {
                allCheckbox.checked = true;
            }
        }

        document.addEventListener("DOMContentLoaded", function(event) {
            var checkboxes = document.querySelectorAll("input[name='permission[]']");
            var all = checkboxes.length;
            var checked = 0;
            checkboxes.forEach(function(checkbox) {
                if (checkbox.checked === true) {
                    checked++;
                }
            });
            if (all == checked) {
                document.getElementById('allPermissions').checked = true;
            }
        });
    </script>
@endpush

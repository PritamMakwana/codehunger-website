@extends('theme::admin.include.admin')

@section('title', 'Users | Edit')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.users.index') }}" class="btn btn-danger me-3">Back</a>
        </div>

        <div class="row">
            <!-- Basic Layout -->
            <div class="col-xxl">
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Edit User</h5>
                    </div>

                    @if ($errors->any())
                        <ul class="alert alert-warning">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="card-body">
                        <form action="{{ route('admin.users.update', $user->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @if (!checkAccess('admin.users.update'))
                                <p class="text-danger">Access Restricted: Your current permissions do not allow this action.
                                    Please consult with your administrator if you require access.</p>
                            @endif
                            @csrf
                            @method('PUT')

                            <!-- Name -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="name">Name</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ old('name', $user->name) }}" required />
                                </div>
                                <span class="text-danger">
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <!-- Email -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="email">Email</label>
                                <div class="col-sm-10">
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ old('email', $user->email) }}" required />
                                </div>
                                <span class="text-danger">
                                    @error('email')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <!-- Bio -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="bio">Bio</label>
                                <div class="col-sm-10">
                                    <textarea class="form-control" id="bio" name="bio" rows="3">{{ old('bio', $user->bio) }}</textarea>
                                </div>
                                <span class="text-danger">
                                    @error('bio')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <!-- Image -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="image">Image</label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control" id="image" name="image" />
                                    @if ($user->image)
                                        <small class="text-muted">Current Image: <a
                                                href="{{ asset('uploads/' . $user->image) }}"
                                                target="_blank">{{ $user->image }}</a></small>
                                    @endif
                                </div>
                                <span class="text-danger">
                                    @error('image')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <!-- Role -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="role_id">Role</label>
                                <div class="col-sm-10">
                                    <select name="role_id" id="role_id" class="form-control" required>
                                        <option value="">Select Role</option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}"
                                                {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <span class="text-danger">
                                    @error('role_id')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <!-- Plan -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="plan_id">Plan</label>
                                <div class="col-sm-10">
                                    <select name="plan_id" id="plan_id" class="form-control">
                                        <option value="">Select Plan</option>
                                        @foreach ($plans as $plan)
                                            <option value="{{ $plan->id }}"
                                                {{ old('plan_id', $user->plan_id) == $plan->id ? 'selected' : '' }}>
                                                {{ $plan->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <span class="text-danger">
                                    @error('plan_id')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <!-- Submit Button -->
                            <div class="row justify-content-end">
                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary">Update User</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

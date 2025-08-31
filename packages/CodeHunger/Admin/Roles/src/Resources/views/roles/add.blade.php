@extends('theme::admin.include.admin')


@section('title', 'Roles | Add')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-danger me-3">Back</a>
        </div>


        <div class="row">
            <!-- Basic Layout -->
            <div class="col-xxl">
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Role Add</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.roles.store') }}" method="POST" enctype="multipart/form-data">
                            @if (!checkAccess('admin.roles.store'))
                                <p class="text-danger">Access Restricted: Your current permissions do not allow this action.
                                    Please consult with your administrator if you require access.</p>
                            @endif
                            @csrf
                            <!-- name -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="basic-default-name">Name</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="name" value="{{ old('name') }}" />
                                </div>
                                <span class="text-danger">
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <div class="row justify-content-end">
                                <div class="col-sm-10">
                                    <button type="submit" name="save" class="btn btn-primary">Add</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

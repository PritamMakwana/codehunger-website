@extends('theme::admin.include.admin')


@section('title', 'Plan Features | Add')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.plans.view', $planId) }}" class="btn btn-danger me-3">Back</a>
        </div>

        <div class="row">
            <!-- Basic Layout -->
            <div class="col-xxl">
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Plan Features Add</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.plans.features.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @if (!checkAccess('admin.plans.features.store'))
                                <p class="text-danger">Access Restricted: Your current permissions do not allow this action.
                                    Please consult with your administrator if you require access.</p>
                            @endif
                            @csrf

                            <input type="hidden" name="plan_id" value="{{ $planId }}" />

                            <!-- feature_name -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Feature Name</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="feature_name" value="{{ old('feature_name') }}" />
                                </div>
                                <span class="text-danger">
                                    @error('feature_name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <!-- feature_value -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Feature Value</label>
                                <div class="col-sm-10">
                                    <input type="number" class="form-control" name="feature_value" value="{{ old('feature_value') }}" />
                                </div>
                                <span class="text-danger">
                                    @error('feature_value')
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

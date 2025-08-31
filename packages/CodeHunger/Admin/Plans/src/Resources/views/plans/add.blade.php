@extends('theme::admin.include.admin')


@section('title', 'Plans | Add')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.plans.index') }}" class="btn btn-danger me-3">Back</a>
        </div>


        <div class="row">
            <!-- Basic Layout -->
            <div class="col-xxl">
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Plan Add</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.plans.store') }}" method="POST" enctype="multipart/form-data">
                            @if (!checkAccess('admin.plans.store'))
                                <p class="text-danger">Access Restricted: Your current permissions do not allow this action.
                                    Please consult with your administrator if you require access.</p>
                            @endif
                            @csrf
                            <!-- Name -->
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

                            <!-- Description (Quill Editor) -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="description">Description</label>
                                <div class="col-sm-10">
                                    <div id="quill-editor" style="height:200px;"></div>
                                    <textarea id="description" name="description" style="display:none;">{{ old('description') }}</textarea>
                                </div>
                                <span class="text-danger">
                                    @error('description')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <!-- Price -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="basic-default-price">Price</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="price" value="{{ old('price') }}" />
                                </div>
                                <span class="text-danger">
                                    @error('price')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>

                            <!-- Billing Cycle -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="billing_cycle_status">Billing Cycle</label>
                                <div class="col-sm-10">
                                    <select name="billing_cycle_status" class="form-select">
                                        <option value="monthly"
                                            {{ old('billing_cycle_status') == 'monthly' ? 'selected' : '' }}>Monthly
                                        </option>
                                        <option value="yearly"
                                            {{ old('billing_cycle_status') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                    </select>
                                </div>
                                <span class="text-danger">
                                    @error('billing_cycle_status')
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
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var quill = new Quill('#quill-editor', {
                theme: 'snow'
            });

            var description = {!! json_encode(old('description')) !!};
            if (description) {
                quill.root.innerHTML = description;
            }

            document.querySelector('form').onsubmit = function() {
                var descriptionInput = document.querySelector('textarea[name=description]');
                descriptionInput.value = quill.root.innerHTML;
            };
        });
    </script>
@endpush


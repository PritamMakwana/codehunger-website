@extends('theme::admin.include.admin')


@section('title', 'Plans | Edit')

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
                        <h5 class="mb-0">Plan Edit</h5>
                    </div>


                    @if ($errors->any())
                        <ul class="alert alert-warning">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif


                    <div class="card-body">
                        <form action="{{ route('admin.plans.update', $plan->id) }}" method="POST">
                            @if (!checkAccess('admin.roles.update'))
                                <p class="text-danger">Access Restricted: Your current permissions do not allow this action.
                                    Please consult with your administrator if you require access.</p>
                            @endif
                            @csrf
                            @method('PUT')

                            <!-- Name -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="name">Name</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="name" value="{{ $plan->name }}" />
                                </div>
                            </div>

                            <!-- Description -->
                            {{-- <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="description">Description</label>
                                <div class="col-sm-10">
                                    <textarea class="form-control" name="description" rows="4">{{ $plan->description }}</textarea>
                                </div>
                            </div> --}}

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="description">Description</label>
                                <div class="col-sm-10">
                                    <div id="quill-editor" style="height:200px;"></div>
                                    <textarea id="description" name="description" style="display:none;">{{ $plan->description }}</textarea>
                                </div>
                                <span class="text-danger">
                                    @error('description')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>


                            <!-- Price -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="price">Price</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="price" value="{{ $plan->price }}" />
                                </div>
                            </div>

                            <!-- Billing Cycle -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label" for="billing_cycle_status">Billing Cycle</label>
                                <div class="col-sm-10">
                                    <select name="billing_cycle_status" class="form-select">
                                        <option value="monthly"
                                            {{ $plan->billing_cycle_status == 'monthly' ? 'selected' : '' }}>Monthly
                                        </option>
                                        <option value="yearly"
                                            {{ $plan->billing_cycle_status == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row justify-content-end">
                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary">Update</button>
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

            var description = {!! json_encode($plan->description) !!};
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


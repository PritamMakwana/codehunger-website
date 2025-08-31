@extends('theme::admin.include.admin')


@section('title', 'Plans | View Features')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.plans.index') }}" class="btn btn-danger me-3">Back</a>
        </div>



        <!-- Plan View -->
        <div class="row">
            <div class="col-xxl">
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Plan View</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-4 mb-1">
                                <p class="form-control-plaintext"><b>Name :</b> {{ $plan->name }}</p>
                            </div>

                            <!-- Price -->
                            <div class="col-4 mb-1">
                                <p class="form-control-plaintext"><b>Price : </b>${{ number_format($plan->price, 2) }}</p>
                            </div>

                            <!-- Billing Cycle -->
                            <div class="col-4 mb-1">
                                <p class="form-control-plaintext">
                                    <b>Billing Cycle :</b>
                                    @php
                                        $statusBg = match ($plan->billing_cycle_status) {
                                            'monthly' => 'bg-primary text-white',
                                            'yearly' => 'bg-success text-white',
                                            default => 'bg-secondary text-white',
                                        };
                                    @endphp
                                    <span
                                        class="badge {{ $statusBg }}">{{ ucfirst($plan->billing_cycle_status) }}</span>
                                </p>
                            </div>

                            <!-- Description -->
                            <div class="row mb-3">
                                <label class="col-sm-12 col-form-label"><b>Description : </b></label>
                                <div class="col-sm-12">
                                    <div class="form-control-plaintext">
                                        {!! $plan->description !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Plan View -->



        <!-- Plan Features View -->
        <div class="row">
            <div class="col-xxl">
                <div class="card mb-4">
                    @if ($errors->any())
                        <ul class="alert alert-warning">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Plan Features</h5>

                        <div>
                            @haveaccess('admin.plans.features.create')
                                <a href="{{ route('admin.plans.features.create', ['planId' => $plan->id]) }}"
                                    class="btn btn-primary btn-sm me-3"><i class='bx bx-plus'></i>Add Feature</a>
                            @endhaveaccess
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive text-nowrap">
                            <table class="table table-datatable" id="plans-table">
                                <thead>
                                    <tr class="text-nowrap">
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Time</th>
                                        <th>Edit</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($plan->features as $feature)
                                        <tr>
                                            <td scope="row">{{ $feature->id }}</td>
                                            <td>{{ $feature->feature_name ?? '-' }}</td>
                                            <td>{{ $feature->feature_value ?? '-' }}</td>
                                            <td>{{ $feature->created_at ? $plan->created_at->format('Y-m-d : h:i:s A') : '-' }}
                                            </td>
                                            <td>
                                                @haveaccess('admin.plans.features.edit')
                                                    <a href="{{ route('admin.plans.features.edit', $feature->id) }}"
                                                        class="btn btn-success btn-sm"><i class='bx bxs-edit'></i></a>
                                                @endhaveaccess
                                            </td>
                                            <td>
                                                @haveaccess('admin.plans.features.delete')
                                                    <a href="{{ route('admin.plans.features.delete', $feature->id) }}"
                                                        onclick="return confirm('Are you sure you want to delete this plan feature?')"
                                                        class="btn btn-danger btn-sm"><i class='bx bx-trash'></i></a>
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
        </div>
        <!-- End Plan Features View -->

    </div>
    </div>
@endsection

@extends('theme::admin.include.admin')

@section('title', 'Plans')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-baseline ">
            <h5 class="card-header">Plans</h5>

            <div>
                @haveaccess('admin.plans.create')
                    <a href="{{ route('admin.plans.create') }}" class="btn btn-primary me-3"><i class='bx bx-plus'></i> Add
                        Plan</a>
                @endhaveaccess
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-datatable" id="plans-table">
                        <thead>
                            <tr class="text-nowrap">
                                <th>ID</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Billing Cycle Status</th>
                                <th>Create Date</th>
                                <th>Features</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($plans as $plan)
                                <tr>
                                    <td scope="row">{{ $plan->id }}</td>
                                    <td>{{ $plan->name ?? '-' }}</td>
                                    <td>{{ $plan->price ?? '-' }}</td>
                                    <td>
                                        @php
                                            $statusBg = match ($plan->billing_cycle_status) {
                                                'monthly' => 'bg-primary text-white',
                                                'yearly' => 'bg-success text-white',
                                                default => 'bg-secondary text-white',
                                            };
                                        @endphp
                                        <span
                                            class="badge {{ $statusBg }}">{{ ucfirst($plan->billing_cycle_status) }}</span>
                                    </td>
                                    <td>{{ $plan->created_at ? $plan->created_at->format('Y-m-d') : '-' }}</td>
                                    <td>
                                        @haveaccess('admin.plans.edit')
                                            <a href="{{ route('admin.plans.view', $plan->id) }}"
                                                class="btn btn-warning btn-sm"><i class='bx bx-show'></i></a>
                                        @endhaveaccess
                                    </td>
                                    <td>
                                        @haveaccess('admin.plans.edit')
                                            <a href="{{ route('admin.plans.edit', $plan->id) }}"
                                                class="btn btn-success btn-sm"><i class='bx bxs-edit'></i></a>
                                        @endhaveaccess
                                    </td>
                                    <td>
                                        @haveaccess('admin.plans.delete')
                                            <a href="{{ route('admin.plans.delete', $plan->id) }}"
                                                onclick="return confirm('Are you sure you want to delete this plan?')"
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
@endsection

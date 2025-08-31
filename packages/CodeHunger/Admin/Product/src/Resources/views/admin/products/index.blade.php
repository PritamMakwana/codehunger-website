@extends('theme::admin.include.admin')

@section('title', 'Products')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-baseline ">
            <h5 class="card-header">Products</h5>

            <div>
                @haveaccess('admin.product.add.page')
                    <a href="{{ route('admin.product.add.page') }}" class="btn btn-primary me-3">Add Product</a>
                @endhaveaccess
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table">
                        <thead>
                            <tr class="text-nowrap">
                                <th>ID</th>
                                <th>Name</th>
                                <th>Thumbnail</th>
                                <th>Screenshots</th>
                                <th>Price</th>
                                <th>Demo Link</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php($i = 0)
                            @foreach ($products as $product)
                                <tr>
                                    <td scope="row">{{ $product->id }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>
                                        @if ($product->thumbnail)
                                            <img src="{{ asset('storage/' . $product->thumbnail) }}"
                                                style="width: 100px; height: 100px;" alt="Thumbnail">
                                        @else
                                            No Image
                                        @endif
                                    </td>
                                    <td>
                                        @foreach ($product->screenshots as $screenshot)
                                            <img src="{{ asset('storage/' . $screenshot->screenshot_path) }}"
                                                style="width: 100px; height: 100px;" alt="Screenshot">
                                        @endforeach
                                    </td>
                                    <td>{{ $product->price }}</td>
                                    <td><a href="{{ $product->demo_link }}" target="_blank">{{ $product->demo_link }}</a>
                                    </td>
                                    <td>
                                        @haveaccess('admin.product.edit.page')
                                            <a href="{{ route('admin.product.edit.page', $product->id) }}"
                                                class="btn-sm btn btn-success">Edit</a>
                                        @endhaveaccess
                                    </td>
                                    <td>
                                        @haveaccess('admin.product.delete')
                                            <a href="{{ route('admin.product.delete', $product->id) }}"
                                                onclick="return
                                    confirm('Are you sure,you want to delete ?')"
                                                class="btn-sm btn btn-danger">Delete</a>
                                        @endhaveaccess
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
            <div class="d-flex justify-content-center mt-2">
                {{ $products->links() }}

            </div>
        </div>

    </div>
@endsection

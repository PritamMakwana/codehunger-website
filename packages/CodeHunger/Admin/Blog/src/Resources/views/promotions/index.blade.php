@extends('theme::admin.include.admin')

@section('title', 'Blog Promotion')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-xxl">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Manage Blog Promotion</h5>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success mx-2">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <ul class="alert alert-warning mx-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="card-body">
                        <form action="{{ route('admin.blogs.promotion.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <label class="form-label">Image</label><br>
                                @if ($promotion && $promotion->image)
                                    <img src="{{ $promotion->image }}" alt="Ad Image" class="mb-2"
                                        style="max-height: 100px;">
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ad Link</label>
                                <input type="url" name="link" class="form-control" placeholder="https://example.com"
                                    value="{{ old('link', $promotion->link ?? '') }}">
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Save Promotion</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

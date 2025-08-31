@extends('theme::admin.include.admin')

@section('title', 'Blogs | View Details')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.blogs.index') }}" class="btn btn-danger me-3">Back</a>
        </div>
        <!-- Blog View -->
        <div class="row">
            <div class="col-xxl">
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Blog View</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Blog Title -->
                            <div class="col-6 mb-1">
                                <p class="form-control-plaintext"><b>Title :</b> {{ $blog->title }}</p>
                            </div>

                            <!-- Category -->
                            <div class="col-6 mb-1">
                                <p class="form-control-plaintext">
                                    <b>Category :</b>
                                    @foreach ($blog->categories as $category)
                                        <span class="badge bg-primary">{{ $category->name }}</span>
                                    @endforeach
                                </p>
                            </div>

                            <!-- Publish Date -->
                            <div class="col-6 mb-1">
                                <p class="form-control-plaintext"><b>Publish Date : </b>{{ $blog->publish_date }}</p>
                            </div>

                            <!-- Published -->
                            <div class="col-6 mb-1">
                                <p class="form-control-plaintext"><b>Published : </b>
                                    @if ($blog->is_published == 'true')
                                        <i class='bx bx-calendar-check' style="color: green;"></i>
                                    @else
                                        <i class='bx bx-window-close' style="color: red;"></i>
                                    @endif
                                </p>
                            </div>

                            <!-- Featured Image -->
                            @if ($blog->featured_image)
                                <div class="col-12 mb-3">
                                    <p class="form-control-plaintext"><b>Featured Image :</b></p>
                                    <img src="{{ asset('storage/' . $blog->featured_image) }}" class="img-fluid"
                                        alt="Featured Image">
                                </div>
                            @endif

                            <!-- Content -->
                            <div class="row mb-3">
                                <label class="col-sm-12 col-form-label"><b>Content : </b></label>
                                <div class="col-sm-12">
                                    <div class="form-control-plaintext">
                                        {!! $blog->content !!}
                                    </div>
                                </div>
                            </div>

                            @if ($relatedBlogs->isNotEmpty())
                                <div class="row mb-3">
                                    <label class="col-sm-12 col-form-label"><b>Related Posts</b></label>
                                    <div class="col-sm-12">
                                        <ul>
                                            @foreach ($relatedBlogs as $related)
                                                <li><a
                                                        href="{{ route('admin.blogs.show', $related->id) }}">{{ $related->title }}</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>


                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">SEO Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">

                            <!-- SEO Information -->
                            <div class="row mb-3">
                                <label class="col-sm-12 col-form-label"><b>SEO Title: </b></label>
                                <div class="col-sm-12">
                                    <div class="form-control-plaintext">{{ $blog->seo->title ?? 'N/A' }}</div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-12 col-form-label"><b>SEO Description: </b></label>
                                <div class="col-sm-12">
                                    <div class="form-control-plaintext">{{ $blog->seo->description ?? 'N/A' }}</div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-12 col-form-label"><b>SEO Keywords: </b></label>
                                <div class="col-sm-12">
                                    <div class="form-control-plaintext">{{ $blog->seo->keywords ?? 'N/A' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- End Blog View -->
    </div>
@endsection

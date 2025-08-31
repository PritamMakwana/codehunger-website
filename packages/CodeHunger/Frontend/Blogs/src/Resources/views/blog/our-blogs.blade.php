@extends('layouts.app')
@inject('adService', 'App\Services\AdService')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/blog-view.css') }}">
@endpush

@section('content')
    @include('layouts.title')

    <section class="blog-area ptb-100">

        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-3 col-md-2 col-sm-1">
                </div>
                <div class="col-lg-6 col-md-8 col-sm-10">
                    <aside class="widget-area" id="secondary">
                        <section class="widget widget_search">
                            <form class="search-form">
                                <label>
                                    <input type="search" id="searchInput" class="search-field" placeholder="Search...">
                                </label>
                            </form>
                            <ul id="searchSuggestions" class="search-suggestions"></ul>
                        </section>
                    </aside>
                </div>
                <div class="col-lg-3 col-md-2 col-sm-1">
                </div>
            </div>
        </div>

        <div class="container">
            @if (isset($category))
                <h2 class="category-title">Category: {{ $category->name }}</h2>
            @endif

            <div class="row">

                @if ($adService->isEnabled())
                    <div>
                        {!! $adService->display('default_ads') !!}
                    </div>
                @endif

                @foreach ($blogs as $key => $blog)
                    <div class="col-lg-4 col-md-6">
                        <div class="single-blog-post">
                            <div class="post-image">
                                <a href="{{ route('blog-view', $blog->slug) }}"><img
                                        src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}"></a>
                            </div>

                            <div class="post-content">
                                <div class="post-meta">
                                    <ul>
                                        <!-- <li>By: <a href="blog-2.html">Sarah Taylor</a></li> -->
                                        <li>{{ \Carbon\Carbon::parse($blog->publish_date)->format('M d, Y') }}
                                        </li>
                                    </ul>
                                </div>

                                <h3><a
                                        href="{{ route('blog-view', $blog->slug) }}">{{ \Illuminate\Support\Str::limit(strip_tags($blog->title), 30, '...') }}</a>
                                </h3>

                                @php
                                    $text = strip_tags($blog->content);
                                    $limitedText = \Illuminate\Support\Str::limit($text . '...', 70);
                                    $formattedText = implode("\n", str_split($limitedText, 35));
                                @endphp

                                <p>
                                    {{ $formattedText }}
                                </p>

                                <a href="{{ route('blog-view', $blog->slug) }}" class="read-more-btn">Read More <i
                                        class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    @if ($key == 2)
                        @if (($key + 1) % 3 === 0)
                            @if ($adService->isEnabled())
                                <div class="mb-4">
                                    {!! $adService->display('default_ads') !!}
                                </div>
                            @endif
                        @endif
                    @endif
                @endforeach

                @if ($adService->isEnabled())
                    <div>
                        {!! $adService->display('default_ads') !!}
                    </div>
                @endif

                <div class="col-lg-12 col-md-12">
                    <div class="pagination-area">
                        @if ($blogs->onFirstPage())
                            <span class="prev page-numbers disabled"><i class="fas fa-angle-double-left"></i></span>
                        @else
                            <a href="{{ $blogs->previousPageUrl() }}" class="prev page-numbers"><i
                                    class="fas fa-angle-double-left"></i></a>
                        @endif

                        @foreach ($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
                            @if ($page == $blogs->currentPage())
                                <span class="page-numbers current" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="page-numbers">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($blogs->hasMorePages())
                            <a href="{{ $blogs->nextPageUrl() }}" class="next page-numbers"><i
                                    class="fas fa-angle-double-right"></i></a>
                        @else
                            <span class="next page-numbers disabled"><i class="fas fa-angle-double-right"></i></span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection



@push('scripts')
    @include('components.ads.ad_blocker_detection')
    <script>
        // blog search suggestions
        $(document).ready(function() {
            $("#searchInput").on("input", function() {
                let query = $(this).val().trim();
                if (query.length > 0) {
                    let formData = new FormData();
                    formData.append('query', query);
                    $.ajax({
                        url: "{{ route('blog-search') }}",
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(data) {
                            let suggestionsBox = $("#searchSuggestions");
                            suggestionsBox.empty().show();

                            if (data.length > 0) {
                                $.each(data, function(index, blog) {
                                    const url =
                                        `/blog/${blog.slug}`;
                                    suggestionsBox.append(
                                        `<li><a href="${url}">${blog.title}</a></li>`
                                    );
                                });
                            } else {
                                suggestionsBox.hide();
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("Search error:", error);
                            console.log("Full Response:", xhr.responseText);
                        }
                    });
                } else {
                    $("#searchSuggestions").hide();
                }
            });
        });
        // end blog search suggestions
    </script>
@endpush

@extends('layouts.app')
@inject('adService', 'App\Services\AdService')
@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/blog-view.css') }}">
        <!-- Include highlight.js for syntax highlighting -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/styles/default.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/styles/atom-one-dark.min.css">
    @endpush

    @push('seo')
        <!-- Add JSON-LD with a unique class or ID for JavaScript targeting -->
        <script type="application/ld+json" class="json-ld-script">
            {!! $jsonLd !!}
        </script>
    @endpush

    <!-- Page Title and Breadcrumb  -->
    @php
        $link = Request::url();
        $link_array = explode('/', $link);
        $heading = ucwords(str_replace('-', ' ', end($link_array)));
    @endphp
    <div class="title">
        <div class="page-title-area page-title-bg1">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="container">
                        <div class="page-title-content">
                            <h2>{{ $heading ?? 'Blog Details' }}</h2>
                            <ul>
                                <li><a href="/">Home</a></li>
                                <li><a href="{{ route('our-blogs') }}">Blogs</a></li>
                                <li>Blog Details</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="shape-img2"><img src="{{ url('assets/image/2.svg') }}" alt="image"></div>
            <div class="shape-img3"><img src="{{ url('assets/image/3.svg') }}" alt="image"></div>
            <div class="shape-img4"><img src="{{ url('assets/image/4.png') }}" alt="image"></div>
            <div class="shape-img5"><img src="{{ url('assets/image/5.png') }}" alt="image"></div>
            <div class="shape-img7"><img src="{{ url('assets/image/7.png') }}" alt="image"></div>
            <div class="shape-img8"><img src="{{ url('assets/image/8.png') }}" alt="image"></div>
            <div class="shape-img9"><img src="{{ url('assets/image/9.png') }}" alt="image"></div>
            <div class="shape-img10"><img src="{{ url('assets/image/10.png') }}" alt="image"></div>
        </div>
    </div>
    <!-- End Page Title and Breadcrumb  -->

    <!-- Start Blog Details Area -->
    <section class="blog-details-area ptb-100">
        <div class="container">

            @if ($adService->isEnabled())
                <div>
                    {!! $adService->display('default_ads') !!}
                </div>
            @endif

            <div class="row">
                <div class="col-lg-8 col-md-12">
                    <div class="blog-details-desc">
                        <div class="article-image">
                            <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}">
                        </div>

                        <div class="article-content" data-title="{{ $blog->title }}">
                            <div class="entry-meta">
                                <ul>
                                    <li><span>Posted On:</span> <a
                                            href="#">{{ \Carbon\Carbon::parse($blog->updated_at)->format('d, F Y') }}</a>
                                    </li>
                                    <!-- <li><span>Posted By:</span> <a href="#">John Anderson</a></li> -->
                                </ul>
                            </div>

                            <h3>{{ $blog->title }}</h3>

                            @if ($adService->isEnabled())
                                <div>
                                    {!! $adService->display('default_ads') !!}
                                </div>
                            @endif

                            <!-- Article Content (where headings will be detected) -->
                            {{-- <div class="article-content" data-title="{{ $blog->title }}" id="blog-content">
                                {!! $blog->content !!}
                            </div> --}}

                            <div class="article-content" data-title="{{ $blog->title }}" id="blog-content">
                                {{-- {!! $adService->isEnabled() ? $adService->injectAdsInContent($blog->content) : $blog->content !!} --}}
                                {!! $blog->content !!}
                            </div>



                        </div>

                        @if ($adService->isEnabled())
                            <div>
                                {!! $adService->display('default_ads') !!}
                            </div>
                        @endif

                        <div class="article-footer">
                            <div class="article-tags">
                                <span><i class="fas fa-bookmark"></i></span>
                                {!! implode(
                                    ', ',
                                    $blog->categories->pluck('name', 'slug')->map(function ($name, $slug) {
                                            return '<a href="' . route('blog.category', $slug) . '">' . $name . '</a>';
                                        })->toArray(),
                                ) !!}
                            </div>

                            <!-- blog share in Social Sharing -->
                            <div class="article-share">
                                <ul class="social">
                                    <li><span>Share:</span></li>

                                    <li>
                                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                                            target="_blank">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($blog->title) }}"
                                            target="_blank">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->fullUrl()) }}"
                                            target="_blank">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="https://api.whatsapp.com/send?text={{ urlencode($blog->title . ' - ' . request()->fullUrl()) }}"
                                            target="_blank">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                    </li>


                                </ul>
                            </div>
                            <!-- End blog share in Social Sharing -->

                        </div>

                        <!-- blog next and previous button -->
                        <div class="post-navigation">
                            <div class="navigation-links">
                                @if ($previous)
                                    <div class="nav-previous">
                                        <a href="{{ route('blog-view', $previous->slug) }}"><i
                                                class="fas fa-chevron-left"></i> Prev Post</a>
                                    </div>
                                @endif
                                @if ($next)
                                    <div class="nav-next">
                                        <a href="{{ route('blog-view', $next->slug) }}">Next Post <i
                                                class="fas fa-chevron-right"></i></a>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <!-- end blog next and previous button -->

                        @if ($adService->isEnabled())
                            <div>
                                {!! $adService->display('default_ads') !!}
                            </div>
                        @endif

                    </div>
                </div>

                <div class="col-lg-4 col-md-12">
                    <aside class="widget-area" id="secondary">

                        @include('blogs::blog.blog-details.blog-search')

                        <!-- Table of Contents (TOC) -->
                        <div class="table-of-contents my-4">
                            <h4>Table of Contents</h4>
                            <ul id="toc-list" class="toc-list"></ul>
                        </div>


                        @if ($adService->isEnabled())
                            <div>
                                {!! $adService->display('default_ads') !!}
                            </div>
                        @endif

                        @include('blogs::blog.blog-details.blog-popular')

                        @if ($adService->isEnabled())
                            <div>
                                {!! $adService->display('default_ads') !!}
                            </div>
                        @endif

                        @include('blogs::blog.blog-details.blog-related')

                        @if ($adService->isEnabled())
                            <div>
                                {!! $adService->display('default_ads') !!}
                            </div>
                        @endif

                        @include('blogs::blog.blog-details.blog-recent')

                        @if ($adService->isEnabled())
                            <div>
                                {!! $adService->display('default_ads') !!}
                            </div>
                        @endif

                        <section class="widget widget_categories">
                            <h3 class="widget-title">Categories</h3>

                            <ul>
                                @foreach ($blogCategories as $cat)
                                    <li>
                                        <a href="{{ route('blog.category', $cat->slug) }}">
                                            {{ $cat->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </section>

                        @if ($adService->isEnabled())
                            <div>
                                {!! $adService->display('default_ads') !!}
                            </div>
                        @endif

                        @include('blogs::blog.blog-details.blog-promotion')

                        <h3 class="widget-title" style="color: transparent;margin-top: 500px;">PromotionShow</h3>

                    </aside>
                </div>
            </div>
        </div>
    </section>
    <!-- End Blog Details Area -->
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/highlight.min.js"></script>

    <!-- Highlight.js Language Support -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/javascript.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/php.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/python.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/java.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/c.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/cpp.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/csharp.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/ruby.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/go.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/swift.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/kotlin.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/typescript.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/html.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/css.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/sql.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/bash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/json.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/xml.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/markdown.min.js"></script>

    @include('components.ads.ad_blocker_detection')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Apply syntax highlighting to all pre/code blocks
            // Initialize highlight.js
            hljs.highlightAll();

            // Add copy buttons to Quill code blocks
            document.querySelectorAll('.ql-syntax').forEach((block) => {
                const container = block.closest('.ql-code-block-container') || block.parentElement;
                const button = document.createElement('button');
                button.className = 'copy-btn';
                button.textContent = 'Copy';

                button.addEventListener('click', () => {
                    navigator.clipboard.writeText(block.textContent);
                    button.textContent = 'Copied!';
                    setTimeout(() => button.textContent = 'Copy', 2000);
                });

                container.style.position = 'relative';
                container.appendChild(button);
            });
        });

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

        //  blog description in code copy button
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".ql-code-block-container").forEach((container) => {
                const button = document.createElement("button");
                button.innerText = "Copy";
                button.className = "copy-btn";

                button.addEventListener("click", function() {
                    const codeLines = container.querySelectorAll(".ql-code-block");
                    const code = Array.from(codeLines).map(line => line.innerText).join("\n");

                    navigator.clipboard.writeText(code).then(() => {
                        button.innerText = "Copied!";
                        setTimeout(() => button.innerText = "Copy", 2000);
                    });
                });

                container.appendChild(button);
            });
        });
        // end blog description in code copy button

        // blog description in image alt set
        document.addEventListener("DOMContentLoaded", function() {
            const blogContentImages = document.querySelectorAll('.article-content img');
            const blogTitle = document.querySelector('.article-content h3')?.innerText;
            blogContentImages.forEach(img => {
                if (!img.alt || img.alt.trim() === "") {
                    img.alt = blogTitle;
                }
            });
        });
        // end blog description in image alt set


        // Table of Contents (TOC) generation
        // This script will automatically generate a Table of Contents based on the headings in the blog content.
        document.addEventListener('DOMContentLoaded', function() {
            const articleContent = document.getElementById('blog-content');
            const headings = articleContent.querySelectorAll('h1, h2, h3, h4, h5, h6');
            const tocList = document.getElementById('toc-list');

            if (headings.length > 0) {
                headings.forEach((heading, index) => {
                    // Add an ID to each heading for anchor links
                    const headingId = `heading-${index}`;
                    heading.setAttribute('id', headingId);

                    // Create a TOC item
                    const listItem = document.createElement('li');
                    const link = document.createElement('a');
                    link.href = `#${headingId}`;
                    link.textContent = heading.textContent;
                    link.classList.add('toc-link');

                    // Indent based on heading level (h2, h3, etc.)
                    if (heading.tagName.toLowerCase() === 'h2') {
                        listItem.style.marginLeft = '5px';
                    } else if (heading.tagName.toLowerCase() === 'h3') {
                        listItem.style.marginLeft = '10px';
                    } else if (heading.tagName.toLowerCase() === 'h4') {
                        listItem.style.marginLeft = '15px';
                    } else if (heading.tagName.toLowerCase() === 'h5') {
                        listItem.style.marginLeft = '20px';
                    } else if (heading.tagName.toLowerCase() === 'h6') {
                        listItem.style.marginLeft = '25px';
                    }

                    // Smooth scroll on click
                    link.addEventListener('click', (e) => {
                        e.preventDefault();
                        document.getElementById(headingId).scrollIntoView({
                            behavior: 'smooth'
                        });
                    });

                    listItem.appendChild(link);
                    tocList.appendChild(listItem);
                });
            } else {
                // Hide TOC if no headings found
                document.querySelector('.table-of-contents').style.display = 'none';
            }
        });
        // End Table of Contents (TOC) generation


        // blog promotion show
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {

                const promoBox = document.getElementById('sticky-promo-box');

                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const title = entry.target.textContent.trim();
                        console.log(`Section visible: ${title}`);

                        if (title == "PromotionShow") {
                            console.log(`Section visible block: ${title}`);
                            promoBox.style.display = 'block';
                        }
                        if (title == "Categories") {
                            console.log(`Section visible none: ${title}`);
                            promoBox.style.display = 'none';
                        }
                    }
                });
            }, {
                root: null,
                threshold: 1.0 // 0.5 Trigger when 50% visible
            });

            // Target headings
            const targetHeadings = document.querySelectorAll('h3.widget-title');
            targetHeadings.forEach(heading => {
                const text = heading.textContent.toLowerCase();
                if (text.includes('promotion') || text.includes('categories') || text.includes(
                        'promotionshow')) {
                    observer.observe(heading);
                }
            });
        });
        // end blog promotion show



        // Function to remove old JSON-LD scripts and add new one ------------------------------------------------------------
        function updateJsonLd(newJsonLd) {
            // Remove all existing JSON-LD scripts
            document.querySelectorAll('.json-ld-script').forEach(script => script.remove());
            // Create new JSON-LD script element
            const script = document.createElement('script');
            script.type = 'application/ld+json';
            script.className = 'json-ld-script';
            script.textContent = JSON.stringify(newJsonLd);
            // Append the new script to the head or body
            document.head.appendChild(script);
        }

        // Example: Call updateJsonLd with new JSON-LD data (replace with dynamic data as needed)
        // This can be triggered on an event or page load
        document.addEventListener('DOMContentLoaded', function() {
            const jsonLdScripts = document.querySelectorAll('script[type="application/ld+json"]');
            // Remove each one
            jsonLdScripts.forEach(script => {
                script.remove();
            });
            // console.log('Removed', jsonLdScripts.length, 'JSON-LD scripts');
            const newJsonLdData = {!! $jsonLd !!}; // Use Blade to inject initial JSON-LD
            updateJsonLd(newJsonLdData);
        });
        // end Function to remove old JSON-LD scripts and add new one ------------------------------------------------------------
    </script>
@endpush

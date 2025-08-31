{{-- <section class="blog-area ptb-100">
    <div class="container">
        <div class="section-title">
            <h2>Latest Blogs</h2>
        </div>
        <div class="row">
            @foreach ($blogposts as $blogpost)
            <div class="col-lg-4 col-md-6">
                <div class="single-blog-post">
                    <div class="post-assets/image">
                        <a rel="nofollow"
                            href="{{$blogpost->link}}"><img
                                src="{{ $blogpost->jetpack_featured_media_url }}" alt="assets/image"></a>
                    </div>
                    <div class="post-content">
                        <div class="post-meta">
                            <ul>
                                <li>By: <a rel="nofollow"
                                        href="{{$blogpost->link}}">Codehunger Blogger</a></li>
                                <li>{{$blogpost->date}}</li>
                            </ul>
                        </div>
                        <h3><a rel="nofollow"
                                href="{{$blogpost->link}}">{{ $blogpost->title->rendered }}</a></h3>
                        <p>{{  substr(strip_tags($blogpost->content->rendered), 0, 100)}} ...</p>
                        <a rel="nofollow"
                            href="{{$blogpost->link}}"
                            class="read-more-btn">Read More <i class="fas fa-angle-right"></i></a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <div class="shape-img2"><img src="{{ asset('assets/image/2.svg') }}" alt="assets/image"></div>
    <div class="shape-img3"><img src="{{ asset('assets/image/3.svg') }}" alt="assets/image"></div>
</section> --}}

{{-- <section class="blog-area ptb-100">
    <div class="container">
        <div class="section-title">
            <h2>Latest Blogs</h2>
        </div>
        <div class="row">

            <div class="col-lg-4 col-md-6">
                <div class="single-blog-post">
                    <div class="post-assets/image">
                        <a rel="nofollow" href="https://blog.codehunger.in/importance-of-website-in-society/"><img src="https://blog.codehunger.in/wp-content/uploads/2023/11/importance-of-website-in-society.png" alt="assets/image"></a>
                    </div>
                    <div class="post-content">
                        <div class="post-meta">
                            <ul>
                                <li>By: <a rel="nofollow" href="https://blog.codehunger.in/importance-of-website-in-society/">Codehunger Blogger</a></li>
                                <li>2023-11-05T17:12:42</li>
                            </ul>
                        </div>
                        <h3><a rel="nofollow" href="https://blog.codehunger.in/importance-of-website-in-society/">Importance of website in society</a></h3>
                        <p>
Websites play a significant role in modern society and have become an integral part of our daily li ...</p>
                        <a rel="nofollow" href="https://blog.codehunger.in/importance-of-website-in-society/" class="read-more-btn">Read More <i class="fas fa-angle-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="single-blog-post">
                    <div class="post-assets/image">
                        <a rel="nofollow" href="https://blog.codehunger.in/what-is-seo-and-how-sep-helps-to-grow-our-website/"><img src="https://blog.codehunger.in/wp-content/uploads/2023/11/Untitled-2.png" alt="assets/image"></a>
                    </div>
                    <div class="post-content">
                        <div class="post-meta">
                            <ul>
                                <li>By: <a rel="nofollow" href="https://blog.codehunger.in/what-is-seo-and-how-sep-helps-to-grow-our-website/">Codehunger Blogger</a></li>
                                <li>2023-11-05T11:42:49</li>
                            </ul>
                        </div>
                        <h3><a rel="nofollow" href="https://blog.codehunger.in/what-is-seo-and-how-sep-helps-to-grow-our-website/">What is SEO and how SEP helps to grow our website?</a></h3>
                        <p>
SEO, or Search Engine Optimization, is a set of techniques and strategies aimed at improving the vi ...</p>
                        <a rel="nofollow" href="https://blog.codehunger.in/what-is-seo-and-how-sep-helps-to-grow-our-website/" class="read-more-btn">Read More <i class="fas fa-angle-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="single-blog-post">
                    <div class="post-assets/image">
                        <a rel="nofollow" href="https://blog.codehunger.in/what-steps-need-to-be-taken-before-publishing-a-website/"><img src="https://blog.codehunger.in/wp-content/uploads/2023/11/Untitled-1.png" alt="assets/image"></a>
                    </div>
                    <div class="post-content">
                        <div class="post-meta">
                            <ul>
                                <li>By: <a rel="nofollow" href="https://blog.codehunger.in/what-steps-need-to-be-taken-before-publishing-a-website/">Codehunger Blogger</a></li>
                                <li>2023-11-05T11:08:21</li>
                            </ul>
                        </div>
                        <h3><a rel="nofollow" href="https://blog.codehunger.in/what-steps-need-to-be-taken-before-publishing-a-website/">What steps need to be taken before publishing a website?</a></h3>
                        <p>
Before publishing a website, it&amp;#8217;s important to go through several steps to ensure that it is  ...</p>
                        <a rel="nofollow" href="https://blog.codehunger.in/what-steps-need-to-be-taken-before-publishing-a-website/" class="read-more-btn">Read More <i class="fas fa-angle-right"></i></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="shape-img2"><img src="{{ asset('assets/image/2.svg') }}" alt="assets/image"></div>
    <div class="shape-img3"><img src="{{ asset('assets/image/3.svg') }}" alt="assets/image"></div>
</section> --}}

<section class="blog-area ptb-100">
    <div class="container">
        <div class="section-title">
            <h2>Latest Blogs</h2>
        </div>
        <div class="row">

            @foreach ($latestBlogs as $blog)
                <div class="col-lg-4 col-md-6">
                    <div class="single-blog-post">
                        <div class="post-assets/image">
                            <a rel="nofollow" href="{{ route('blog-view', $blog->slug) }}"><img
                                    src="{{ asset('storage/' . $blog->featured_image) }}" alt="assets/image"></a>
                        </div>
                        <div class="post-content">
                            <div class="post-meta">
                                <ul>
                                    {{-- <li>By: <a rel="nofollow" href="{{ route('blog-view', $blog->slug) }}">Codehunger
                                            Blogger</a></li> --}}
                                    <li>{{ \Carbon\Carbon::parse($blog->publish_date)->format('M d, Y') }}</li>
                                </ul>
                            </div>
                            <h3><a rel="nofollow"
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

                            <a rel="nofollow" href="{{ route('blog-view', $blog->slug) }}" class="read-more-btn">Read
                                More <i class="flaticon-right-chevron"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="shape-img2"><img src="{{ asset('assets/image/2.svg') }}" alt="assets/image"></div>
    <div class="shape-img3"><img src="{{ asset('assets/image/3.svg') }}" alt="assets/image"></div>
</section>

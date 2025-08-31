<div class="works-area ptb-100 gray-bg">
    <div class="container">
        <div class="section-title">
            <span class="sub-title">Projects</span>
            <h2>Our Case Studies</h2>
            <!-- <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et
                dolore magna.</p> -->
        </div>

        <div class="team-slider owl-carousel owl-theme owl-loaded owl-drag">
            <div class="owl-stage-outer">
                <div class="owl-stage">
                    @foreach ($caseStudyblogs as $blog)
                        <div class="col-lg-4 col-md-6 owl-item ">
                            <div class="single-blog-post">
                                <div class="post-image">
                                    <a rel="nofollow" href="{{ route('blog-view', $blog->slug) }}"><img
                                            src="{{ asset('storage/' . $blog->featured_image) }}"
                                            alt="{{ $blog->title }}"></a>
                                </div>

                                <div class="post-content">
                                    <div class="post-meta">
                                        <ul>
                                            {{-- <li>By: <a href="blog-2.html">Sarah Taylor</a></li> --}}
                                            <li>{{ \Carbon\Carbon::parse($blog->publish_date)->format('M d, Y') }}
                                            </li>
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

                                    <a rel="nofollow" href="{{ route('blog-view', $blog->slug) }}"
                                        class="read-more-btn">Read
                                        More <i class="flaticon-right-chevron"></i></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="owl-nav">
                <button type="button" role="presentation" class="owl-prev"><i class="fa fa-arrow-left"></i></button>
                <button type="button" role="presentation" class="owl-next"><i class="fa fa-arrow-right"></i></button>
            </div>
            <div class="owl-dots disabled"></div>

        </div>
    </div>
</div>
<!-- End project area -->

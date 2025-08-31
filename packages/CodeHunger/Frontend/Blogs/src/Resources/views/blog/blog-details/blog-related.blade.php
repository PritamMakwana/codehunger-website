@if ($relatedBlogs->isNotEmpty())
    <section class="widget widget_aronix_posts_thumb">
        <h3 class="widget-title">Related Posts</h3>
        @foreach ($relatedBlogs as $related)
            <article class="item">
                <a href="{{ route('blog-view', $related->slug) }}" class="thumb">
                    <span class="fullimage cover bg1" role="img"
                        style="background-image: url({{ asset('storage/' . $related->featured_image) }}) !important;"></span>
                </a>
                <div class="info">
                    <time
                        datetime="2024-06-30">{{ \Carbon\Carbon::parse($related->updated_at)->format('d, F Y') }}</time>
                    <h4 class="title usmall"> <a
                            href="{{ route('blog-view', $related->slug) }}">{{ $related->title }}</a></h4>
                </div>

                <div class="clear"></div>
            </article>
        @endforeach
        </article>
    </section>
@endif

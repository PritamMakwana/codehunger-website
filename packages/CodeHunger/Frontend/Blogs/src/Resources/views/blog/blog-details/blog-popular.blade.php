<section class="widget widget_aronix_posts_thumb">
    <h3 class="widget-title">Popular Posts</h3>

    @foreach ($popularPosts as $post)
        <article class="item">
            <a href="{{ route('blog-view', $post->slug) }}" class="thumb">
                <span class="fullimage cover"
                    style="background-image: url({{ asset('storage/' . $post->featured_image) }}) !important;"
                    role="img"></span>
            </a>
            <div class="info">
                <time datetime="{{ $post->updated_at->format('Y-m-d') }}">
                    {{ $post->updated_at->format('F d, Y') }}
                </time>
                <h4 class="title usmall">
                    <a href="{{ route('blog-view', $post->slug) }}">{{ $post->title }}</a>
                </h4>
            </div>
            <div class="clear"></div>
        </article>
    @endforeach
</section>

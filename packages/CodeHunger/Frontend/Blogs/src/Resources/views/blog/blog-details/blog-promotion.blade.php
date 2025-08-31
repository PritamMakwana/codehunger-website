  <section class="widget widget_aronix_posts_thumb">
      <h3 class="widget-title">Quick Link</h3>
      @if ($blog->promotion && $blog->promotion->promotion_image)
          <div class="blog-wise-promotion my-4 text-center">
              <a href="{{ $blog->promotion->promotion_link ?? '#' }}" target="_blank" rel="noopener noreferrer">
                  <img src="{{ $blog->promotion->promotion_image }}" alt="Promotion" class="img-fluid">
              </a>
          </div>
      @else
          <div class="blog-wise-promotion my-4 text-center">
              <a href="{{ $promotionDefault->link ?? '#' }}" target="_blank" rel="noopener noreferrer">
                  <img src="{{ $promotionDefault->image }}" alt="Promotion" class="img-fluid">
              </a>
          </div>
      @endif
      <div id="sticky-promo-box">
          <h3 class="widget-title">Quick Link</h3>
          @if ($blog->promotion && $blog->promotion->promotion_image)
              <div class="blog-wise-promotion my-4 text-center">
                  <a href="{{ $blog->promotion->promotion_link ?? '#' }}" target="_blank" rel="noopener noreferrer">
                      <img src="{{ $blog->promotion->promotion_image }}" alt="Promotion" class="img-fluid">
                  </a>
              </div>
          @else
              <div class="blog-wise-promotion my-4 text-center">
                  <a href="{{ $promotionDefault->link ?? '#' }}" target="_blank" rel="noopener noreferrer">
                      <img src="{{ $promotionDefault->image }}" alt="Promotion" class="img-fluid">
                  </a>
              </div>
          @endif
      </div>
  </section>

<?php

namespace CodeHunger\Frontend\Blogs\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use CodeHunger\Admin\Blog\Models\Blog;
use CodeHunger\Admin\Blog\Models\BlogRelated;
use CodeHunger\Admin\Blog\Models\BlogCategory;
use CodeHunger\Admin\Blog\Models\BlogPromotion;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class FrontendBlogsController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the list of published blogs.
     *
     * @method GET /our-blogs
     * @return \Illuminate\View\View
     */
    public function getOurBlogsPage()
    {
        try {
            $blogs = Blog::where('is_published', 'true')->orderBy('created_at', 'desc')->paginate(6);
            $this->seo()->setTitle('Discover Our Story: Leaders in Web and Mobile App Development');
            $this->seo()->setCanonical(url('/our-blogs'));
            SEOMeta::addKeyword(['Website and Mobile App Development Company in Bihar India', 'website company in usa', 'top website and mobile app', 'computer application']);
            $this->seo()->setDescription('Our web development is optimized for search engines to get more website traffic or you can say SEO friendly, for social media and digital marketing');
            return view('blogs::blog.our-blogs', compact('blogs'));
        } catch (Exception $e) {
            Log::error('Error fetching in getOurBlogsPage : ' . $e->getMessage());
            return redirect()->back()->with('error',  $e->getMessage());
        }
    }

    /**
     * Display blogs filtered by category.
     *
     * @method GET /blogs/category/{slug}
     * @param string $slug
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function getBlogsByCategory($slug)
    {
        try {
            $category = BlogCategory::where('slug', $slug)->firstOrFail();
            $blogs = $category->blogs()->where('is_published', true)->paginate(6);
            $this->seo()->setTitle('Blogs in Category: ' . $category->name);
            $this->seo()->setCanonical(url()->current());
            SEOMeta::addKeyword([$category->name, 'blog category']);
            $this->seo()->setDescription('Discover blog posts under the category: ' . $category->name);
            return view('blogs::blog.our-blogs', compact('blogs', 'category'));
        } catch (Exception $e) {
            Log::error('Error fetching blogs by category: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Category not found!');
        }
    }

    /**
     * Display a specific blog post by slug.
     *
     * @method GET /blog/{slug}
     * @param string $slug
     * @return \Illuminate\View\View
     */
    public function getBlogViewPage($slug)
    {
        try {
            $blog = Blog::where('slug', $slug)->firstOrFail();

            // get blog categories
            $blogCategories = BlogCategory::get();

            // next and previous page redirect
            $previous = Blog::where('is_published', 'true')
                ->where('id', '<', $blog->id)
                ->orderBy('id', 'desc')
                ->first();
            $next = Blog::where('is_published', 'true')
                ->where('id', '>', $blog->id)
                ->orderBy('id', 'asc')
                ->first();

            // seo of blog
            $this->seo()->setTitle($blog->seo?->title ?? $blog->title);
            $this->seo()->setCanonical(url('/blog/' . $slug));
            $keywords = $blog->seo?->keywords ?? [$blog->title];
            SEOMeta::addKeyword($keywords);
            $description = $blog->seo?->description ?? \Illuminate\Support\Str::limit(strip_tags($blog->content), 150);
            $this->seo()->setDescription($description);
            $this->seo()->opengraph()->addImage(asset('storage/' . $blog->featured_image));

            $jsonLd = $blog->seo?->json_ld ?? '';
            // related posts
            $relatedBlogIds = BlogRelated::where('blog_id', $blog->id)->value('related');
            $relatedBlogIds = json_decode($relatedBlogIds, true) ?? [];
            $relatedBlogs = Blog::whereIn('id', $relatedBlogIds)->get();

            // blog view count
            $blog->incrementUniqueViews();

            // popular post
            $popularPosts = Blog::orderBy('views', 'desc')
                ->where('is_published', 'true')
                ->limit(4)
                ->get();

            // recent post
            $recentPosts = Blog::where('is_published', 'true')
                ->orderBy('created_at', 'desc')
                ->limit(4)
                ->get();

            $promotionDefault = BlogPromotion::first();

            return view('blogs::blog.blog-view', compact(
                'blog',
                'previous',
                'next',
                'blogCategories',
                'relatedBlogs',
                'popularPosts',
                'recentPosts',
                'promotionDefault',
                'jsonLd'
            ));
        } catch (Exception $e) {
            Log::error('Error fetching in getBlogViewPage : ' . $e->getMessage());
            return redirect()->back()->with('error',  $e->getMessage());
        }
    }

    /**
     * Search blogs by title or content and return JSON suggestions.
     *
     * @method GET /blog/search
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchBlog(Request $request)
    {
        try {
            $query = $request->input('query');
            if (!$query) {
                return response()->json([]);
            }
            $blogs = Blog::where('is_published', true)
                ->where('title', 'LIKE', "%{$query}%")
                ->limit(5)
                ->get(['id', 'slug', 'title']);

            return response()->json($blogs);
        } catch (Exception $e) {
            Log::error('Error fetching in getBlogViewPage : ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}

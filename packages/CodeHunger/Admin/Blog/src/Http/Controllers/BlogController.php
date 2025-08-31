<?php

namespace CodeHunger\Admin\Blog\Http\Controllers;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use CodeHunger\Admin\Blog\Models\Blog;
use Yajra\DataTables\Facades\DataTables;
use CodeHunger\Admin\Blog\Models\BlogSeo;
use CodeHunger\Admin\Blog\Models\BlogRelated;
use CodeHunger\Admin\Blog\Models\BlogCategory;
use CodeHunger\Admin\Blog\Models\BlogBlogCategory;
use CodeHunger\Admin\Blog\Models\BlogWisePromotion;

class BlogController extends Controller
{

    /**
     * Display a listing of the blogs.
     *
     * @method GET  /admin/blogs
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $blogs = Blog::select(['id', 'featured_image', 'title', 'is_published', 'publish_date', 'created_at', 'slug'])
                    ->orderBy('created_at', 'desc');

                return DataTables::of($blogs)
                    ->editColumn('featured_image', function ($blog) {
                        return $blog->featured_image
                            ? '<img src="' . asset('storage/' . $blog->featured_image) . '" alt="Featured Image" width="50" style="height: 50px;">'
                            : '-';
                    })
                    ->editColumn('title', function ($blog) {
                        return '<a href="' . route('blog-view', ['slug' => $blog->slug]) . '" target="_blank">' . $blog->title . '</a>';
                    })
                    ->editColumn('is_published', function ($blog) {
                        return $blog->is_published == 'true'
                            ? '<i class="bx bx-calendar-check" style="color: green;"></i>'
                            : '<i class="bx bx-window-close" style="color: red;"></i>';
                    })
                    ->editColumn('publish_date', function ($blog) {
                        return $blog->publish_date ?? '-';
                    })
                    ->editColumn('created_at', function ($blog) {
                        return $blog->created_at ? $blog->created_at->format('Y-m-d H:i A') : '-';
                    })
                    ->addColumn('actions', function ($blog) {
                        $buttons = '<div class="d-flex gap-2">';

                        if (checkAccess('admin.blogs.show')) {
                            $buttons .= '<button class="btn btn-info btn-sm copy-link-btn"
                                        data-url="' . route('blog-view', ['slug' => $blog->slug]) . '"
                                        title="Copy public link">
                                        <i class="bx bx-copy"></i>
                                    </button>
                                    <span class="copy-success-message" style="display:none; color:green;">Copied!</span>

                                    <a href="' . route('admin.blogs.show', $blog->id) . '"
                                       class="btn btn-warning btn-sm" title="View">
                                       <i class="bx bx-show"></i>
                                    </a>';
                        }

                        if (checkAccess('admin.blogs.edit')) {
                            $buttons .= '<a href="' . route('admin.blogs.edit', $blog->id) . '"
                                        class="btn btn-success btn-sm">
                                        <i class="bx bxs-edit"></i>
                                    </a>';
                        }

                        if (checkAccess('admin.blogs.delete')) {
                            $buttons .= '<button class="btn btn-danger btn-sm delete-btn"
                                        data-id="' . $blog->id . '">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                    <form id="delete-form-' . $blog->id . '"
                                        action="' . route('admin.blogs.delete', $blog->id) . '" method="POST"
                                        style="display: none;">
                                        ' . csrf_field() . '
                                        ' . method_field('DELETE') . '
                                    </form>';
                        }

                        $buttons .= '</div>';

                        return $buttons;
                    })
                    ->rawColumns(['featured_image', 'title', 'is_published', 'actions'])
                    ->make(true);
            }

            return view('blog::blog.index');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new blog.
     *
     * @method GET /admin/blogs/create
     * @return \Illuminate\View\View
     */
    public function create()
    {
        try {
            $categories = BlogCategory::all();
            $blogs = Blog::all();
            return view('blog::blog.add', compact('categories', 'blogs'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a newly created blog in the database.
     *
     * @method POST /admin/blogs
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|unique:blogs,title',
            'content' => 'required',
            'featured_image' => 'nullable|image',
            'category_id' => 'nullable|array',
            'category_id.*' => 'exists:blog_categories,id',
            'is_published' => 'nullable|in:true',
            'publish_date' => 'nullable|date',
            'seo_title' => 'nullable|string',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string',
            'related_blogs' => 'nullable|array',
            'related_blogs.*' => 'exists:blogs,id',
            'promotion_image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'promotion_link' => 'nullable|url',
        ], [
            'title.required' => 'The blog title is required.',
            'title.unique' => 'The blog title has already been used.',
            'featured_image.required' => 'A featured image is required.',
            'featured_image.image' => 'The file must be a valid image.',
        ]);

        $blogData = [
            'title' => $request->title,
            'content' => $request->content,
            'is_published' => $request->is_published === 'true' ? 'true' : 'false',
            'publish_date' => $request->publish_date,
        ];

        try {
            DB::beginTransaction();

            if ($request->hasFile('featured_image')) {
                $blogData['featured_image'] = uploadImage($request->file('featured_image'), 'featured-image');
            }
            $blog = Blog::create($blogData);

            $blog->categories()->sync($request->category_id);

            $jsonLd = $this->generateBlogJsonLd($request, $blog);

            BlogSeo::create([
                'blog_id' => $blog->id,
                'title' => $request->seo_title,
                'description' => $request->seo_description,
                'keywords' => $request->seo_keywords,
                'json_ld' => json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ]);

            if ($request->has('related_blogs')) {
                BlogRelated::updateOrCreate(
                    ['blog_id' => $blog->id],
                    ['related' => json_encode($request->related_blogs)]
                );
            }

            if ($request->hasFile('promotion_image') || $request->filled('promotion_link')) {
                $promotionData = [
                    'blog_id' => $blog->id,
                    'promotion_link' => $request->promotion_link,
                ];

                if ($request->hasFile('promotion_image')) {
                    $promotionData['promotion_image'] = saveImageLive($request->file('promotion_image'), 'blog-wise-promotion');
                }

                BlogWisePromotion::create($promotionData);
            }

            DB::commit();

            return redirect()->route('admin.blogs.index')->with('success', 'Blog added successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    /**
     * Handle the upload of an image for blog content.
     *
     * @method POST /admin/blogs/image-upload
     * @param \Illuminate\Http\Request $request The HTTP request containing the image file to be uploaded.
     * @return \Illuminate\Http\JsonResponse Returns a JSON response with the URL of the uploaded image on success or an error message on failure.
     */
    public function imageUpload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif',
        ]);
        if ($request->hasFile('image')) {
            $path = uploadImage($request->file('image'), 'blog-content-image');
            return response()->json(['url' => asset('storage/' . $path)]);
        }
        return response()->json(['error' => 'Image upload failed'], 422);
    }

    /**
     * Show the form for editing the specified blog.
     *
     * @method GET /admin/blogs/{id}/edit
     * @param int $id
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            $selectedCategory = BlogBlogCategory::where('blog_id', $blog->id)->first();
            $categories = BlogCategory::all();

            $allBlogs = Blog::where('id', '!=', $id)->get();
            $relatedBlogIds = BlogRelated::where('blog_id', $id)->value('related');
            $relatedBlogIds = json_decode($relatedBlogIds, true) ?? [];

            return view('blog::blog.edit', compact('blog', 'categories', 'selectedCategory', 'allBlogs', 'relatedBlogIds'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Update the specified blog in the database.
     *
     * @method PUT /admin/blogs/{id}
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|unique:blogs,title,' . $id,
            'content' => 'required',
            'featured_image' => 'nullable|image',
            'category_id' => 'nullable|array',
            'category_id.*' => 'exists:blog_categories,id',
            'is_published' => 'nullable|in:true',
            'publish_date' => 'nullable|date',
            'seo_title' => 'nullable|string',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string',
            'related_blogs' => 'nullable|array',
            'related_blogs.*' => 'exists:blogs,id',
            'promotion_image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'promotion_link' => 'nullable|url',
        ]);

        try {

            DB::beginTransaction();
            $blog = Blog::findOrFail($id);

            $oldMediaUrls = extractMediaUrls($blog->content);
            $newMediaUrls = extractMediaUrls($request->content);
            $unusedUrls = array_diff($oldMediaUrls, $newMediaUrls);
            foreach ($unusedUrls as $url) {
                $path = public_path(parse_url($url, PHP_URL_PATH));
                if (file_exists($path)) {
                    unlink($path);
                }
            }


            // // edit add time content old image delete
            // $oldContent = $blog->content;
            // $newContent = $request->input('content');
            // preg_match_all('/<img[^>]+src="([^">]+)"/', $oldContent, $oldImageMatches);
            // preg_match_all('/<img[^>]+src="([^">]+)"/', $newContent, $newImageMatches);
            // $oldImages = $oldImageMatches[1] ?? [];
            // $newImages = $newImageMatches[1] ?? [];
            // $oldImages = array_filter($oldImages, fn($src) => !str_starts_with($src, 'data:image/'));
            // $newImages = array_filter($newImages, fn($src) => !str_starts_with($src, 'data:image/'));
            // $removedImages = array_diff($oldImages, $newImages);
            // foreach ($removedImages as $removedImage) {
            //     $relativePath = str_replace(url('storage') . '/', '', $removedImage);
            //     uploadImageRemove($relativePath);
            // }
            // // end edit add time content old image delete

            $blogData = [
                'title' => $request->title,
                'content' => $request->content,
                'is_published' => $request->is_published === 'true' ? 'true' : 'false',
                'publish_date' => $request->publish_date,
            ];

            if ($request->hasFile('featured_image')) {
                $blogData['featured_image'] = uploadImage($request->file('featured_image'), 'featured-image', $blog->featured_image);
            }

            $blog->update($blogData);

            $blog->categories()->sync($request->category_id);

            $jsonLd = $this->generateBlogJsonLd($request, $blog);

            BlogSeo::updateOrCreate(
                ['blog_id' => $blog->id],
                [
                    'title' => $request->seo_title,
                    'description' => $request->seo_description,
                    'keywords' => $request->seo_keywords,
                    'json_ld' => json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                ]
            );

            BlogRelated::updateOrCreate(
                ['blog_id' => $id],
                ['related' => json_encode($request->related_blogs ?? [])]
            );

            // Inside the try block, after related blogs update
            $promotionData = [
                'blog_id' => $id,
                'promotion_link' => $request->promotion_link,
            ];

            if ($request->hasFile('promotion_image')) {
                $promotionData['promotion_image'] = saveImageLive($request->file('promotion_image'), 'blog-wise-promotion', $blog->promotion->promotion_image ?? null);
            }

            BlogWisePromotion::updateOrCreate(
                ['blog_id' => $id],
                $promotionData
            );

            DB::commit();

            return redirect()->route('admin.blogs.edit', $id)->with('success', 'Blog updated successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified blog from the database.
     *
     * @method DELETE /admin/blogs/{id}
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $blog = Blog::findOrFail($id);

            // edit images delete
            // $oldContent = $blog->content;
            // preg_match_all('/<img[^>]+src="([^">]+)"/', $oldContent, $oldImageMatches);
            // $oldImages = $oldImageMatches[1] ?? [];
            // foreach ($oldImages as $removedImage) {
            //     $relativePath = str_replace(url('storage') . '/', '', $removedImage);
            //     uploadImageRemove($relativePath);
            // }
            // end edit images delete

            $mediaUrls = extractMediaUrls($blog->content);
            foreach ($mediaUrls as $url) {
                $path = public_path(parse_url($url, PHP_URL_PATH));
                if (file_exists($path)) {
                    unlink($path);
                }
            }

            uploadImageRemove($blog->featured_image);

            // Delete promotion image if exists
            if ($blog->promotion) {
                removeImageLive($blog->promotion->promotion_image);
                $blog->promotion->delete();
            }

            $blog->categories()->detach();
            $blog->seo()->delete();
            $blog->delete();
            DB::commit();
            return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified blog details.
     *
     * @method GET /admin/blogs/{id}/show
     * @param int $id
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show($id)
    {
        try {
            $blog = Blog::with(['categories', 'seo'])->findOrFail($id);

            $relatedBlogIds = BlogRelated::where('blog_id', $id)->value('related');
            $relatedBlogIds = json_decode($relatedBlogIds, true) ?? [];
            $relatedBlogs = Blog::whereIn('id', $relatedBlogIds)->get();

            return view('blog::blog.view', compact('blog', 'relatedBlogs'));
        } catch (Exception $e) {
            return redirect()->route('admin.blogs.index')->with('error', 'Blog not found or error occurred.');
        }
    }


    /**
     * Generate structured JSON-LD data for a blog post.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Blog $blog
     * @return array
     */
    private function generateBlogJsonLd(Request $request, $blog)
    {

        $get_host = "http://" . $_SERVER['HTTP_HOST'] . '/';

        $author = Auth::guard('admin')->user();
        $blogUrl = route('blog-view', $blog->slug);
        $articleId = $blogUrl . '#article';
        $primaryImageId = $blogUrl . '#primaryimage';
        $breadcrumbId = $blogUrl . '#breadcrumb';
        $organizationId = $get_host . '#organization';
        $personId = $get_host . '#/schema/person/' . md5($author->email);
        $websiteId = $get_host . '#website';
        $authorUrl = $get_host . 'author/' . Str::slug($author->name);
        $keywordsArray = array_map('trim', explode(',', $request->seo_keywords));
        $thumbnailUrl = asset('storage/' . $blog->featured_image);

        $jsonLd = [
            "@context" => "https://schema.org",
            "@graph" => [
                [
                    "@type" => "Article",
                    "@id" => $articleId,
                    "isPartOf" => [
                        "@id" => $blogUrl
                    ],
                    "author" => [
                        "name" => 'CodeHunger Pvt. Ltd.',
                        "@id" => $personId
                    ],
                    "headline" => $request->title,
                    "datePublished" => $request->publish_date,
                    "dateModified" => now()->toIso8601String(),
                    "mainEntityOfPage" => [
                        "@id" => $blogUrl
                    ],
                    "wordCount" => str_word_count(strip_tags($request->content)),
                    "commentCount" => 0,
                    "publisher" => [
                        "@id" => $organizationId
                    ],
                    "image" => [
                        "@id" => $primaryImageId
                    ],
                    "thumbnailUrl" => $thumbnailUrl,
                    "keywords" => $keywordsArray,
                    "articleSection" => [
                        "Web Development"
                    ],
                    "inLanguage" => "en-US",
                    "potentialAction" => [
                        [
                            "@type" => "CommentAction",
                            "name" => "Comment",
                            "target" => [
                                $blogUrl . "#respond"
                            ]
                        ]
                    ]
                ],
                [
                    "@type" => "WebPage",
                    "@id" => $blogUrl,
                    "url" => $blogUrl,
                    "name" => $request->title,
                    "isPartOf" => [
                        "@id" => $websiteId
                    ],
                    "primaryImageOfPage" => [
                        "@id" => $primaryImageId
                    ],
                    "image" => [
                        "@id" => $primaryImageId
                    ],
                    "thumbnailUrl" => $thumbnailUrl,
                    "datePublished" => $request->publish_date,
                    "dateModified" => now()->toIso8601String(),
                    "description" => Str::limit(strip_tags($request->content), 150),
                    "breadcrumb" => [
                        "@id" => $breadcrumbId
                    ],
                    "inLanguage" => "en-US",
                    "potentialAction" => [
                        [
                            "@type" => "ReadAction",
                            "target" => [
                                $blogUrl
                            ]
                        ]
                    ]
                ],
                [
                    "@type" => "ImageObject",
                    "inLanguage" => "en-US",
                    "@id" => $primaryImageId,
                    "url" => $thumbnailUrl,
                    "contentUrl" => $thumbnailUrl,
                    "width" => 1200,
                    "height" => 627,
                    "caption" => "Blog featured image"
                ],
                [
                    "@type" => "BreadcrumbList",
                    "@id" => $breadcrumbId,
                    "itemListElement" => [
                        [
                            "@type" => "ListItem",
                            "position" => 1,
                            "name" => "Home",
                            "item" => $get_host . '/'
                        ],
                        [
                            "@type" => "ListItem",
                            "position" => 2,
                            "name" => $request->title
                        ]
                    ]
                ],
                [
                    "@type" => "WebSite",
                    "@id" => $websiteId,
                    "url" => $get_host,
                    "name" => config('app.name'),
                    "description" => "Website and Application Developement Company",
                    "publisher" => [
                        "@id" => $organizationId
                    ],
                    "potentialAction" => [
                        [
                            "@type" => "SearchAction",
                            "target" => [
                                "@type" => "EntryPoint",
                                "urlTemplate" => $get_host . "?s={search_term_string}"
                            ],
                            "query-input" => "required name=search_term_string"
                        ]
                    ],
                    "inLanguage" => "en-US"
                ],
                [
                    "@type" => "Organization",
                    "@id" => $organizationId,
                    "name" => "CodeHunger Private Limited",
                    "url" => $get_host,
                    "logo" => [
                        "@type" => "ImageObject",
                        "inLanguage" => "en-US",
                        "@id" => $get_host . "#/schema/logo/image/",
                        "url" => asset('logo.png'),
                        "contentUrl" => asset('logo.png'),
                        "width" => 512,
                        "height" => 512,
                        "caption" => $blogUrl
                    ],
                    "image" => [
                        "@id" => $get_host . "#/schema/logo/image/"
                    ],
                    "sameAs" => [
                        "https://www.facebook.com/codehunger",
                        "https://twitter.com/codehunger2",
                        "https://www.instagram.com/code_hunger/?hl=en",
                        "https://www.youtube.com/codehunger"
                    ],
                    "contactPoint" => [
                        [
                            "@type" => "ContactPoint",
                            "telephone" => "+91-9470759951",
                            "contactType" => "Customer Service",
                            "areaServed" => "IN",
                            "availableLanguage" => ["English", "Hindi"]
                        ]
                    ]
                ],
                [
                    "@type" => "Person",
                    "@id" => $personId,
                    "name" => 'CodeHunger Pvt. Ltd.',
                    "image" => [
                        "@type" => "ImageObject",
                        "inLanguage" => "en-US",
                        "@id" => $get_host . "#/schema/person/image/",
                        "url" => $author->profile_photo_url ?? "https://secure.gravatar.com/avatar/" . md5($author->email) . "?s=96&d=mm&r=g",
                        "contentUrl" => $author->profile_photo_url ?? "https://secure.gravatar.com/avatar/" . md5($author->email) . "?s=96&d=mm&r=g",
                        "caption" => 'CodeHunger Pvt. Ltd.'
                    ],
                    "url" => $authorUrl
                ],
                [
                    "@type" => "Service",
                    "name" => "Website and Mobile App Development",
                    "provider" => [
                        "@type" => "Organization",
                        "name" => "CodeHunger Pvt. Ltd.",
                        "url" => "https://www.codehunger.in/"
                    ],
                    "serviceType" => "Custom Web Development, Android App Development, iOS App Development",
                    "areaServed" => [
                        "@type" => "Country",
                        "name" => ["India", "USA", "UK"]
                    ],
                    "offers" => [
                        "@type" => "Offer",
                        "priceCurrency" => "USD",
                        "price" => "$100",
                        "url" => "https://www.codehunger.in/contact",
                        "description" => "Starting from $100 for portfolio websites, custom quotes for advanced solutions."
                    ]
                ]
            ]
        ];

        return $jsonLd;
    }
}

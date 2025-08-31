<?php

namespace CodeHunger\Admin\Blog\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use CodeHunger\Admin\Blog\Models\BlogPromotion;

class BlogPromotionController extends Controller
{
    /**
     * Display the blog promotion management page.
     *
     * @method GET /admin/blogs/promotion
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        try {
            $promotion = BlogPromotion::first();
            return view('blog::promotions.index', compact('promotion'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store or update the blog promotion data.
     *
     * @method POST /admin/blogs/promotion
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'image' => 'nullable|image',
            'link' => 'nullable|url',
        ]);

        try {
            $promotion = BlogPromotion::first();
            $data = [
                'link' => $request->link,
            ];

            if ($request->hasFile('image')) {
                $data['image'] = saveImageLive($request->file('image'), 'blog-promotion', $promotion?->image);
            }

            if ($promotion) {
                $promotion->update($data);
            } else {
                BlogPromotion::create($data);
            }

            return redirect()->route('admin.blogs.promotion.index')->with('success', 'Blog promotion updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}

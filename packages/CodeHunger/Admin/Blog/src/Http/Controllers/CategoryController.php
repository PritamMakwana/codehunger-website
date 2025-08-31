<?php

namespace CodeHunger\Admin\Blog\Http\Controllers;

use CodeHunger\Admin\Blog\Models\BlogCategory;
use CodeHunger\Admin\Users\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CategoryController extends Controller
{

 /**
     * Display a listing of blog categories.
     *
     * @method GET /admin/blogs/categories
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            $categories = BlogCategory::with('user')->get();
            return view('blog::categories.index', compact('categories'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form to create a new category.
     *
     * @method GET /admin/blogs/categories/create
     * @return \Illuminate\View\View
     */
    public function create()
    {
        try {
            $users = User::all(); // Fetch users for the select box
            return view('blog::categories.add', compact('users'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a newly created category in the database.
     *
     * @method POST /admin/blogs/categories
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:blog_categories,name',
            'user_id' => 'nullable|exists:users,id',
        ], [
            'name.required' => 'The category name is required.',
            'name.unique' => 'The category name has already been taken.',
        ]);

        try {
            BlogCategory::create([
                'name' => $request->name,
                'user_id' => $request->user_id ?? null,
            ]);

            return redirect()->route('admin.blogs.categories.index')->with('message', 'Category created successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing an existing category.
     *
     * @method GET /admin/blogs/categories/{id}/edit
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        try {
            $category = BlogCategory::findOrFail($id);
            $users = User::all(); // Fetch users for the select box
            return view('blog::categories.edit', compact('category', 'users'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update an existing category in the database.
     *
     * @method PUT /admin/blogs/categories/{id}
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $category = BlogCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|unique:blog_categories,name,' . $id,
            'user_id' => 'nullable|exists:users,id',
        ], [
            'name.required' => 'The category name is required.',
            'name.unique' => 'The category name has already been taken.',
        ]);

        try {
            $category->update([
                'name' => $request->name,
                'user_id' => $request->user_id,
            ]);

            return redirect()->route('admin.blogs.categories.index')->with('message', 'Category updated successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete an existing category from the database.
     *
     * @method GET /admin/blogs/categories/delete/{id}
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $category = BlogCategory::findOrFail($id);
            $category->delete();

            return redirect()->route('admin.blogs.categories.index')->with('message', 'Category deleted successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

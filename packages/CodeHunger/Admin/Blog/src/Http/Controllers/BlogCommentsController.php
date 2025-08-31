<?php

namespace CodeHunger\Admin\Blog\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use CodeHunger\Admin\Blog\Models\BlogComment;

class BlogCommentsController extends Controller
{

    /**
     * Display a listing of the blogs comments.
     *
     * @method GET  /admin/blogs/comments
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            $blogComments = BlogComment::with('blog')->orderBy('created_at', 'desc')->get();
            return view('blog::comments.index', compact('blogComments'));
        } catch (Exception $e) {
            Log::error("message" . $e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete an existing blogs comments from the database.
     *
     * @method delete /admin/blogs/comments/{id}
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $comment = BlogComment::findOrFail($id);
            $comment->delete();
            return redirect()->route('admin.blogs.comments.index')->with('message', 'Comment deleted successfully!');
        } catch (\Exception $e) {
            Log::error("Error deleting comment: " . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete comment.');
        }
    }
}

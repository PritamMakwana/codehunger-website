<?php

namespace Codehunger\Theme\Http\Controllers;

use Codehunger\Blog\Entities\Blog;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;


class ThemeController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | Knowledgebase Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles to store data, edit data, update data
    | and show the data from the database on the index page. 
    |
    */


    /**
     * Display a listing of the resource.
     * @method GET /admin/blog
     * @return Renderable
     */

    public function index()
    {
        $active = 'blog';
        $blogs = Blog::orderBy('id', 'DESC')->get();
        return view('blog::blog.index', compact('blogs', 'active'));
    }

}

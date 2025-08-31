<?php

use CodeHunger\Frontend\Blogs\Http\Controllers\FrontendBlogsController;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//load the our blog page
Route::get('/our-blogs', [FrontendBlogsController::class, 'getOurBlogsPage'])->name('our-blogs');
Route::get('/blogs/category/{slug}', [FrontendBlogsController::class, 'getBlogsByCategory'])->name('blog.category');
Route::get('/blog/{slug}', [FrontendBlogsController::class, 'getBlogViewPage'])->name('blog-view');
Route::post('/blog/search', [FrontendBlogsController::class, 'searchBlog'])->name('blog-search');

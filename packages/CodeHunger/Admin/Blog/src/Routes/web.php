<?php

use Illuminate\Support\Facades\Route;
use CodeHunger\Admin\Blog\Http\Controllers\BlogController;
use CodeHunger\Admin\Blog\Http\Controllers\CategoryController;
use CodeHunger\Admin\Blog\Http\Controllers\BlogCommentsController;
use CodeHunger\Admin\Blog\Http\Controllers\BlogPromotionController;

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

Route::middleware(['web', 'isAdminLogin', 'role.permission'])->prefix('admin/blogs/categories')->name('admin.blogs.categories.')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::get('/create', [CategoryController::class, 'create'])->name('create');
    Route::post('/', [CategoryController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [CategoryController::class, 'edit'])->name('edit');
    Route::put('/{id}', [CategoryController::class, 'update'])->name('update');
    Route::get('/delete/{id}', [CategoryController::class, 'destroy'])->name('delete');
});

Route::middleware(['web', 'isAdminLogin', 'role.permission'])->prefix('admin/blogs')->name('admin.blogs.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/create', [BlogController::class, 'create'])->name('create');
    Route::post('/', [BlogController::class, 'store'])->name('store');
    Route::get('/{id}/show', [BlogController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [BlogController::class, 'edit'])->name('edit');
    Route::put('/{id}', [BlogController::class, 'update'])->name('update');
    Route::delete('/{id}', [BlogController::class, 'destroy'])->name('delete');
    Route::post('/image-upload', [BlogController::class, 'imageUpload'])->name('image.upload');

    Route::get('/promotion', [BlogPromotionController::class, 'index'])->name('promotion.index');
    Route::post('/promotion', [BlogPromotionController::class, 'storeOrUpdate'])->name('promotion.store');
});

Route::middleware(['web', 'isAdminLogin', 'role.permission'])->prefix('admin/blogs/comments')->name('admin.blogs.comments.')->group(function () {
    Route::get('/', [BlogCommentsController::class, 'index'])->name('index');
    Route::get('/{id}/show', [BlogCommentsController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [BlogCommentsController::class, 'edit'])->name('edit');
    Route::delete('/{id}', [BlogCommentsController::class, 'destroy'])->name('destroy');
});

<?php

use Illuminate\Support\Facades\Route;
use CodeHunger\Admin\Product\Http\Controllers\ProductController;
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

Route::middleware(['web','isAdminLogin','role.permission'])->prefix('admin')->name('admin.')->controller(ProductController::class)->group(function () {
    Route::get('/product', 'index')->name('product');
    Route::get('/product-add-page', 'addProductPage')->name('product.add.page');
    Route::post('/product-add-data', 'addProductData')->name('product.add.data');
    Route::get('/product/{id}/edit', 'addEditPage')->name('product.edit.page');
    Route::put('/product/{id}', 'updateProduct')->name('product.update');
    Route::get('/product-delete/{id}', 'deleteProduct')->name('product.delete');
});

Route::post('quill/upload', [ProductController::class, 'uploadQuillFile'])->name('admin.quill.upload');


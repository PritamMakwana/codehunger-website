<?php

use Illuminate\Support\Facades\Route;
use CodeHunger\Admin\ProductEnquiry\Http\Controllers\ProductEnquiryController;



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

Route::middleware(['web', 'isAdminLogin', 'role.permission'])->prefix('admin/product-enquiry')->name('admin.product.enquiry.')->group(function () {
    Route::get('/', [ProductEnquiryController::class, 'index'])->name('index');
    Route::get('/{id}/view', [ProductEnquiryController::class, 'view'])->name('show');
    Route::delete('/delete/{id}', [ProductEnquiryController::class, 'destroy'])->name('delete');
});

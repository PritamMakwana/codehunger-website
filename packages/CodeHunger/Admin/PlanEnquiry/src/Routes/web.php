<?php

use CodeHunger\Admin\PlanEnquiry\Http\Controllers\PlanEnquiryController;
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

Route::middleware(['web', 'isAdminLogin', 'role.permission'])->prefix('admin/plan-enquiry')->name('admin.plan.enquiry.')->group(function () {
    Route::get('/', [PlanEnquiryController::class, 'index'])->name('index');
    Route::get('/{id}/view', [PlanEnquiryController::class, 'view'])->name('show');
    Route::delete('/delete/{id}', [PlanEnquiryController::class, 'destroy'])->name('delete');
});

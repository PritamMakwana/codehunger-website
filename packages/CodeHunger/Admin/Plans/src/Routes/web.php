<?php

use CodeHunger\Admin\Plans\Http\Controllers\PlanFeaturesController;
use CodeHunger\Admin\Plans\Http\Controllers\PlansController;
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

Route::middleware(['web', 'isAdminLogin', 'role.permission'])->prefix('admin/plans')->name('admin.plans.')->group(function () {
    Route::get('/', [PlansController::class, 'index'])->name('index');
    Route::get('/create', [PlansController::class, 'create'])->name('create');
    Route::post('/', [PlansController::class, 'store'])->name('store');
    Route::get('/{id}/view', [PlansController::class, 'view'])->name('view');
    Route::get('/{id}/edit', [PlansController::class, 'edit'])->name('edit');
    Route::put('/{id}', [PlansController::class, 'update'])->name('update');
    Route::get('/delete/{id}', [PlansController::class, 'destroy'])->name('delete');
});


Route::middleware(['web', 'isAdminLogin', 'role.permission'])->prefix('admin/plans/features')->name('admin.plans.features.')->group(function () {
    Route::get('/create/{planId}', [PlanFeaturesController::class, 'create'])->name('create');
    Route::post('/', [PlanFeaturesController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [PlanFeaturesController::class, 'edit'])->name('edit');
    Route::put('/{id}', [PlanFeaturesController::class, 'update'])->name('update');
    Route::get('/delete/{id}', [PlanFeaturesController::class, 'destroy'])->name('delete');
});

<?php

use CodeHunger\Admin\Admins\Http\Controllers\AdminsController;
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

Route::middleware(['web', 'isAdminLogin', 'role.permission'])->prefix('admin/admins')->name('admin.admins.')->group(function () {
    Route::get('/', [AdminsController::class, 'index'])->name('index');
    Route::get('/create', [AdminsController::class, 'create'])->name('create');
    Route::post('/', [AdminsController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [AdminsController::class, 'edit'])->name('edit');
    Route::put('/{id}', [AdminsController::class, 'update'])->name('update');
    Route::get('/delete/{id}', [AdminsController::class, 'destroy'])->name('delete');
});

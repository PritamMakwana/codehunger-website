<?php

use CodeHunger\Admin\Roles\Http\Controllers\RolePermissionsController;
use CodeHunger\Admin\Roles\Http\Controllers\RolesController;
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

Route::middleware(['web','isAdminLogin','role.permission'])->prefix('admin/roles')->name('admin.roles.')->group(function () {
    Route::get('/', [RolesController::class, 'index'])->name('index');
    Route::get('/create', [RolesController::class, 'create'])->name('create');
    Route::post('/', [RolesController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [RolesController::class, 'edit'])->name('edit');
    Route::put('/{id}', [RolesController::class, 'update'])->name('update');
    Route::get('/delete/{id}', [RolesController::class, 'destroy'])->name('delete');
});

Route::middleware(['web','isAdminLogin','role.permission'])->prefix('admin/role-permissions')->name('admin.role.permissions.')->group(function () {
    Route::get('/', [RolePermissionsController::class, 'index'])->name('index');
    Route::get('/{id}/edit', [RolePermissionsController::class, 'edit'])->name('edit');
    Route::post('/update', [RolePermissionsController::class, 'update'])->name('update');
});

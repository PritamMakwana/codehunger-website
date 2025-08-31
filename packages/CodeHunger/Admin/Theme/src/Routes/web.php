<?php

use CodeHunger\Admin\Theme\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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

Auth::routes();
Route::prefix('admin')->middleware(['web', 'notLogout'])->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('admin.showLoginForm');
    Route::get('login', [LoginController::class, 'login'])->name('admin.login');
    Route::post('send-otp', [LoginController::class, 'sendOtp'])->name('sendOtp');
    Route::post('verify-otp', [LoginController::class, 'verifyOtp'])->name('verifyOtp');
});
Route::prefix('admin')->middleware(['web'])->group(function () {
    Route::get('logout', [LoginController::class, 'logout'])->name('admin.logout');
});

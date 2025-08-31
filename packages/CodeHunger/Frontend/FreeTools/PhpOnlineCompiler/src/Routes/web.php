<?php

use CodeHunger\Frontend\FreeTools\PhpOnlineCompiler\Http\Controllers\PhpCompilerController;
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

Route::group(['prefix' => '/free', 'middleware' => ['web']], function () {
    Route::get('/php-online-compiler', [PhpCompilerController::class, 'phpOnlineCompilerPage'])->name('php-online-compiler-page');
    Route::post('/php-online-compiler-data', [PhpCompilerController::class, 'phpOnlineCompilerData'])->name('php-online-compiler-data');
});

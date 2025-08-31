<?php

use CodeHunger\Frontend\FreeTools\JavaScriptOnlineCompiler\Http\Controllers\JavascriptCompilerController;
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
    Route::get('/javascript-online-compiler', [JavascriptCompilerController::class, 'javascriptOnlineCompilerPage'])->name('free.javascript.online.compiler.page');
});

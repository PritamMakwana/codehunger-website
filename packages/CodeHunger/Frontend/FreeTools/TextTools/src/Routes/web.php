<?php

use Illuminate\Support\Facades\Route;
use CodeHunger\Frontend\FreeTools\TextTools\Http\Controllers\TextReverserController;
use CodeHunger\Frontend\FreeTools\TextTools\Http\Controllers\CaseConverterController;
use CodeHunger\Frontend\FreeTools\TextTools\Http\Controllers\RemoveDuplicateLinesController;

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
    Route::get('/text-case-converter-free', [CaseConverterController::class, 'index'])->name('freetool.case-converter');
    Route::get('/free-duplicate-line-cleaner', [RemoveDuplicateLinesController::class, 'index'])->name('freetool.remove-duplicate-lines');
    Route::get('/reverse-your-text-free-tool', [TextReverserController::class, 'index'])->name('freetool.text-reverser');
});

<?php

use Illuminate\Support\Facades\Route;
use CodeHunger\Frontend\FreeTools\PDFTools\Http\Controllers\RotatePDFController;
use CodeHunger\Frontend\FreeTools\PDFTools\Http\Controllers\MergePDFsConverterController;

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
    Route::get('/combine-pdf-files-free-tool', [MergePDFsConverterController::class, 'index'])->name('freetool.merge-pdfs');
    Route::get('/rotate-pages-in-pdf-free', [RotatePDFController::class, 'index'])->name('freetool.rotate-pdf');
});

<?php

use CodeHunger\Frontend\FreeTools\ImageTools\Http\Controllers\ImageCompressorController;
use Illuminate\Support\Facades\Route;
use CodeHunger\Frontend\FreeTools\ImageTools\Http\Controllers\ImageResizerToolController;
use CodeHunger\Frontend\FreeTools\ImageTools\Http\Controllers\PNGToJPGConverterToolController;
use CodeHunger\Frontend\FreeTools\ImageTools\Http\Controllers\ImageToBase64ConverterController;
use CodeHunger\Frontend\FreeTools\ImageTools\Http\Controllers\WebpConverterController;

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
    Route::get('/image-to-base64-converter', [ImageToBase64ConverterController::class, 'index'])->name('freetool.image-to-base64-converter');
    Route::get('/png-to-jpg-converter', [PNGToJPGConverterToolController::class, 'index'])->name('freetool.png-to-jpg-converter');
    Route::get('/image-resizer', [ImageResizerToolController::class, 'index'])->name('freetool.image-resizer');
    Route::get('/webp-converter', [WebpConverterController::class, 'index'])->name('freetool.webp-converter');
    Route::get('/image-compressor', [ImageCompressorController::class, 'index'])->name('freetool.image-compressor');
});

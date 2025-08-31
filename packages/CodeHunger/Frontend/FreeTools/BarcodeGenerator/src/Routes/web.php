<?php

use CodeHunger\Frontend\FreeTools\BarcodeGenerator\Http\Controllers\BarcodeGeneratorController;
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
    Route::get('/barcode-generator', [BarcodeGeneratorController::class, 'barcodeGeneratorPage'])->name('barcode-generator');
    Route::post('/barcode-generator-data', [BarcodeGeneratorController::class, 'barcodeGeneratorData'])->name('barcode-generator-data');
});

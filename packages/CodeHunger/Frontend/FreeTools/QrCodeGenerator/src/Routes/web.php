<?php


use CodeHunger\Frontend\FreeTools\QrCodeGenerator\Http\Controllers\QRCodeGeneratorController;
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
    Route::get('/qrcode-generator', [QRCodeGeneratorController::class, 'qrCodeGeneratorPage'])->name('qrcode-generator');
    Route::post('/qrcode-generator-data', [QRCodeGeneratorController::class, 'qrCodeGeneratorData'])->name('qrcode-generator-data');
});

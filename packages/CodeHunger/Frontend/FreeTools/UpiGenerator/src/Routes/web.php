<?php


use CodeHunger\Frontend\FreeTools\UpiGenerator\Http\Controllers\UpiLinkGeneratorController;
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
    Route::get('/upi-link-generator', [UpiLinkGeneratorController::class, 'UpIGeneratorPage'])->name('upi-generator');
    Route::get('/upi-generator/{upi}/{amount}', [UpiLinkGeneratorController::class, 'UpIGeneratorLink'])->name('upi-generator-data-link');
});

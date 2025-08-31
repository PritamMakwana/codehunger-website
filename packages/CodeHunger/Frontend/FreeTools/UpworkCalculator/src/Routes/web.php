<?php

use CodeHunger\Frontend\FreeTools\UpworkCalculator\Http\Controllers\UpworkCalculatorController;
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
    Route::get('/upwork-fee-calculator', [UpworkCalculatorController::class, 'upworkPage'])->name('upwork-page');
    Route::post('/upwork-calculate', [UpworkCalculatorController::class, 'calculate'])->name('upwork-data');
});

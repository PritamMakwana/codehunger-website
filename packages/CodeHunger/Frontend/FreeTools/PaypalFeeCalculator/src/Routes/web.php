<?php


use CodeHunger\Frontend\FreeTools\PaypalFeeCalculator\Http\Controllers\PayPalCalculatorController;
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
    Route::get('/paypal-fee-calculator-for-sellers-and-international-transactions', [PayPalCalculatorController::class, 'payPalPage'])->name('paypal-page');
    Route::post('/paypal-fee-structures', [PayPalCalculatorController::class, 'getFeeStructures'])->name('paypal-fee-structures');
    Route::post('/paypal-submit', [PayPalCalculatorController::class, 'getSubmitData'])->name('paypal-submit');
});

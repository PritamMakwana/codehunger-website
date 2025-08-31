<?php

use CodeHunger\Frontend\FreeTools\InvoiceGenerator\Http\Controllers\InvoiceGeneratorController;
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
    Route::get('/invoice-generator', [InvoiceGeneratorController::class, 'invoiceGeneratorPage'])->name('invoice-generator-page');
    Route::post('/invoice-generator-currency', [InvoiceGeneratorController::class, 'invoiceGeneratorCurrency'])->name('invoice-generator-currency');
    Route::post('/send-invoice-email', [InvoiceGeneratorController::class, 'sendEmail'])->name('send.invoice.email');
});

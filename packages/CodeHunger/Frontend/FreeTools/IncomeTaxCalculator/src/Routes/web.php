<?php



use CodeHunger\Frontend\FreeTools\IncomeTaxCalculator\Http\Controllers\IncomeTaxCalculatorPageCalculatorController;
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
    Route::get('/incometax-calculator', [IncomeTaxCalculatorPageCalculatorController::class, 'incomeTaxCalculatorPage'])->name('freetool.incometax-calculator');
});

<?php



use CodeHunger\Frontend\FreeTools\BulkTools\Http\Controllers\BulkToolsPageController;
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
    Route::get('/bmi-calculator', [BulkToolsPageController::class, 'BMICalculatorPage'])->name('freetool.bmi-calculator');
    Route::get('/password-strength-check', [BulkToolsPageController::class, 'PasswordStrengthCheckPage'])->name('freetool.password-strength-check');
    Route::get('/timezone-converter', [BulkToolsPageController::class, 'TimeZoneConverterPage'])->name('freetool.timezone-converter');
});

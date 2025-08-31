<?php

use Illuminate\Support\Facades\Route;
use CodeHunger\Frontend\FreeTools\AITools\Http\Controllers\AICodeExplainerController;
use CodeHunger\Frontend\FreeTools\AITools\Http\Controllers\AITextSummarizerController;
use CodeHunger\Frontend\FreeTools\AITools\Http\Controllers\AITweetGeneratorController;
use CodeHunger\Frontend\FreeTools\AITools\Http\Controllers\AIBlogTitleGeneratorController;
use CodeHunger\Frontend\FreeTools\AITools\Http\Controllers\AICoverLetterGeneratorController;
use CodeHunger\Frontend\FreeTools\AITools\Http\Controllers\AndroidAppCostEstimatorController;
use CodeHunger\Frontend\FreeTools\AITools\Http\Controllers\WebsiteAndAppCostEstimatorController;
use CodeHunger\Frontend\FreeTools\AITools\Http\Controllers\WebsiteDesignCostCalculatorController;
use CodeHunger\Frontend\FreeTools\AITools\Http\Controllers\DigitalMarketingCostEstimatorController;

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
    Route::get('/ai-text-summarizer', [AITextSummarizerController::class, 'index'])->name('freetool.ai-text-summarizer');
    Route::get('/ai-blog-title-generator', [AIBlogTitleGeneratorController::class, 'index'])->name('freetool.ai-blog-title-generator');
    Route::get('/ai-code-explainer', [AICodeExplainerController::class, 'index'])->name('freetool.ai-code-explainer');
    Route::get('/ai-cover-letter-generator', [AICoverLetterGeneratorController::class, 'index'])->name('freetool.ai-cover-letter-generator');
    Route::get('/ai-tweet-generator', [AITweetGeneratorController::class, 'index'])->name('freetool.ai-tweet-generator');

    Route::get('/website-design-cost-calculator', [WebsiteDesignCostCalculatorController::class, 'index'])->name('freetool.website-design-cost-calculator');
    Route::post('/save-analysis-website', [WebsiteDesignCostCalculatorController::class, 'saveAnalysisWebsite']);
    Route::post('/verify-otp-website', [WebsiteDesignCostCalculatorController::class, 'verifyOtpWebsite']);

    Route::get('/android-app-cost-estimator', [AndroidAppCostEstimatorController::class, 'index'])->name('freetool.android-app-cost-estimator');
    Route::post('/save-analysis-app', [AndroidAppCostEstimatorController::class, 'saveAnalysisApp']);
    Route::post('/verify-otp-app', [AndroidAppCostEstimatorController::class, 'verifyOtpApp']);

    Route::get('/digital-marketing-cost-estimator', [DigitalMarketingCostEstimatorController::class, 'index'])->name('freetool.digital-marketing-cost-estimator');
    Route::post('/save-analysis-marketing', [DigitalMarketingCostEstimatorController::class, 'saveAnalysisMarketing']);
    Route::post('/verify-otp-marketing', [DigitalMarketingCostEstimatorController::class, 'verifyOtpMarketing']);

});

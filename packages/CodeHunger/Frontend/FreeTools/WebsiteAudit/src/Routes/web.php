<?php

use CodeHunger\Frontend\FreeTools\WebsiteAudit\Http\Controllers\BrokenLinkCheckerController;
use CodeHunger\Frontend\FreeTools\WebsiteAudit\Http\Controllers\MetaTagAnalyzerController;
use CodeHunger\Frontend\FreeTools\WebsiteAudit\Http\Controllers\MobileFriendlyTestController;
use CodeHunger\Frontend\FreeTools\WebsiteAudit\Http\Controllers\PageSpeedTesterController;
use CodeHunger\Frontend\FreeTools\WebsiteAudit\Http\Controllers\SitemapValidatorController;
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
    Route::get('/scan-broken-links-free', [BrokenLinkCheckerController::class, 'index'])->name('freetool.broken-link-checker');
    Route::get('/test-page-speed-free-online', [PageSpeedTesterController::class, 'index'])->name('freetool.page-speed-tester');
    Route::get('/mobile-responsiveness-check-free', [MobileFriendlyTestController::class, 'index'])->name('freetool.mobile-friendly-test');
    Route::get('/analyze-meta-tags-free', [MetaTagAnalyzerController::class, 'index'])->name('freetool.meta-tag-analyzer-tool');
    Route::get('/sitemap-checker-free-tool', [SitemapValidatorController::class, 'index'])->name('freetool.sitemap-validator');
});

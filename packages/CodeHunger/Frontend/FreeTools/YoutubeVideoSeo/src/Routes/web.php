<?php

use CodeHunger\Frontend\FreeTools\YoutubeVideoSeo\Http\Controllers\YoutubeGetController;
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
    Route::get('/youtube-seo-optimizer', [YoutubeGetController::class, 'getYoutubeVideoSeoPage'])->name('get-youtube-video-seo');
    Route::get('/youtube-seo-download-details', [YoutubeGetController::class, 'youtubeSeoDownloadDetails'])->name('youtube-seo-download-details');
    Route::post('/youtube-audio-download-save', [YoutubeGetController::class, 'youtubeAudioDownloadSave'])->name('youtube-audio-download-save');
    Route::get('/youtube-download-thumbnail', [YoutubeGetController::class, 'youtubeDownloadThumbnail'])->name('youtube.download.thumbnail')->middleware('signed');
});

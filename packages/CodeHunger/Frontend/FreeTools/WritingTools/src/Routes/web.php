<?php

use Illuminate\Support\Facades\Route;
use CodeHunger\Frontend\FreeTools\WritingTools\Http\Controllers\WordCounterController;
use CodeHunger\Frontend\FreeTools\WritingTools\Http\Controllers\GrammarCheckerController;
use CodeHunger\Frontend\FreeTools\WritingTools\Http\Controllers\ParaphrasingToolController;
use CodeHunger\Frontend\FreeTools\WritingTools\Http\Controllers\PlagiarismCheckerController;
use CodeHunger\Frontend\FreeTools\WritingTools\Http\Controllers\ReadabilityCheckerController;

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
    Route::get('/check-grammar-free-tool', [GrammarCheckerController::class, 'index'])->name('freetool.grammar-checker');
    Route::get('/free-sentence-rephraser-tool', [ParaphrasingToolController::class, 'index'])->name('freetool.paraphrasing-tool');
    Route::get('/online-word-counter-free', [WordCounterController::class, 'index'])->name('freetool.word-counter');
    Route::get('/content-readability-check-free', [ReadabilityCheckerController::class, 'index'])->name('freetool.readability-checker');
    Route::get('/free-plagiarism-check-online', [PlagiarismCheckerController::class, 'index'])->name('freetool.plagiarism-checker');
});

<?php

use CodeHunger\Frontend\FreeTools\ColorTools\Http\Controllers\ColorPaletteGeneratorController;
use Illuminate\Support\Facades\Route;
use CodeHunger\Frontend\FreeTools\ColorTools\Http\Controllers\ColorPickerController;
use CodeHunger\Frontend\FreeTools\ColorTools\Http\Controllers\ContrastCheckerToolController;
use CodeHunger\Frontend\FreeTools\ColorTools\Http\Controllers\GradientGeneratorController;
use CodeHunger\Frontend\FreeTools\ColorTools\Http\Controllers\HextoRGBConverterController;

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
    Route::get('/pick-colors-online-free', [ColorPickerController::class, 'index'])->name('freetool.color-picker');
    Route::get('/free-gradient-css-maker', [GradientGeneratorController::class, 'index'])->name('freetool.gradient-generator');
    Route::get('/generate-color-palettes-free', [ColorPaletteGeneratorController::class, 'index'])->name('freetool.color-palette-generator');
    Route::get('/check-color-contrast-free', [ContrastCheckerToolController::class, 'index'])->name('freetool.contrast-checker');
    Route::get('/hex-to-rgb-free-convertor', [HextoRGBConverterController::class, 'index'])->name('freetool.hex-to-rgb-converter');
});

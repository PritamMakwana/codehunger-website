<?php

use CodeHunger\Frontend\FreeTools\RobotsTxt\Http\Controllers\RobotsTxtGenerator;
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

Route::get('/free/robots-generator', [RobotsTxtGenerator::class, 'robotsGeneratorPage'])->name('robots-generator');

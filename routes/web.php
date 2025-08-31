<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\HireUsController;
use App\Http\Controllers\SiteMapController;
use App\Http\Controllers\FrontServiceController;
use App\Http\Controllers\WebsiteServices\CustomEcommerceController;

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

// ======Admin=====================================


Route::prefix('admin')->middleware(['isAdminLogin'])->group(function () {




    //Product


    //logout

});

// ======End Admin ================================

//load the index page from emulate Apache
Route::get('/', [FrontController::class, 'index']);

//load the pricing page
Route::get('/pricing', [FrontController::class, 'getPricingPage'])->name('pricing');
Route::post('/submit-plan-contact', [FrontController::class, 'setPlanContact'])->name('plan.contact');


//load the service page
Route::get('/services', [FrontController::class, 'getServicePage'])->name('services');

//services sub pages
Route::get('/services/website-development', [FrontServiceController::class, 'websiteDevelopment'])->name('services.website-development');

// website services
Route::get('/services/custom-e-commerce-website-development', [CustomEcommerceController::class, 'customEcommerceWebsiteDevelopment'])->name('services.website-services.custom-e-commerce-website-development');

Route::get('/services/android-app-development', [FrontServiceController::class, 'androidAppDevelopment'])->name('services.android-app-development');
Route::get('/services/computer-application-development', [FrontServiceController::class, 'computerApplicationDevelopment'])->name('services.computer-application-development');
Route::get('/services/digital-marketing', [FrontServiceController::class, 'digitalMarketing'])->name('services.digital-marketing');

//hire us sub pages
Route::get('/hire/laravel-developer', [HireUsController::class, 'laravelDeveloper'])->name('hire.laravel.developer');
Route::get('/hire/android-developer', [HireUsController::class, 'androidDeveloper'])->name('hire.android.developer');
Route::get('/hire/flutter-developer', [HireUsController::class, 'flutterDeveloper'])->name('hire.flutter.developer');
Route::get('/hire/vue-js-developer', [HireUsController::class, 'vuejsDeveloper'])->name('hire.vuejs.developer');
Route::get('/hire/react-native-developer', [HireUsController::class, 'reactnativeDeveloper'])->name('hire.reactnative.developer');
Route::get('/hire/digital-marketer', [HireUsController::class, 'digitalmarketerDeveloper'])->name('hire.digital.marketer');
Route::get('/hire/fullstack-developer', [HireUsController::class, 'hireFullstackDeveloper'])->name('hire.fullstack.developer');
Route::get('/hire/php-developer', [HireUsController::class, 'hirePhpDeveloper'])->name('hire.php.developer');

//load the about page
Route::get('/about-us', [FrontController::class, 'getAboutUsPage'])->name('about-us');

//load the blogs page
Route::get('/blogs', [FrontController::class, 'getBlogPage'])->name('blogs');

//load the our-works page
Route::get('/our-works', [FrontController::class, 'getOurWorksPage'])->name('our-works');

//load the contact-us page
Route::get('/contact-us', [FrontController::class, 'getContactUsPage'])->name('contact-us');

//load the careers page
Route::get('/careers', [FrontController::class, 'getCareersPage'])->name('careers');

//load the our product page
Route::get('/our-products', [FrontController::class, 'getOurProductsPage'])->name('our-products');
Route::get('/product-details/{slug}', [FrontController::class, 'getProductDetailsPage'])->name('product-details');
Route::post('/submit-product-contact', [FrontController::class, 'setProductContact'])->name('product.contact');


//load the free tool
Route::get('/free-tools', [FrontController::class, 'getFreeToolPage'])->name('free-tools');

// ================Tools===========

// ================End Tools===========

Route::post('/save-contact-info', [FrontController::class, 'saveContactInfo'])->name('save-contact-info');
Route::post('leads-submission', [FrontController::class, 'leadsSubmission'])->name('leads.submission');
Route::post('get-free-quote', [FrontController::class, 'getFreeQuote'])->name('get.free.quote');

Route::get('/privacy-policy', [FrontController::class, 'privacyPolicy'])->name('privacy-policy');



// sitemap.xml
Route::get('/sitemap.xml', [SiteMapController::class, 'index'])->name('sitemap.xml');
Route::get('/pages/sitemap.xml', [SiteMapController::class, 'pages']);
Route::get('/products/sitemap.xml', [SiteMapController::class, 'products']);
Route::get('/free-tools/sitemap.xml', [SiteMapController::class, 'freeTools']);
Route::get('/blogs/sitemap.xml', [SiteMapController::class, 'blogs']);

Route::get('/ads.txt', [SiteMapController::class, 'ads']);

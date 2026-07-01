<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Website\AboutUsController;
use App\Http\Controllers\Website\BlogController;
use App\Http\Controllers\Website\CaseStudyController;
use App\Http\Controllers\Website\DocumentationController;
use App\Http\Controllers\Website\HireUsController;
use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\ProductController;
use App\Http\Controllers\Website\SupportController;
use App\Http\Controllers\Website\WebinarController;
use App\Http\Controllers\Website\PolicyController;
use Illuminate\Support\Facades\Route;

// home
Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('home');
});

// documentation
Route::controller(DocumentationController::class)->group(function () {
    Route::get('documentations', 'index')->name('documentations');
    Route::get('documentations/{product}/{article?}', 'show')->name('documentations.show');
});

// hire us
Route::controller(HireUsController::class)->group(function () {
    Route::get('hire-us', 'index')->name('hire.us');
    Route::get('fetch/package-services', 'fetch_services')->name('fetch.package.services');

    Route::middleware(['auth'])->group(function () {
        Route::post('hire-us/request/service', 'store')->name('request.service.store');
    });
});

// support
Route::controller(SupportController::class)->group(function () {
    Route::get('support', 'index')->name('support');
    Route::post('support/send-mail', 'send_mail')->name('support.send.mail');
});

// about
Route::controller(AboutUsController::class)->group(function () {
    Route::get('about-us', 'index')->name('about.us');
});

// case studies
Route::controller(CaseStudyController::class)->group(function () {
    Route::get('case-study', 'index')->name('case.study');
    Route::get('case-study/{slug}', 'show')->name('case.study.show');
});

// webinar
Route::controller(WebinarController::class)->group(function () {
    Route::get('webinars', 'index')->name('webinars');
    Route::get('webinars/play/{slug}', 'play')->name('webinars.play');
});

// blog
Route::controller(BlogController::class)->group(function () {
    Route::get('blogs', 'index')->name('blogs');
    Route::get('blogs/{slug}', 'show')->name('blogs.show');
});

// product
Route::controller(ProductController::class)->group(function () {
    Route::get('products', 'index')->name('products');
});

// policy
Route::controller(PolicyController::class)->group(function () {
    Route::get('privacy-policy', 'privacy_policy')->name('privacy.policy');
    Route::get('refund-policy', 'refund_policy')->name('refund.policy');
    Route::get('support-policy', 'support_policy')->name('support.policy');
    Route::get('terms-of-use', 'terms_of_use')->name('terms.of.use');
});

// upload data
Route::get('upload-data', [ProfileController::class, 'index']);

require __DIR__ . '/auth.php';

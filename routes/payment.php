<?php

use App\Http\Controllers\Website\CheckoutController;
use App\Http\Controllers\Website\PaymentController;
use Illuminate\Support\Facades\Route;

Route::controller(PaymentController::class)->group(function () {
    Route::post('purchase-package', 'purchase_package')->name('purchase.package');
    Route::post('purchase-service', 'purchase_service')->name('purchase.service');
    Route::post('milestone-payment', 'milestone_payment')->name('milestone.payment');
});

Route::controller(CheckoutController::class)->group(function () {
    Route::get('checkout', 'index')->name('checkout');
    Route::get('load/gateway', 'load_gateway')->name('load.gateway');
    // Route::post('checkout', 'checkout')->name('checkout')->middleware('throttle:6,1');
    Route::post('checkout', 'checkout')->name('checkout');
    Route::get('checkout-complete/{identifier?}', 'checkout_complete')->name('checkout.complete');
});

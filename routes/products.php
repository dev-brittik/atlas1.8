<?php

// products (keep this section at the most bottom place)

use App\Http\Controllers\Website\PageController;
use Illuminate\Support\Facades\Route;

Route::get('{segments}', [PageController::class, 'show'])
    ->where('segments', '.*')
    ->name('products.show');
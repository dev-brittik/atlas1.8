<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected $namespace = 'App\\Http\\Controllers';

    public function boot()
    {
        $this->routes(function () {
            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/backend.php'));

            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/payment.php'));

            // keep this route at the most bottom
            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/products.php'));
        });
    }
}
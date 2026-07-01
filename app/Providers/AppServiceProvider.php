<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();

        View::addNamespace('app', resource_path('views/layouts/app'));
        View::addNamespace('backend', resource_path('views/backend/'));
        View::addNamespace('website', resource_path('views/website/'));
        View::addNamespace('layouts', resource_path('views/layouts/'));
    }

}

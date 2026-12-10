<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Gate::define('access_admin', function ($user) {
            return true;
        });





        Gate::define('access_admin', function ($user) {
            return true;
        });

        // Product::observe();

        
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Product::obsreve();
    }
}

<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\FonteService;
use Illuminate\Pagination\Paginator;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(FonteService::class, function ($app) {
            return new FonteService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}

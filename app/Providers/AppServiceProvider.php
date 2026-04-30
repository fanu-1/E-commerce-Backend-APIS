<?php

namespace App\Providers;

use App\Repositries\CartRepositry;
use App\Repositries\CategoryRepositry;
use App\Repositries\Interfaces\CartRepositryInterface;
use App\Repositries\Interfaces\CategoryRepositryInterface;
use App\Repositries\Interfaces\OrderRepositryInterface;
use App\Repositries\Interfaces\ProductRepositryInterface;
use App\Repositries\OrderRepositry;
use App\Repositries\ProductRepositry;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Repositries\Interfaces\AuthRepositryInterface::class,
            \App\Repositries\AuthRepositry::class
        );
        $this->app->bind(
            ProductRepositryInterface::class,
            ProductRepositry::class
        );
        $this->app->bind(
            CategoryRepositryInterface::class,
            CategoryRepositry::class
        );
        $this->app->bind(
            CartRepositryInterface::class,
            CartRepositry::class
        );
        $this->app->bind(
            OrderRepositryInterface::class,
            OrderRepositry::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

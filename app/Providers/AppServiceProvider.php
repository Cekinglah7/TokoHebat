<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\ShopInterface;
use App\Repositories\ShopRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ShopInterface::class, ShopRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

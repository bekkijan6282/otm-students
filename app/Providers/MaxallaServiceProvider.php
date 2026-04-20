<?php

namespace App\Providers;

use App\Services\Interfaces\MaxallaInterface;
use App\Services\MaxallaService;
use Illuminate\Support\ServiceProvider;

class MaxallaServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            MaxallaInterface::class,
            MaxallaService::class,
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}

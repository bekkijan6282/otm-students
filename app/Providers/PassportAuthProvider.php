<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class PassportAuthProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(
            \App\Services\Interfaces\PassportAuthInterface::class,
            \App\Services\PassportAuth::class,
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

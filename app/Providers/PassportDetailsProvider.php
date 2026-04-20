<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class PassportDetailsProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Services\Interfaces\PassportDetailsInterface::class,
            \App\Services\PassportDetails::class,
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

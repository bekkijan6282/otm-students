<?php

namespace App\Providers;

use App\Services\IntegrationRequestService;
use App\Services\Interfaces\IntegrationRequestInterface;
use Illuminate\Support\ServiceProvider;

class IntegrationRequestProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            IntegrationRequestInterface::class,
            IntegrationRequestService::class,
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

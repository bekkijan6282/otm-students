<?php

namespace App\Providers;

use App\Services\Interfaces\UniversityInterface;
use App\Services\UniversityService;
use Illuminate\Support\ServiceProvider;

class UniversityServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            UniversityInterface::class,
            UniversityService::class,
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

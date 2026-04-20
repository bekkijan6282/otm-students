<?php

namespace App\Providers;

use App\Services\Interfaces\TumanInterface;
use App\Services\TumanService;
use Illuminate\Support\ServiceProvider;

class TumanServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            TumanInterface::class,
            TumanService::class,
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

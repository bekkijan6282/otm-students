<?php

namespace App\Providers;

use App\Services\Interfaces\StudentLabourInterface;
use App\Services\StudentLabourService;
use Illuminate\Support\ServiceProvider;

class StudentLabourProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            StudentLabourInterface::class,
            StudentLabourService::class,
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

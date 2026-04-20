<?php

namespace App\Providers;

use App\Services\Interfaces\StudentDiplomaInterface;
use App\Services\StudentDiplomaService;
use Illuminate\Support\ServiceProvider;

class StudentDiplomaProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            StudentDiplomaInterface::class,
            StudentDiplomaService::class,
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

<?php

namespace App\Providers;

use App\Services\Interfaces\StudentSoliqInterface;
use App\Services\StudentSoliqService;
use Illuminate\Support\ServiceProvider;

class StudentSoliqProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            StudentSoliqInterface::class,
            StudentSoliqService::class,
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

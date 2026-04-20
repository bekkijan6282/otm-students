<?php

namespace App\Providers;

use App\Services\Interfaces\RoleInterface;
use App\Services\RoleService;
use Illuminate\Support\ServiceProvider;

class ViloyatServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            RoleInterface::class,
            RoleService::class,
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

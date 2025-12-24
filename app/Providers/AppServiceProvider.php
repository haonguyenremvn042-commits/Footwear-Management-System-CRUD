<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     *
     * Use for app-wide configurations,
     * do NOT place service/repository bindings here.
     */
    public function register(): void
    {
        // No bindings here
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // No boot logic required for now
    }
}

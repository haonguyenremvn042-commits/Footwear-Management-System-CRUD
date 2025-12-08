<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\BrandRepositoryInterface;
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use App\Repositories\Eloquent\BrandRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Eloquent\CustomerRepository;
use App\Services\Auth\AuthServiceInterface;
use App\Services\Auth\AuthService;
use App\Services\Brand\BrandServiceInterface;
use App\Services\Brand\BrandService;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register application bindings.
     *
     * This method is responsible for binding interfaces to their
     * concrete implementations inside the Laravel service container.
     * These bindings allow dependency injection to automatically
     * resolve the required classes throughout the application.
     */
    public function register(): void
    {
        /**
         * Repository Bindings
         * Map repository interfaces to their Eloquent implementations.
         */
        $this->app->bind(
            BrandRepositoryInterface::class,
            BrandRepository::class
        );

        $this->app->bind(
            CustomerRepositoryInterface::class,
            CustomerRepository::class
        );

        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );

        /**
         * Service Bindings
         * Map service interfaces to concrete service classes.
         */
        $this->app->bind(
            AuthServiceInterface::class,
            AuthService::class
        );

        $this->app->bind(
            BrandServiceInterface::class,
            BrandService::class
        );
    }

    /**
     * Bootstrap services.
     *
     * This method is executed after all services have been registered.
     * Use this area for actions such as event listeners, observers,
     * or additional bootstrapping required by your application.
     */
    public function boot(): void
    {
        // No boot logic required for now.
    }
}

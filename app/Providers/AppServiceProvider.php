<?php

namespace App\Providers;

use App\Models\Size;
use Illuminate\Support\ServiceProvider;

// User
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Eloquent\UserRepository;
use App\Services\User\UserServiceInterface;
use App\Services\User\UserService;

// Product
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\Eloquent\ProductRepository;
use App\Services\Product\ProductServiceInterface;
use App\Services\Product\ProductService;
// ProductImage
use App\Repositories\Interfaces\ProductImageRepositoryInterface;
use App\Repositories\Eloquent\ProductImageRepository;
// Size
use App\Repositories\Interfaces\SizeRepositoryInterface;
use App\Repositories\Eloquent\SizeRepository;

// Product Category
use App\Repositories\Interfaces\ProductCategoryRepositoryInterface;
use App\Repositories\Eloquent\ProductCategoryRepository;
use App\Services\ProductCategories\ProductCategoryServiceInterface;
use App\Services\ProductCategories\ProductCategoryService;

// Brand
use App\Repositories\Interfaces\BrandRepositoryInterface;
use App\Repositories\Eloquent\BrandRepository;
use App\Services\Brand\BrandServiceInterface;
use App\Services\Brand\BrandService;

// Customer
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use App\Repositories\Eloquent\CustomerRepository;
use App\Services\Customer\CustomerServiceInterface;
use App\Services\Customer\CustomerService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services and bind interfaces to implementations.
     *
     * This method is used to bind Repository interfaces to their Eloquent implementations,
     * and Service interfaces to their concrete Service classes.
     *
     * The IoC container uses these bindings for dependency injection across the application.
     */
    public function register(): void
    {
        /**
         * USER bindings
         * Bind User Repository and Service interfaces to concrete classes.
         */
        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );

        $this->app->bind(
            UserServiceInterface::class,
            UserService::class
        );

        /**
         * PRODUCT bindings
         * Bind Product Repository and Service layers.
         */
        $this->app->bind(
            ProductRepositoryInterface::class,
            ProductRepository::class
        );

        $this->app->bind(
            ProductServiceInterface::class,
            ProductService::class
        );

        $this->app->bind(
            ProductImageRepositoryInterface::class,
            ProductImageRepository::class
        );

        /**
         * PRODUCT CATEGORY bindings
         * Bind Product Category Repository and Service layers.
         */
        $this->app->bind(
            ProductCategoryRepositoryInterface::class,
            ProductCategoryRepository::class
        );

        $this->app->bind(
            ProductCategoryServiceInterface::class,
            ProductCategoryService::class
        );

        /**
         * BRAND bindings
         * Bind Brand Repository and Service layers.
         */
        $this->app->bind(
            BrandRepositoryInterface::class,
            BrandRepository::class
        );

        $this->app->bind(
            BrandServiceInterface::class,
            BrandService::class
        );

        /**
         * CUSTOMER bindings
         * Bind Customer Repository and Service layers.
         */
        $this->app->bind(
            CustomerRepositoryInterface::class,
            CustomerRepository::class
        );

        $this->app->bind(
            CustomerServiceInterface::class,
            CustomerService::class
        );

        $this->app->bind(
            SizeRepositoryInterface::class,
            SizeRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     *
     * This method runs after all services have been registered.
     * Use this if you need to load custom configuration, macros, observers, etc.
     */
    public function boot(): void
    {
        // No boot logic required at the moment
    }
}

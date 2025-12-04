<?php

namespace App\Providers;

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

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        /**
         * USER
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
         * PRODUCT
         */
        $this->app->bind(
            ProductRepositoryInterface::class,
            ProductRepository::class
        );

        $this->app->bind(
            ProductServiceInterface::class,
            ProductService::class
        );

        /**
         * PRODUCT CATEGORY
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
         * BRAND
         */
        $this->app->bind(
            BrandRepositoryInterface::class,
            BrandRepository::class
        );

        $this->app->bind(
            BrandServiceInterface::class,
            BrandService::class
        );

        $this->app->bind(
        \App\Repositories\Interfaces\CustomerRepositoryInterface::class,
        \App\Repositories\Eloquent\CustomerRepository::class
        );

        $this->app->bind(
        \App\Services\Customer\CustomerServiceInterface::class,
        \App\Services\Customer\CustomerService::class
        );

    }

    public function boot(): void
    {
        //
    }
}

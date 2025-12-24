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

// Product Image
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

// Order
use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Repositories\Eloquent\OrderRepository;
use App\Services\Order\OrderServiceInterface;
use App\Services\Order\OrderService;

// Auth
use App\Services\Auth\AuthServiceInterface;
use App\Services\Auth\AuthService;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register all Repository and Service
     * bindings in the IoC container.
     */
    public function register(): void
    {
        // User
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(UserServiceInterface::class, UserService::class);

        // Product
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(ProductServiceInterface::class, ProductService::class);
        $this->app->bind(ProductImageRepositoryInterface::class, ProductImageRepository::class);

        // Size
        $this->app->bind(SizeRepositoryInterface::class, SizeRepository::class);

        // Product Category
        $this->app->bind(ProductCategoryRepositoryInterface::class, ProductCategoryRepository::class);
        $this->app->bind(ProductCategoryServiceInterface::class, ProductCategoryService::class);

        // Brand
        $this->app->bind(BrandRepositoryInterface::class, BrandRepository::class);
        $this->app->bind(BrandServiceInterface::class, BrandService::class);

        // Customer
        $this->app->bind(CustomerRepositoryInterface::class, CustomerRepository::class);
        $this->app->bind(CustomerServiceInterface::class, CustomerService::class);

        // Order
        $this->app->bind(OrderRepositoryInterface::class, OrderRepository::class);
        $this->app->bind(OrderServiceInterface::class, OrderService::class);

        // Auth
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // No boot logic required for now
    }
}

<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\QueueMailController;

// ==========================
// REDIRECT ROOT
// ==========================
Route::get('/', fn() => redirect()->route('login'));


// ==========================
// AUTH ROUTES
// ==========================
// GUEST (CHƯA LOGIN)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// LOGOUT (CẦN LOGIN)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
// ==========================
// ADMIN + STAFF SHARED ROUTES
// ==========================

Route::middleware(['auth', 'role:admin,staff'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // Customers (admin + staff)
    Route::resource('customers', CustomersController::class)->names('customers');

    // Products (admin + staff)
    Route::resource('products', ProductsController::class)->names('products');

    // Product categories (admin + staff) - list/create/edit with search + pagination
    Route::resource('categories', ProductCategoryController::class)->names('categories');
    
    // Brands (admin + staff)
    Route::resource('brands', BrandController::class)->names('brands');
    
    // Queue demo: dispatch a queued email
    Route::post('/queue-demo/mail', QueueMailController::class)->name('queue-demo.mail');
    
    // Orders (admin + staff)
    Route::resource('orders', OrderController::class)->names('orders');


    // ==========================
    // ADMIN-ONLY ROUTES
    // Nested middleware ensures only admin can access
    // ==========================
    Route::middleware(['role:admin'])->group(function () {

        // Users CRUD – only admin
        Route::resource('users', UsersController::class)
            ->names('users');

    });

    // Route::resource('orders', OrderController::class)->names('admin.orders.index');
    // Route::get('orders/{orderId}', OrderController::class)->where('orderId', '[0-9]+')->names('admin.orders.index');

    // Route::get('orders/{orderId}/history', [OrderController::class, 'generateHistory'])->name('orders.history');

});

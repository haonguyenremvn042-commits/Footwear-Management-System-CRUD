<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Admin routes
Route::middleware(['admin'])->group(function() {
    Route::get('/admin/dashboard', function(){
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin', [AdminController::class, 'index']);
    Route::get('/admin/customers',[CustomersController::class, 'index']);
    Route::resource('/admin/products', ProductsController::class)->names('products');
    Route::resource('/admin/users', UsersController::class)->names('users');
});

// Staff routes
Route::middleware(['staff'])->group(function() {
    Route::get('/staff/dashboard', function(){
        return view('staff.dashboard');
    })->name('staff.dashboard');
});


Route::get('/admin', [AdminController::class, 'index']);

Route::get('/admin/customers',[CustomersController::class, 'index']);

Route::get('/admin/products', [ProductsController::class, 'index'])->name('products.index');
Route::get('/admin/products/create',[ProductsController::class, 'create'])->name('products.create');
Route::post('/admin/products',[ProductsController::class, 'store'])->name('products.store');
Route::get('/admin/products/{id}/edit',[ProductsController::class, 'edit'])->name('products.edit');
Route::put('/admin/products/{id}',[ProductsController::class, 'update'])->name('products.update');
Route::delete('/admin/products/{id}',[ProductsController::class, 'destroy'])->name('products.destroy');

Route::get('/admin/users', [UsersController::class, 'index'])->name('users.index');
Route::get('/admin/users/create', [UsersController::class, 'create'])->name('users.create');
Route::post('/admin/users', [UsersController::class, 'store'])->name('users.store');
Route::get('/admin/users/{user}/edit', [UsersController::class, 'edit'])->name('users.edit');
Route::put('/admin/users/{user}', [UsersController::class, 'update'])->name('users.update');
Route::delete('/admin/users/{user}', [UsersController::class, 'destroy'])->name('users.destroy');
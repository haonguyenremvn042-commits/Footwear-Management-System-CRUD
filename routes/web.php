<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\UsersController;

Route::get('/', function () {
    return redirect('/admin');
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
Route::get('/admin/users/{id}/edit', [UsersController::class, 'edit'])->name('users.edit');
Route::put('/admin/users/{id}', [UsersController::class, 'update'])->name('users.update');
Route::delete('/admin/users/{id}', [UsersController::class, 'destroy'])->name('users.destroy');
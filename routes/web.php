<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — ported from CI4 app/Config/Routes.php
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index']);

// Products
Route::get('/products', [ProductController::class, 'index']);
Route::match(['get', 'post'], '/products/create', [ProductController::class, 'create']);
Route::match(['get', 'post'], '/products/edit/{id}', [ProductController::class, 'edit'])
    ->whereNumber('id');
Route::get('/products/delete/{id}', [ProductController::class, 'delete'])
    ->whereNumber('id');

// Customers
Route::get('/customers', [CustomerController::class, 'index']);
Route::match(['get', 'post'], '/customers/create', [CustomerController::class, 'create']);
Route::match(['get', 'post'], '/customers/edit/{id}', [CustomerController::class, 'edit'])
    ->whereNumber('id');
Route::get('/customers/delete/{id}', [CustomerController::class, 'delete'])
    ->whereNumber('id');

// Users
Route::get('/users', [UserController::class, 'index']);
Route::match(['get', 'post'], '/users/create', [UserController::class, 'create']);
Route::match(['get', 'post'], '/users/edit/{id}', [UserController::class, 'edit'])
    ->whereNumber('id');
Route::get('/users/delete/{id}', [UserController::class, 'delete'])
    ->whereNumber('id');

// Phase 6 - Sales Module
Route::get('/sales', [SaleController::class, 'index']);
Route::match(['get', 'post'], '/sales/create', [SaleController::class, 'create']);

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('welcome');
});


//Task-1

// Product List (View Response)
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

// Product Details (JSON Response)
Route::get('/products/{id}', [ProductController::class, 'show'])
    ->name('products.show');

// Redirect Response
Route::get('/product-home', [ProductController::class, 'redirectToProducts']);

//task-2 dashboard

Route::get('/dashboard', [DashboardController::class, 'index']);

//task-4
Route::get('/products/create', [ProductController::class, 'create'])
    ->name('products.create');

Route::post('/products/store', [ProductController::class, 'store'])
    ->name('products.store');

Route::get('/products/confirmation', [ProductController::class, 'confirmation'])
    ->name('products.confirmation');

Route::get('/products/query', [ProductController::class, 'queryBuilder'])
    ->name('products.query');



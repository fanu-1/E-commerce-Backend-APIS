<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::middleware('auth:sanctum')->prefix('v1')->group(function () {

    // Catgegory Routes
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{id}', [\App\Http\Controllers\Admin\CategoryController::class, 'show']);
    Route::post('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'store']);
    Route::post('/categories/{id}', [\App\Http\Controllers\Admin\CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [\App\Http\Controllers\Admin\CategoryController::class, 'destroy']);

    // Product Routes
    Route::get('/products', [\App\Http\Controllers\Admin\ProductController::class, 'index']);
    Route::get('/products/{id}', [\App\Http\Controllers\Admin\ProductController::class, 'show']);
    Route::post('/products', [\App\Http\Controllers\Admin\ProductController::class, 'store']);
    Route::post('/products/{id}', [\App\Http\Controllers\Admin\ProductController::class, 'update']);
    Route::delete('/products/{id}', [\App\Http\Controllers\Admin\ProductController::class, 'destroy']);



    // Cart Routes
    Route::get('/cart/{userId}', [\App\Http\Controllers\Admin\CartController::class, 'show']);
    Route::post('/cart/items/{userId}', [\App\Http\Controllers\Admin\CartController::class, 'addItem']);
    Route::delete('/cart/clear/{userId}', [\App\Http\Controllers\Admin\CartController::class, 'clear']);

    // Order Routes
    Route::post('/order/{userId}', [OrderController::class, 'placeOrder']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

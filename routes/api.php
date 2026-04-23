<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\OrderApiController;

// ===== ROUTES PUBLIQUES =====
Route::post('/login',    [AuthApiController::class, 'login']);
Route::post('/register', [AuthApiController::class, 'register']);

Route::get('/products',          [ProductApiController::class, 'index']);
Route::get('/products/{id}',     [ProductApiController::class, 'show']);
Route::get('/categories',        [ProductApiController::class, 'categories']);

// ===== ROUTES PROTÉGÉES (token requis) =====
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me',      [AuthApiController::class, 'me']);

    Route::get('/orders',        [OrderApiController::class, 'index']);
    Route::post('/orders',       [OrderApiController::class, 'store']);
    Route::get('/orders/{id}',   [OrderApiController::class, 'show']);

    Route::get('/wishlist',          [ProductApiController::class, 'wishlist']);
    Route::post('/wishlist/toggle',  [ProductApiController::class, 'wishlistToggle']);
});
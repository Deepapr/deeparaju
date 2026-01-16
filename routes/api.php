<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Product;

// API Routes
Route::get('/products/{product}', function (Product $product) {
    return response()->json($product);
});

// Cart API Routes (authenticated users only)
Route::middleware('auth')->group(function () {
    Route::post('/cart/add', [ProductController::class, 'addToCartDB']);
    Route::post('/cart/remove', [ProductController::class, 'removeFromCartDB']);
    Route::post('/cart/update', [ProductController::class, 'updateCartDB']);
    Route::get('/cart', [ProductController::class, 'getCartDB']);
    
    // Wishlist API Routes
    Route::post('/wishlist/add', [ProductController::class, 'addToWishlistDB']);
    Route::post('/wishlist/remove', [ProductController::class, 'removeFromWishlistDB']);
    Route::get('/wishlist', [ProductController::class, 'getWishlistDB']);
});

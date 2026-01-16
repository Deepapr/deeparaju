<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

// Product Routes
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/cart', [ProductController::class, 'cart'])->name('products.cart');
Route::get('/checkout', [ProductController::class, 'checkout'])->name('products.checkout');
Route::post('/checkout', [ProductController::class, 'processCheckout'])->name('products.processCheckout');
Route::get('/wishlist', [ProductController::class, 'wishlist'])->name('products.wishlist');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/signup', [AuthController::class, 'showSignup'])->name('auth.signup');
Route::post('/signup', [AuthController::class, 'signup']);

Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

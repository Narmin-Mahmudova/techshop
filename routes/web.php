<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Shop\ShopController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\FavoriteController;

// Ana Səhifə / Kataloq Marşrutu
Route::get('/', [ShopController::class, 'index'])->name('shop.index');

// Səbət (Cart) Marşrutları
Route::get('/cart', [ShopController::class, 'cart'])->name('cart.index');
Route::post('/cart/add/{id}', [ShopController::class, 'addToCart'])->name('cart.add');
Route::delete('/cart/remove/{id}', [ShopController::class, 'removeFromCart'])->name('cart.remove'); // DELETE olaraq dəyişdirildi
Route::post('/cart/update', [ShopController::class, 'updateCart'])->name('cart.update');

// Kupon Marşrutları (Bura Əlavə Edildi)
Route::post('/coupon/apply', [ShopController::class, 'applyCoupon'])->name('coupon.apply');
Route::post('/coupon/remove', [ShopController::class, 'removeCoupon'])->name('coupon.remove');

// Sifariş (Checkout & Orders) Marşrutları
Route::post('/checkout', [ShopController::class, 'checkout'])->name('checkout')->middleware('auth');
Route::get('/orders', [ShopController::class, 'orders'])->name('orders.index')->middleware('auth');

// Sevimlilər (Favorites) Marşrutları
Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index')->middleware('auth');
Route::post('/favorites/toggle/{product}', [FavoriteController::class, 'toggle'])->name('favorites.toggle')->middleware('auth');

// Autentifikasiya (Auth) Marşrutları
Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
Route::get('/login', [LoginController::class, 'showForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Paneli Marşrutları
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/order/{id}/status', [AdminController::class, 'updateStatus'])->name('order.status');
    Route::get('/products', [AdminController::class, 'products'])->name('products.index');
    Route::post('/products/store', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('products.delete');
});
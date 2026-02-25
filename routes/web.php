<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderAdminController; // ✅ Import tambahan

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| USER (LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // SHOP
    Route::get('/shop', [ProductController::class, 'index'])->name('shop.index');

    // CART
    Route::post('/cart/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/orders/{id}/cancel', [CartController::class, 'cancelOrder'])->name('orders.cancel');
    Route::delete('/orders/{id}', [CartController::class, 'destroyOrder'])->name('orders.destroy');
    // CHECKOUT & ORDERS
    Route::post('/checkout', [OrderController::class,'checkout'])->name('checkout');
    Route::get('/orders', [OrderController::class,'index'])->name('orders.index');

    // ADMIN DASHBOARD & ORDER DETAIL (hanya untuk admin)
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [OrderAdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/order/{id}', [OrderAdminController::class, 'show'])->name('admin.order.show');
    });
});

/*
|--------------------------------------------------------------------------
| ADMIN (khusus admin saja)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin');
});

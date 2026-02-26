<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Merchant\AuthController as MerchantAuth;
use App\Http\Controllers\Merchant\DashboardController as MerchantDashboard;
use App\Http\Controllers\Merchant\MenuController;
use App\Http\Controllers\Merchant\OrderController as MerchantOrder;
use App\Http\Controllers\Customer\AuthController as CustomerAuth;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboard;
use App\Http\Controllers\Customer\SearchController;
use App\Http\Controllers\Customer\OrderController as CustomerOrder;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::prefix('merchant')->name('merchant.')->group(function () {

    Route::get('login', [MerchantAuth::class, 'showLogin'])->name('login');
    Route::post('login', [MerchantAuth::class, 'login'])->name('login.post');
    Route::get('register', [MerchantAuth::class, 'showRegister'])->name('register');
    Route::post('register', [MerchantAuth::class, 'register'])->name('register.post');
    Route::post('logout', [MerchantAuth::class, 'logout'])->name('logout');

    Route::middleware('auth.merchant')->group(function () {
        Route::get('dashboard', [MerchantDashboard::class, 'index'])->name('dashboard');
        Route::get('profile', [MerchantDashboard::class, 'profile'])->name('profile');
        Route::post('profile', [MerchantDashboard::class, 'updateProfile'])->name('profile.update');

        Route::resource('menus', MenuController::class);

        Route::get('orders', [MerchantOrder::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [MerchantOrder::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/status', [MerchantOrder::class, 'updateStatus'])->name('orders.status');
    });
});

Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('login', [CustomerAuth::class, 'showLogin'])->name('login');
    Route::post('login', [CustomerAuth::class, 'login'])->name('login.post');
    Route::get('register', [CustomerAuth::class, 'showRegister'])->name('register');
    Route::post('register', [CustomerAuth::class, 'register'])->name('register.post');
    Route::post('logout', [CustomerAuth::class, 'logout'])->name('logout');

    Route::middleware('auth.customer')->group(function () {
        Route::get('dashboard', [CustomerDashboard::class, 'index'])->name('dashboard');
        Route::get('profile', [CustomerDashboard::class, 'profile'])->name('profile');
        Route::post('profile', [CustomerDashboard::class, 'updateProfile'])->name('profile.update');

        Route::get('search', [SearchController::class, 'index'])->name('search');
        Route::get('merchant/{merchant}', [SearchController::class, 'show'])->name('merchant.show');

        Route::get('order/create/{menu}', [CustomerOrder::class, 'create'])->name('order.create');
        Route::post('order', [CustomerOrder::class, 'store'])->name('order.store');
        Route::get('orders', [CustomerOrder::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [CustomerOrder::class, 'show'])->name('orders.show');
    });
});

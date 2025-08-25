<?php

// routes/web.php
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Auth\CustomerRegisterController;
use App\Http\Controllers\Auth\RestaurantAuthController;
use App\Http\Controllers\Auth\RestaurantRegisterController;
use App\Http\Controllers\Auth\RiderAuthController;
use App\Http\Controllers\Auth\RiderRegisterController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\RiderController;
use Illuminate\Support\Facades\Route;

// Customer Routes
Route::prefix('customer')->group(function () {
    // Authentication Routes
    Route::get('/login', [CustomerAuthController::class, 'showLoginForm'])->name('customer.login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('customer.login.submit');
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');

    // Registration Routes
    Route::get('/register', [CustomerRegisterController::class, 'showRegistrationForm'])->name('customer.register');
    Route::post('/register', [CustomerRegisterController::class, 'register'])->name('customer.register.submit');

    // Protected Routes
    Route::middleware(['auth.customer'])->group(function () {
        Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
    });
});

// Restaurant Routes
Route::prefix('restaurant')->group(function () {
    // Authentication Routes
    Route::get('/login', [RestaurantAuthController::class, 'showLoginForm'])->name('restaurant.login');
    Route::post('/login', [RestaurantAuthController::class, 'login'])->name('restaurant.login.submit');
    Route::post('/logout', [RestaurantAuthController::class, 'logout'])->name('restaurant.logout');

    // Registration Routes
    Route::get('/register', [RestaurantRegisterController::class, 'showRegistrationForm'])->name('restaurant.register');
    Route::post('/register', [RestaurantRegisterController::class, 'register'])->name('restaurant.register.submit');

    // Protected Routes
    Route::middleware(['auth.restaurant'])->group(function () {
        Route::get('/dashboard', [RestaurantController::class, 'dashboard'])->name('restaurant.dashboard');
    });
});

// Rider Routes
Route::prefix('rider')->group(function () {
    // Authentication Routes
    Route::get('/login', [RiderAuthController::class, 'showLoginForm'])->name('rider.login');
    Route::post('/login', [RiderAuthController::class, 'login'])->name('rider.login.submit');
    Route::post('/logout', [RiderAuthController::class, 'logout'])->name('rider.logout');

    // Registration Routes
    Route::get('/register', [RiderRegisterController::class, 'showRegistrationForm'])->name('rider.register');
    Route::post('/register', [RiderRegisterController::class, 'register'])->name('rider.register.submit');

    // Protected Routes
    Route::middleware(['auth.rider'])->group(function () {
        Route::get('/dashboard', [RiderController::class, 'dashboard'])->name('rider.dashboard');
    });
});

// Home route
Route::get('/', function () {
    return view('welcome');
});

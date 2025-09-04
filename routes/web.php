<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Home
Route::get('/', function () {
    return view('home');
})->name('home');

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// DASHBOARD → hanya untuk user login
Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Customers, Products, Transactions
    Route::resource('customers', CustomerController::class);
    Route::resource('products', ProductController::class);
    Route::resource('transactions', TransactionController::class);

    // CRUD Users → hanya untuk Admin & Manajer
    Route::middleware('checkrole:Admin,Manajer')->group(function () {
        Route::resource('users', UserController::class);
    });
});

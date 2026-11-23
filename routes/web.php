
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LandingController;

Route::get('/', [LandingController::class, 'home'])->name('home');
Route::get('/produk/{product}', [LandingController::class, 'show'])->name('products.show');
// Guest: hanya untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// Halaman khusus pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/dashboard/profile', [DashboardController::class, 'profile'])
        ->name('dashboard.profile');

    Route::put('/dashboard/profile', [DashboardController::class, 'updateProfile'])
        ->name('dashboard.profile.update');


        
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('products', ProductController::class)->except('show');
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\BuyerAuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\UserController;

Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('users', UserController::class)->except('show');
});

Route::get('/', [LandingController::class, 'home'])->name('home');
Route::get('/produk', [LandingController::class, 'products'])->name('products.index');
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


// --- Auth pembeli ---
Route::middleware('guest')->group(function () {
    Route::get('/masuk',  [BuyerAuthController::class, 'showLogin'])->name('buyer.login');
    Route::post('/masuk', [BuyerAuthController::class, 'login'])->name('buyer.login.process');
    Route::get('/daftar', [BuyerAuthController::class, 'showRegister'])->name('buyer.register');
    Route::post('/daftar',[BuyerAuthController::class, 'register'])->name('buyer.register.process');
});

// --- Area pembeli ---
Route::middleware(['auth', 'role:buyer'])->group(function () {
    Route::post('/checkout/{product}', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/cek-status', [OrderController::class, 'refresh'])->name('orders.refresh');
});

// --- Webhook Midtrans (tanpa auth) ---
Route::post('/midtrans/notification', [MidtransController::class, 'notification']);
// Halaman khusus pengguna yang sudah login
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/profile', [DashboardController::class, 'profile'])->name('dashboard.profile');
    Route::put('/dashboard/profile', [DashboardController::class, 'updateProfile'])->name('dashboard.profile.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('products', ProductController::class)->except('show');
});

// logout dipakai admin & pembeli
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('products', ProductController::class)->except('show');
});
Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('users', UserController::class)->except('show');
});
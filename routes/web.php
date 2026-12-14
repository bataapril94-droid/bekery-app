<?php

use App\Http\Controllers\BakeryOrderController;
use App\Http\Controllers\Auth\AdminSessionController;
use App\Http\Controllers\Auth\CustomerRegistrationController;
use App\Http\Controllers\CakeProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderPaymentController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/register', [CustomerRegistrationController::class, 'create'])
        ->name('register');
    Route::post('/register', [CustomerRegistrationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('register.store');
});

Route::get('/admin/login', [AdminSessionController::class, 'create'])
    ->name('admin.login');
Route::post('/admin/login', [AdminSessionController::class, 'store'])
    ->middleware('throttle:login')
    ->name('admin.login.store');

Route::middleware(['auth', EnsureAdmin::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::resource('/admin/cakes', CakeProductController::class)
        ->except(['show'])
        ->parameters(['cakes' => 'cakeProduct'])
        ->names('admin.cakes');
    Route::patch('/bookings/{bakeryOrder}/cancel', [BakeryOrderController::class, 'cancel'])
        ->name('bookings.cancel');
    Route::patch('/bookings/{bakeryOrder}/status', [BakeryOrderController::class, 'updateStatus'])
        ->name('bookings.status');
    Route::patch('/payments/{orderPayment}/verify', [OrderPaymentController::class, 'verify'])
        ->name('payments.verify');
});

Route::get('/', [HomeController::class, 'index'])
    ->name('home');
Route::get('/cakes/{cakeProduct}', [CakeProductController::class, 'show'])
    ->name('cakes.show');
Route::get('/book', [BakeryOrderController::class, 'create'])
    ->name('bakery.order.create');
Route::post('/order', [BakeryOrderController::class, 'store'])
    ->name('bakery.order.store');

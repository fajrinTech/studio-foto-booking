<?php

use App\Http\Controllers\PhotographerBookingController;
use App\Http\Controllers\CustomerBookingController;
use App\Http\Controllers\Auth\StaffLoginController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PortfolioManagementController;
use App\Http\Controllers\BookingRequestController;
use App\Models\Portfolio;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $featured = Portfolio::query()->where('is_featured', true)->latest()->take(4)->get();

    return view('welcome', compact('featured'));
});

Route::get('/galeri', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/pesan', [BookingRequestController::class, 'create'])->name('booking.create');
Route::post('/pesan', [BookingRequestController::class, 'store'])->name('booking.store');
Route::get('/staf/masuk', [StaffLoginController::class, 'create'])->name('login');
Route::post('/staf/masuk', [StaffLoginController::class, 'store'])->name('login.store');
Route::post('/staf/keluar', [StaffLoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('fotografer')->name('photographer.')->controller(PhotographerBookingController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::patch('/{booking}/status', 'updateStatus')->name('status');
    Route::post('/{booking}/hasil', 'sendResult')->name('result');
});

Route::get('/pelanggan', [CustomerBookingController::class, 'index'])->name('customer.bookings');

Route::prefix('fotografer/portofolio')->name('portfolio.manage.')->middleware('auth')->controller(PortfolioManagementController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/baru', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{portfolio}/edit', 'edit')->name('edit');
    Route::put('/{portfolio}', 'update')->name('update');
    Route::delete('/{portfolio}', 'destroy')->name('destroy');
});

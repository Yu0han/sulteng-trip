<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TourPackageController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

$publicRoutes = function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/destinasi', [DestinationController::class, 'index'])->name('destinations.index');
    Route::get('/destinasi/{destination:slug}', [DestinationController::class, 'show'])->name('destinations.show');
    Route::get('/paket', [TourPackageController::class, 'index'])->name('packages.index');
    Route::get('/paket/{package:slug}', [TourPackageController::class, 'show'])->name('packages.show');
    Route::get('/paket/{package:slug}/pesan', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/paket/{package:slug}/pesan', [BookingController::class, 'store'])->middleware('throttle:10,1')->name('bookings.store');
    Route::get('/booking/{booking:code}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/booking/{booking:code}/simulasi-bayar', [BookingController::class, 'simulatePayment'])->name('bookings.simulate');
    Route::get('/panduan', [PostController::class, 'index'])->name('posts.index');
    Route::get('/panduan/{post:slug}', [PostController::class, 'show'])->name('posts.show');
};

Route::middleware('locale:id')->group($publicRoutes);
Route::prefix('en')->name('en.')->middleware('locale:en')->group($publicRoutes);

Route::post('/api/midtrans/notification', MidtransNotificationController::class)
    ->withoutMiddleware(ValidateCsrfToken::class)
    ->name('midtrans.notification');

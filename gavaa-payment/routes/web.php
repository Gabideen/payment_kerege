<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtisanRunnerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PageController;

Route::match(['get', 'post'], '/booking', [PaymentController::class, 'receiveBooking'])->name('booking.action');
Route::match(['get', 'post'], '/booking/action', [PaymentController::class, 'receiveBooking']);
Route::post('/payment/process', [PaymentController::class, 'process'])->name('payment.process');
Route::match(['get', 'post'], '/bank/callback', [PaymentController::class, 'callback'])->name('payment.callback');
Route::get('/bank/return', [PaymentController::class, 'return'])->name('payment.return');
Route::get('/payment/success/{payment}', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/failed', [PaymentController::class, 'failed'])->name('payment.failed');
Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');

// Whitelisted artisan commands, triggered with ?token= from the ARTISAN_RUN_TOKEN env value.
// Allowed: schedule:run, queue:work, cache:clear, migrate
Route::get('/artisan/{command}', [ArtisanRunnerController::class, 'run'])
    ->middleware('throttle:' . config('artisan.rate_limit', 10) . ',1')
    ->name('artisan.run');

Route::get('/{id?}', [PaymentController::class, 'showForm'])->name('payment.form');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PageController;

Route::post('/payment/process', [PaymentController::class, 'process'])->name('payment.process');
Route::match(['get', 'post'], '/bank/callback', [PaymentController::class, 'callback'])->name('payment.callback');
Route::get('/bank/return', [PaymentController::class, 'return'])->name('payment.return');
Route::get('/payment/success/{payment}', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/failed', [PaymentController::class, 'failed'])->name('payment.failed');
Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');
Route::get('/{id?}', [PaymentController::class, 'showForm'])->name('payment.form');

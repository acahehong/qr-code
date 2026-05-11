<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrController;
use App\Http\Controllers\PaymentController;

Route::get('/', [QrController::class, 'index']);

Route::post('/generate', [QrController::class, 'generate'])->name('generate.qr');

Route::get('/history', [QrController::class, 'history'])->name('history.qr');

Route::post('/download-qr', [QrController::class, 'download'])->name('download.qr');

// PAYMENT
Route::post('/pay', [PaymentController::class, 'pay']);
// Route::post('/midtrans/callback', [PaymentController::class, 'callback']);
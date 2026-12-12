<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CheckoutPageController;
use App\Http\Controllers\Dashboard\DeveloperController;
use App\Http\Controllers\Dashboard\DeviceController;
use App\Http\Controllers\Dashboard\OverviewController;
use App\Http\Controllers\Dashboard\PaymentController;
use App\Http\Controllers\Dashboard\SmsLogController;
use App\Http\Controllers\Dashboard\WalletController;
use App\Http\Controllers\LocaleController;
use App\Http\Middleware\SetLocale;
use App\Models\Plan;
use Illuminate\Support\Facades\Route;

Route::post('locale/{locale}', LocaleController::class)->whereIn('locale', SetLocale::SUPPORTED)->name('locale');

Route::get('/', fn () => view('welcome', ['plans' => Plan::orderBy('price')->get()]))->name('home');
Route::view('/download', 'download')->name('download');
Route::get('/docs', [DeveloperController::class, 'docs'])->name('docs');

Route::prefix('pay/{uuid}')->name('checkout.')->whereUuid('uuid')->group(function (): void {
    Route::get('/', [CheckoutPageController::class, 'show'])->name('show');
    Route::post('verify', [CheckoutPageController::class, 'verify'])->middleware('throttle:10,1')->name('verify');
    Route::get('status', [CheckoutPageController::class, 'status'])->middleware('throttle:60,1')->name('status');
});

Route::middleware('guest')->group(function (): void {
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])->middleware('throttle:5,1');
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function (): void {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('dashboard', OverviewController::class)->name('dashboard');

    Route::resource('wallets', WalletController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('devices', [DeviceController::class, 'index'])->name('devices.index');
    Route::post('devices/pairing', [DeviceController::class, 'createPairingToken'])->name('devices.pairing');
    Route::delete('devices/{device}', [DeviceController::class, 'destroy'])->name('devices.destroy');

    Route::get('sms', SmsLogController::class)->name('sms.index');

    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('payments/{payment}/approve', [PaymentController::class, 'approve'])->name('payments.approve');

    Route::get('developers/keys', [DeveloperController::class, 'apiKeys'])->name('developers.keys');
    Route::post('developers/keys/secret', [DeveloperController::class, 'regenerateSecret'])->name('developers.secret');
    Route::get('developers/webhooks', [DeveloperController::class, 'webhooks'])->name('developers.webhooks');
    Route::post('developers/webhooks/{delivery}/resend', [DeveloperController::class, 'resendWebhook'])->name('developers.webhooks.resend');
});

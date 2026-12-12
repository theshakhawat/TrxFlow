<?php

use App\Http\Controllers\Api\V1\CheckoutController;
use App\Http\Controllers\Api\V1\DeviceHeartbeatController;
use App\Http\Controllers\Api\V1\DevicePairingController;
use App\Http\Controllers\Api\V1\DeviceSmsController;
use App\Http\Middleware\AuthenticateDevice;
use App\Http\Middleware\AuthenticateMerchantApi;
use App\Http\Middleware\EnsureHttps;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(EnsureHttps::class)->name('api.v1.')->group(function (): void {
    Route::post('device/pair', DevicePairingController::class)
        ->middleware('throttle:10,1')
        ->name('device.pair');

    Route::middleware([AuthenticateDevice::class, 'throttle:device'])->prefix('device')->name('device.')->group(function (): void {
        Route::post('sms', DeviceSmsController::class)->name('sms');
        Route::post('heartbeat', DeviceHeartbeatController::class)->name('heartbeat');
    });

    Route::middleware([AuthenticateMerchantApi::class, 'throttle:merchant-api'])->prefix('checkout')->name('checkout.')->group(function (): void {
        Route::post('create', [CheckoutController::class, 'store'])->name('create');
        Route::get('{paymentId}', [CheckoutController::class, 'show'])->name('show');
    });
});

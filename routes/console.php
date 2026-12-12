<?php

use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function (): void {
    Payment::withoutGlobalScope('merchant')
        ->where('status', PaymentStatus::Pending)
        ->where('expires_at', '<', now())
        ->update(['status' => PaymentStatus::Expired]);
})->everyFiveMinutes()->name('payments:expire')->withoutOverlapping();

<?php

namespace App\Providers;

use App\Models\Device;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('trxflow.enforce_https')) {
            URL::forceScheme('https');
        }

        RateLimiter::for('device', function (Request $request): Limit {
            /** @var Device|null $device */
            $device = $request->attributes->get('device');

            return Limit::perMinute(60)->by('device:'.($device?->getKey() ?? $request->ip()));
        });

        RateLimiter::for('merchant-api', function (Request $request): Limit {
            return Limit::perMinute(120)->by('merchant:'.$request->header('X-Api-Key', $request->ip()));
        });
    }
}

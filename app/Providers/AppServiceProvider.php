<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        // A whole class often shares one address, so the anonymous limit cannot be tight.
        RateLimiter::for('mcp', function (Request $request): Limit {
            if ($request->user() instanceof User) {
                return Limit::perMinute(300)->by("user:{$request->user()->getKey()}");
            }

            return Limit::perMinute(120)->by("ip:{$request->ip()}");
        });
    }
}

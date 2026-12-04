<?php

namespace App\Providers;

use App\Models\User;
use App\Support\Export\BrowsershotRenderer;
use App\Support\Export\SlideRenderer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(SlideRenderer::class, BrowsershotRenderer::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Livewire stops temporary uploads at 12 MB, too small for a presentation.
        config()->set('livewire.temporary_file_upload.rules', ['required', 'file', 'max:51200']);

        Gate::define('manageSlides', fn (User $user): bool => $user->isAdmin());

        // A whole class often shares one address, so the anonymous limit cannot be tight.
        RateLimiter::for('mcp', function (Request $request): Limit {
            if ($request->user() instanceof User) {
                return Limit::perMinute(300)->by("user:{$request->user()->getKey()}");
            }

            return Limit::perMinute(120)->by("ip:{$request->ip()}");
        });
    }
}

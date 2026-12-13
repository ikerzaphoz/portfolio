<?php

namespace App\Providers;

use App\Http\Controllers\ContactController;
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
        // Formulario de contacto: máx. 3 envíos cada 10 minutos por IP.
        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinutes(10, 3)
                ->by($request->ip())
                ->response(fn () => redirect()
                    ->to(ContactController::backUrl())
                    ->withInput()
                    ->with('contact_status', 'throttled'));
        });
    }
}

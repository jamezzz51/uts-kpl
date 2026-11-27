<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
{
    RateLimiter::for('login', function (Request $request) {
        $email = (string) $request->input('email');
        $key = strtolower($email) . '|' . $request->ip();

        return Limit::perMinute(5)->by($key)->response(function (Request $request, array $headers) {
            $seconds = $headers['Retry-After'] ?? 60;

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => "Terlalu banyak percobaan. Silakan coba lagi dalam {$seconds} detik.",
                ]);
        });
    });
}
}
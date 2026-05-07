<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // FIX: Reset link goes to FRONTEND_URL/reset-password
        // Both APP_URL and FRONTEND_URL are http://127.0.0.1:8000
        // So the link will be: http://127.0.0.1:8000/reset-password?token=xxx&email=xxx
        // Laravel serves Vue at that URL via the catch-all web route
        ResetPassword::createUrlUsing(function ($user, string $token) {
            $base = rtrim(env('FRONTEND_URL', env('APP_URL', 'http://127.0.0.1:8000')), '/');
            return $base . '/reset-password?token=' . $token . '&email=' . urlencode($user->email);
        });
    }
}
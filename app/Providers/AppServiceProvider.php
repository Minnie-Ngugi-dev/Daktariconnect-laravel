<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // FIX: Make Laravel password reset emails link to our Vue frontend
        // instead of the default /reset-password blade route
        ResetPassword::createUrlUsing(function ($user, string $token) {
            return config('app.url') . '/reset-password?token=' . $token . '&email=' . urlencode($user->email);
        });
    }
}
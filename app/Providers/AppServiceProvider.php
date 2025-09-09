<?php

namespace App\Providers;

use App\Models\Space;
use App\Models\User;
use Illuminate\Support\Facades\Route;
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
        // patterns in the dinamic routes
        Route::pattern('user', '^[A-Za-z][A-Za-z0-9_]{4,50}$');
        Route::pattern('space', '^[A-Za-z][A-Za-z0-9_]{4,50}$');

        // dinamic routes placeholders
        Route::bind('user', function (string $value) {
            return User::where('slug', $value)->firstOrFail();
        });
        Route::bind('space', function (string $value) {
            return Space::where('slug', $value)->firstOrFail();
        });
    }
}

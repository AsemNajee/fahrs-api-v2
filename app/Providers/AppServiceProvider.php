<?php

namespace App\Providers;

use App\Models\Space;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Str;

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
        Route::pattern('user', '^[A-Za-z][A-Za-z0-9_]{1,50}$');
        Route::pattern('space', '^[A-Za-z][A-Za-z0-9_]{1,50}$');

        // dinamic routes placeholders
        Route::bind('user', function (string $value) {
            return User::where('slug', Str::lower($value))->firstOrFail();
        });
        Route::bind('space', function (string $value) {
            return Space::where('slug', Str::lower($value))->firstOrFail();
        });

        Gate::define('can-manage-posts', function (User $user, Space $space) {
            return $user->id === $space->creatorId;
        });
    }
}

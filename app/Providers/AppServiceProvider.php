<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\MedicalRecord;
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
        // Explicit route model binding for rekam-medis resource
        Route::model('rekam_medi', MedicalRecord::class);

        // Kode Gate kamu diletakkan di dalam sini
        Gate::define('is-superadmin', function (User $user) {
            return $user->role === 'superadmin';
        });

        Gate::define('is-user', function (User $user) {
            return $user->role === 'user';
        });
    }
}
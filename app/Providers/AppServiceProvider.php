<?php

namespace App\Providers;

<<<<<<< HEAD
<<<<<<< HEAD
use App\Models\User;
use Illuminate\Support\Facades\Gate;
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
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
<<<<<<< HEAD
<<<<<<< HEAD
        // Aturan hak akses untuk Admin
        Gate::define('is-admin', function (User $user) {
            return $user->role === 'admin';
        });

        // Aturan hak akses untuk Kasir (Kasir & Admin)
        Gate::define('is-kasir', function (User $user) {
            return in_array($user->role, ['kasir', 'admin']);
        });

        // Aturan hak akses staf (Admin atau Kasir)
        Gate::define('is-staff', function (User $user) {
            return in_array($user->role, ['admin', 'kasir']);
        });
=======
        //
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
        //
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
    }
}

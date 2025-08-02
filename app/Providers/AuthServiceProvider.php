<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate; // Import Gate facade

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Define 'isAdmin' Gate
        {
    Gate::define('isAdmin', function ($user) {
        return $user->role === 'admin'; // Adjust based on your logic
    });
}

        // Define 'isUser' Gate
        Gate::define('isUser', function ($user) {
            return $user->isUser(); // Memanggil method isUser() dari model User
        });
    }
}
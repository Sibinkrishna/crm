<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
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
       $this->registerPolicies();

        // Gate::before(function ($user, $ability) {

        //     // 🔥 Super Admin → everything allowed
        //     // if ($user->hasRole('Super Admin')) {
        //     //     return true;
        //     // }

        //     // ❌ Role exists but NO permissions
        //     if ($user->permissions->isEmpty()) {
        //         return false; // triggers 403
        //     }

        //     return null; // let Spatie handle normally
        // });
    }
}

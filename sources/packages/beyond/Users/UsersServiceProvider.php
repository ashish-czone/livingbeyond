<?php

namespace Beyond\Users;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Beyond\Users\Models\Confidant;
use Beyond\Users\Policies\ConfidantPolicies;

class UsersServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {

        $this->loadMigrationsFrom(__DIR__ . '/migrations');
        Gate::policy(Confidant::class, ConfidantPolicies::class);

     //   $this->loadViewsFrom(__DIR__ . '/views', 'frontendUser');
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
